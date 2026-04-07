<?php

namespace App\DataTables\Admin\SpinEntry;

use App\DataTables\DataTable;
use App\Models\SpinEntry;
use Yajra\DataTables\Html\Column;

class SpinEntryDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'spin-entries-table';
    }

    public function resource()
    {
        return SpinEntry::query()
            ->with(['rewards.coupon', 'user'])
            ->select('spin_entries.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            ->addIndexColumn()
            ->addColumn('preview', function ($row) {
                $firstReward = $row->rewards->first();
                $badgeClass = 'bg-secondary';
                $icon = 'fa-gift';
                $rewardText = 'لا توجد جوائز';

                if ($firstReward) {
                    switch ($firstReward->type) {
                        case 'coupon':
                            $badgeClass = 'bg-info';
                            $icon = 'fa-ticket-alt';
                            $rewardText = $firstReward->coupon?->code ?? 'كود خصم';
                            break;
                        case 'discount':
                            $badgeClass = 'bg-danger';
                            $icon = 'fa-percent';
                            $rewardText = number_format($firstReward->discount_value ?? 0, 0) .
                                ($firstReward->discount_type === 'percent' ? '%' : ' ج.م');
                            break;
                        case 'free_shipping':
                            $badgeClass = 'bg-success';
                            $icon = 'fa-shipping-fast';
                            $rewardText = 'شحن مجاني';
                            break;
                        case 'none':
                            $badgeClass = 'bg-dark';
                            $icon = 'fa-times-circle';
                            $rewardText = 'حظ أوفر';
                            break;
                    }
                }

                $colorStyle = 'background: linear-gradient(135deg, ' . ($row->color ?? '#6c757d') . ' 0%, ' . $this->adjustBrightness($row->color ?? '#6c757d', -20) . ' 100%);';

                return '<div class="d-flex align-items-center gap-2">
                    <div class="position-relative flex-shrink-0">
                        <div class="rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; ' . $colorStyle . '">
                            <i class="fas ' . $icon . ' fa-lg text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 text-end">
                        <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">' . e($row->label) . '</div>
                        <span class="badge ' . $badgeClass . ' px-2" style="font-size: 0.7rem;">
                            <i class="fas ' . $icon . ' fa-xs me-1"></i>' . $rewardText . '
                        </span>
                    </div>
                </div>';
            })
            ->addColumn('reward_details', function ($row) {
                if ($row->rewards->isEmpty()) {
                    return '<div class="text-center py-2">
                        <i class="fas fa-inbox text-muted mb-1"></i>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">لا توجد جوائز</p>
                    </div>';
                }

                $details = '<div class="d-flex flex-column gap-1">';
                foreach ($row->rewards as $reward) {
                    $iconColor = '';
                    $content = '';

                    switch ($reward->type) {
                        case 'coupon':
                            $iconColor = 'text-info';
                            if ($reward->coupon) {
                                $content = '<div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                    <i class="fas fa-ticket-alt ' . $iconColor . '"></i>
                                    <div class="flex-grow-1 text-end">
                                        <div class="fw-bold" style="font-size: 0.85rem;">' . e($reward->coupon->code) . '</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">خصم ' . number_format($reward->coupon->discount_value, 0) .
                                    ($reward->coupon->discount_type === 'percent' ? '%' : ' ج.م') . '</small>
                                    </div>
                                </div>';
                            } else {
                                $content = '<div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                    <span class="text-danger" style="font-size: 0.75rem;">كوبون محذوف</span>
                                </div>';
                            }
                            break;

                        case 'discount':
                            $iconColor = 'text-danger';
                            $content = '<div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                <i class="fas fa-percent ' . $iconColor . '"></i>
                                <div class="flex-grow-1 text-end">
                                    <div class="fw-bold" style="font-size: 0.85rem;">' . number_format($reward->discount_value ?? 0, 0) . ' ' .
                                ($reward->discount_type === 'percent' ? '%' : 'ج.م') . '</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">خصم ' .
                                ($reward->discount_type === 'percent' ? 'نسبي' : 'ثابت') . '</small>
                                </div>
                            </div>';
                            break;

                        case 'free_shipping':
                            $iconColor = 'text-success';
                            $content = '<div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                <i class="fas fa-shipping-fast ' . $iconColor . '"></i>
                                <span class="fw-bold" style="font-size: 0.85rem;">شحن مجاني</span>
                            </div>';
                            break;

                        case 'none':
                            $iconColor = 'text-dark';
                            $content = '<div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                                <i class="fas fa-times-circle ' . $iconColor . '"></i>
                                <span class="text-muted" style="font-size: 0.85rem;">حظ أوفر</span>
                            </div>';
                            break;
                    }

                    $details .= $content;
                }
                $details .= '</div>';

                return $details;
            })
            ->addColumn('stats', function ($row) {
                try {
                    $totalWeight = SpinEntry::where('is_active', true)
                        ->whereNull('user_id')
                        ->sum('weight');

                    $probability = $totalWeight > 0 ? round(($row->weight / $totalWeight) * 100, 1) : 0;

                    $totalEntries = SpinEntry::where('label', $row->label)->count();
                    $unusedEntries = SpinEntry::where('label', $row->label)
                        ->where('is_used', false)
                        ->whereNull('user_id')
                        ->count();

                    return '<div class="text-center" style="min-width: 120px;">
                        <div class="d-flex justify-content-center gap-2 mb-2">
                            <div class="text-center">
                                <div class="badge bg-primary" style="font-size: 0.85rem; min-width: 35px;">' . $row->weight . '</div>
                                <small class="d-block text-muted mt-1" style="font-size: 0.65rem;">وزن</small>
                            </div>
                            <div class="text-center">
                                <div class="badge bg-info" style="font-size: 0.85rem; min-width: 35px;">' . $totalEntries . '</div>
                                <small class="d-block text-muted mt-1" style="font-size: 0.65rem;">كل</small>
                            </div>
                            <div class="text-center">
                                <div class="badge bg-warning text-dark" style="font-size: 0.85rem; min-width: 35px;">' . $unusedEntries . '</div>
                                <small class="d-block text-muted mt-1" style="font-size: 0.65rem;">متاح</small>
                            </div>
                        </div>
                        <div class="mb-1">
                            <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">احتمالية الفوز</small>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: ' . $probability . '%"></div>
                            </div>
                            <span class="badge bg-success mt-1" style="font-size: 0.7rem;">' . $probability . '%</span>
                        </div>
                    </div>';
                } catch (\Exception $e) {
                    \Log::error('Stats Error: ' . $e->getMessage());
                    return '<span class="text-danger" style="font-size: 0.75rem;">خطأ</span>';
                }
            })
            ->addColumn('assignment_status', function ($row) {
                if ($row->user_id) {
                    $userName = $row->user?->name ?? 'مستخدم محذوف';
                    $userIcon = $row->user ? 'fa-user-check' : 'fa-user-times';
                    $userColor = $row->user ? 'text-primary' : 'text-danger';

                    $statusBadge = $row->is_used
                        ? '<span class="badge bg-success" style="font-size: 0.7rem;"><i class="fas fa-check-circle me-1"></i>مستخدم</span>'
                        : '<span class="badge bg-warning text-dark" style="font-size: 0.7rem;"><i class="fas fa-clock me-1"></i>انتظار</span>';

                    return '<div class="text-center">
                        <div class="d-flex align-items-center justify-content-center gap-1 mb-1">
                            <i class="fas ' . $userIcon . ' ' . $userColor . '" style="font-size: 0.8rem;"></i>
                            <span class="fw-bold" style="font-size: 0.8rem;">' . e($userName) . '</span>
                        </div>
                        ' . $statusBadge . '
                    </div>';
                }

                return '<div class="text-center">
                    <span class="badge bg-secondary" style="font-size: 0.75rem;">
                        <i class="fas fa-circle-notch me-1"></i>متاح في العجلة
                    </span>
                </div>';
            })
            ->editColumn('is_active', function ($row) {
                $badgeClass = $row->is_active ? 'bg-success' : 'bg-danger';
                $icon = $row->is_active ? 'fa-check-circle' : 'fa-times-circle';
                $statusText = $row->is_active ? 'نشط' : 'معطل';

                return '<div class="text-center">
                    <span class="badge ' . $badgeClass . ' shadow-sm" style="font-size: 0.75rem; padding: 0.4rem 0.8rem;">
                        <i class="fas ' . $icon . ' me-1"></i>' . $statusText . '
                    </span>
                </div>';
            })
            ->editColumn('created_at', function ($row) {
                $date = $row->created_at;

                if (!$date) {
                    return '<div class="text-center text-muted">
                        <i class="fas fa-calendar-times"></i>
                        <small class="d-block" style="font-size: 0.7rem;">غير محدد</small>
                    </div>';
                }

                return '<div class="text-center">
                    <div class="mb-1">
                        <i class="fas fa-calendar-alt text-primary me-1" style="font-size: 0.7rem;"></i>
                        <span class="fw-bold" style="font-size: 0.8rem;">' . $date->format('Y-m-d') . '</span>
                    </div>
                    <small class="text-muted d-block" style="font-size: 0.65rem;">' . $date->format('h:i A') . '</small>
                    <span class="badge bg-light text-dark border mt-1" style="font-size: 0.65rem;">' . $date->diffForHumans() . '</span>
                </div>';
            })
            ->addColumn('action', function ($row) {
                try {
                    return view('admin.SpinEntry.action', compact('row'))->render();
                } catch (\Exception $e) {
                    \Log::error('Action View Error: ' . $e->getMessage());
                    return '<span class="text-danger">خطأ</span>';
                }
            });

        return $datatable;
    }

    /**
     * Helper function to adjust color brightness
     */
    private function adjustBrightness($hex, $steps)
    {
        $hex = str_replace('#', '', $hex);

        if (strlen($hex) == 3) {
            $hex = str_repeat(substr($hex, 0, 1), 2) . str_repeat(substr($hex, 1, 1), 2) . str_repeat(substr($hex, 2, 1), 2);
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));

        return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT) . str_pad(dechex($g), 2, '0', STR_PAD_LEFT) . str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
    }

    protected function buttons(): array
    {
        return [
            [
                'extend'    => 'collection',
                'text'      => '<i class="fas fa-download me-2"></i>تصدير',
                'className' => 'btn btn-sm btn-primary dropdown-toggle',
                'buttons'   => [
                    ['extend' => 'excel', 'text' => '<i class="fas fa-file-excel me-2"></i>Excel', 'className' => 'dropdown-item', 'exportOptions' => ['columns' => ':visible:not(.notexport)']],
                    ['extend' => 'csv', 'text' => '<i class="fas fa-file-csv me-2"></i>CSV', 'className' => 'dropdown-item', 'exportOptions' => ['columns' => ':visible:not(.notexport)']],
                    ['extend' => 'pdf', 'text' => '<i class="fas fa-file-pdf me-2"></i>PDF', 'className' => 'dropdown-item', 'exportOptions' => ['columns' => ':visible:not(.notexport)']],
                    ['extend' => 'print', 'text' => '<i class="fas fa-print me-2"></i>طباعة', 'className' => 'dropdown-item', 'exportOptions' => ['columns' => ':visible:not(.notexport)']],
                ],
            ],
            [
                'text' => '<i class="fas fa-plus-circle me-2"></i>إضافة مكون جديد',
                'className' => 'btn btn-sm btn-success',
                'action' => 'function(e, dt, node, config){ window.location.href = "' . route("admin.spin_entries.create") . '"; }',
            ],
        ];
    }

    protected function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->addClass('text-center notexport fw-bold')->width('40px')->responsivePriority(1),
            Column::make('preview')->title('المكون')->orderable(false)->searchable(false)->addClass('text-center')->width('200px')->responsivePriority(1),
            Column::make('reward_details')->title('الجائزة')->orderable(false)->addClass('text-center')->width('180px')->responsivePriority(2),
            Column::make('stats')->title('إحصائيات')->orderable(false)->addClass('text-center')->width('150px')->responsivePriority(3)->searchable(false),
            Column::make('assignment_status')->title('التخصيص')->orderable(false)->addClass('text-center')->width('130px')->responsivePriority(3),
            Column::make('is_active')->title('الحالة')->addClass('text-center')->width('90px')->responsivePriority(4)->searchable(false),
            Column::make('created_at')->title('التاريخ')->addClass('text-center')->width('120px')->responsivePriority(4),
            Column::make('action')->title('إجراءات')->orderable(false)->searchable(false)->addClass('notexport text-center')->width('100px')->responsivePriority(1),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'preview',
            'reward_details',
            'stats',
            'assignment_status',
            'is_active',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['label', 'is_active'];
    }

    protected function getCustomOrder(): array
    {
        return [7, 'desc'];
    }
}
