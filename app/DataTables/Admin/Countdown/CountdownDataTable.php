<?php

namespace App\DataTables\Admin\Countdown;

use App\DataTables\DataTable;
use App\Models\CountdownDeal;
use Yajra\DataTables\Html\Column;

class CountdownDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'countdown-deals-table';
    }

    public function resource()
    {
        return CountdownDeal::with([
            'product' => function ($query) {
                $query->select('id', 'name', 'price', 'images', 'category_id')
                    ->with(['category' => function ($q) {
                        $q->select('id', 'name');
                    }]);
            }
        ])->select('countdown_deals.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // Product Name & Image - تصميم محسّن مع هيكل الصور الجديد
            ->addColumn('product_info', function ($row) {
                $product = $row->product ?? null;

                if (!$product) {
                    return '<div class="d-flex align-items-center">
                            <div class="avatar avatar-lg rounded-3 bg-light shadow-sm me-3 d-flex align-items-center justify-content-center" style="border: 2px dashed #dee2e6;">
                                <i class="fas fa-box-open text-secondary fs-5"></i>
                            </div>
                            <div class="d-flex flex-column">
                                <h6 class="mb-0 text-sm fw-bold text-primary">منتج غير موجود</h6>
                                <small class="text-muted">غير محدد</small>
                            </div>
                        </div>';
                }

                $firstImage = null;
                if (isset($product->images) && is_array($product->images)) {
                    foreach ($product->images as $variantImages) {
                        if (is_array($variantImages) && !empty($variantImages)) {
                            $firstImage = $variantImages[0];
                            break;
                        }
                    }
                }

                $imageHtml = $firstImage
                    ? '<img src="' . asset('storage/' . $firstImage) . '" class="avatar avatar-lg rounded-3 shadow-sm me-3" alt="' . e($product->name ?? '') . '" style="object-fit: cover; border: 2px solid #e9ecef;" width="36px" height="36px" onerror="this.outerHTML=\'<div class=&quot;avatar avatar-lg rounded-3 bg-light shadow-sm me-3 d-flex align-items-center justify-content-center&quot; style=&quot;border: 2px dashed #dee2e6;&quot;><i class=&quot;fas fa-image text-secondary fs-5&quot;></i></div>\';">'
                    : '<div class="avatar avatar-lg rounded-3 bg-light shadow-sm me-3 d-flex align-items-center justify-content-center" style="border: 2px dashed #dee2e6;">
                        <i class="fas fa-image text-secondary fs-5"></i>
                   </div>';

                $categoryName = $product->category->name ?? 'غير محدد';

                return '<div class="d-flex align-items-center">' . $imageHtml . '
                <div class="d-flex flex-column">
                    <h6 class="mb-1 text-sm fw-bold text-primary">' . e($product->name) . '</h6>
                    <span class="badge badge-sm bg-light text-secondary" style="border: 1px solid #dee2e6;">
                        <i class="fas fa-tag me-1"></i>' . e($categoryName) . '
                    </span>
                </div>
            </div>';
            })

            // Original Price - تصميم محسّن
            ->addColumn('product_price', function ($row) {
                $product = $row->product ?? null;
                $price = $product->price ?? 0;
                return '<div class="text-center">
                        <div class="mb-1">
                            <i class="fas fa-money-bill-wave text-muted me-1"></i>
                        </div>
                        <span class="text-sm fw-semibold text-decoration-line-through text-muted">' . number_format($price, 2) . '</span>
                        <p class="text-xxs text-muted mb-0 mt-1">EGP</p>
                    </div>';
            })

            // Discount Price - تصميم محسّن مع نسبة الخصم
            ->editColumn('discount_price', function ($row) {
                $productPrice = ($row->product->price ?? 0);
                $discount = $row->discount_price ?? 0;
                $savings = $productPrice - $discount;
                $percentage = $productPrice > 0 ? round(($savings / $productPrice) * 100) : 0;

                return '<div class="text-center">
                        <div class="mb-2">
                            <i class="fas fa-tags text-danger me-1"></i>
                        </div>
                        <h6 class="mb-1 fw-bold text-danger">' . number_format($discount, 2) . ' <span class="text-xs">EGP</span></h6>
                        <span class="badge badge-sm bg-success text-white mb-1">
                            <i class="fas fa-percent me-1"></i>' . $percentage . '% خصم
                        </span>
                        <p class="text-xxs text-success mb-0">
                            <i class="fas fa-arrow-down me-1"></i>توفير: ' . number_format($savings, 2) . ' EGP
                        </p>
                    </div>';
            })

            ->addColumn('duration', function ($row) {
                try {
                    $start = $row->start_at?->format('Y-m-d H:i') ?? 'غير محدد';
                    $end = $row->end_at?->format('Y-m-d H:i') ?? 'غير محدد';

                    if (!$row->start_at || !$row->end_at) {
                        return '<div class="text-center">
                                <span class="badge badge-sm bg-secondary">
                                    <i class="fas fa-hourglass-half me-1"></i>غير محدد
                                </span>
                            </div>';
                    }

                    $totalHours = $row->start_at->diffInHours($row->end_at);
                    $days = floor($totalHours / 24);
                    $hours = $totalHours % 24;

                    $durationText = '';

                    if ($days > 0) {
                        $durationText .= $days . ' يوم';
                        if ($hours > 0) $durationText .= ' و ' . $hours . ' ساعة';
                    } elseif ($hours > 0) {
                        $durationText = $hours . ' ساعة';
                    } else {
                        $durationText = 'أقل من ساعة';
                    }

                    return '<div class="text-center">
                            <div class="mb-2">
                                <span class="badge badge-sm bg-light text-dark" style="border: 1px solid #dee2e6;">
                                    <i class="fas fa-hourglass-half me-1"></i>' . $durationText . '
                                </span>
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <small class="text-muted">
                                    <i class="fas fa-play-circle text-success me-1"></i>' . $start . '
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-stop-circle text-danger me-1"></i>' . $end . '
                                </small>
                            </div>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center"><span class="badge bg-secondary">خطأ في التواريخ</span></div>';
                }
            })

            // Days Left - تصميم محسّن مع أيام وساعات بدون أرقام عشرية
            ->addColumn('days_left', function ($row) {
                try {
                    $now = now();
                    $end = $row->end_at;

                    if (!$end || $end->isPast()) {
                        return '<div class="text-center">
                                <span class="badge badge-lg bg-danger shadow-sm">
                                    <i class="fas fa-times-circle me-1"></i>منتهي
                                </span>
                            </div>';
                    }

                    $totalHoursLeft = $now->diffInHours($end, false);
                    $daysLeft = floor($totalHoursLeft / 24);
                    $hoursLeft = $totalHoursLeft % 24;
                    $minutesLeft = $now->diffInMinutes($end, false) % 60;

                    $timeText = '';
                    $badgeClass = 'bg-success';
                    $icon = 'fa-check-circle';

                    if ($daysLeft > 0) {
                        $timeText = $daysLeft . ' يوم';
                        if ($hoursLeft > 0) $timeText .= ' و ' . $hoursLeft . ' ساعة';
                        $badgeClass = $daysLeft <= 1 ? 'bg-warning' : 'bg-success';
                        $icon = $daysLeft <= 1 ? 'fa-clock' : 'fa-check-circle';
                    } elseif ($hoursLeft > 0) {
                        $timeText = $hoursLeft . ' ساعة';
                        if ($minutesLeft > 0) $timeText .= ' و ' . $minutesLeft . ' دقيقة';
                        $badgeClass = $hoursLeft <= 6 ? 'bg-warning' : 'bg-success';
                        $icon = $hoursLeft <= 6 ? 'fa-clock' : 'fa-check-circle';
                    } else {
                        $timeText = $minutesLeft . ' دقيقة';
                        $badgeClass = 'bg-danger';
                        $icon = 'fa-exclamation-triangle';
                    }

                    return '<div class="text-center">
                            <span class="badge badge-lg ' . $badgeClass . ' shadow-sm fs-6">
                                <i class="fas ' . $icon . ' me-1"></i>' . $timeText . '
                            </span>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center"><span class="badge bg-secondary">غير محدد</span></div>';
                }
            })

            // Status - تصميم محسّن
            ->editColumn('status', function ($row) {
                try {
                    $end = $row->end_at;

                    if (!$end || $end->isPast()) {
                        return '<div class="text-center">
                                <span class="badge badge-lg bg-danger shadow-sm">
                                    <i class="fas fa-times-circle me-1"></i>منتهي
                                </span>
                            </div>';
                    }

                    if ($row->start_at?->isFuture()) {
                        return '<div class="text-center">
                                <span class="badge badge-lg bg-warning shadow-sm">
                                    <i class="fas fa-clock me-1"></i>قادم
                                </span>
                            </div>';
                    }

                    return '<div class="text-center">
                            <span class="badge badge-lg bg-success shadow-sm">
                                <i class="fas fa-check-circle me-1"></i>نشط
                            </span>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center">
                            <span class="badge badge-lg bg-secondary shadow-sm">
                                <i class="fas fa-question-circle me-1"></i>خطأ
                            </span>
                        </div>';
                }
            })

            // Start Date - تصميم محسّن
            ->editColumn('start_at', function ($row) {
                try {
                    $date = $row->start_at?->format('Y-m-d') ?? 'غير محدد';
                    $time = $row->start_at?->format('h:i A') ?? '';
                    $dayName = $row->start_at?->locale('ar')->dayName ?? '';

                    return '<div class="text-center">
                            <div class="mb-1">
                                <i class="fas fa-calendar-check text-success me-1"></i>
                                <span class="text-sm fw-semibold text-dark">' . $date . '</span>
                            </div>
                            <small class="text-muted d-block mb-1">' . $dayName . '</small>
                            <span class="badge badge-sm bg-light text-dark" style="border: 1px solid #dee2e6;">
                                <i class="far fa-clock me-1"></i>' . $time . '
                            </span>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center"><span class="badge bg-secondary">غير محدد</span></div>';
                }
            })

            // End Date - تصميم محسّن
            ->editColumn('end_at', function ($row) {
                try {
                    $date = $row->end_at?->format('Y-m-d') ?? 'غير محدد';
                    $time = $row->end_at?->format('h:i A') ?? '';
                    $dayName = $row->end_at?->locale('ar')->dayName ?? '';

                    return '<div class="text-center">
                            <div class="mb-1">
                                <i class="fas fa-calendar-times text-danger me-1"></i>
                                <span class="text-sm fw-semibold text-dark">' . $date . '</span>
                            </div>
                            <small class="text-muted d-block mb-1">' . $dayName . '</small>
                            <span class="badge badge-sm bg-light text-dark" style="border: 1px solid #dee2e6;">
                                <i class="far fa-clock me-1"></i>' . $time . '
                            </span>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center"><span class="badge bg-secondary">غير محدد</span></div>';
                }
            })

            // Created At - تصميم محسّن
            ->editColumn('created_at', function ($row) {
                try {
                    $date = $row->created_at?->format('Y-m-d') ?? 'غير محدد';
                    $time = $row->created_at?->format('h:i A') ?? '';
                    $diffForHumans = $row->created_at?->locale('ar')->diffForHumans() ?? '';

                    return '<div class="text-center">
                            <div class="mb-1">
                                <i class="fas fa-calendar-plus text-primary me-1"></i>
                                <span class="text-xs text-dark">' . $date . '</span>
                            </div>
                            <small class="text-muted d-block mb-1">' . $time . '</small>
                            <span class="badge badge-sm bg-light text-muted" style="border: 1px solid #dee2e6;">
                                <i class="fas fa-history me-1"></i>' . $diffForHumans . '
                            </span>
                        </div>';
                } catch (Exception $e) {
                    return '<div class="text-center"><span class="badge bg-secondary">غير محدد</span></div>';
                }
            })

            // Actions - تصميم محسّن
            ->addColumn('action', function ($row) {
                try {
                    return view('admin.dashboard.Countdown.action', compact('row'))->render();
                } catch (Exception $e) {
                    return '<div class="text-center">
                            <span class="badge badge-sm bg-secondary">
                                <i class="fas fa-exclamation-triangle me-1"></i>خطأ
                            </span>
                        </div>';
                }
            });

        return $datatable;
    }





    protected function buttons(): array
    {
        return [
            [
                'extend'    => 'collection',
                'text'      => '<i class="fas fa-download"></i> الإجراءات',
                'className' => 'fs-7 dropdown-toggle m-1',
                'buttons'   => [
                    [
                        'extend'        => 'excel',
                        'text'          => '<i class="fas fa-file-excel text-success me-2"></i> Excel',
                        'className'     => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'csv',
                        'text'          => '<i class="fas fa-file-csv text-info me-2"></i> CSV',
                        'className'     => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'pdf',
                        'text'          => '<i class="fas fa-file-pdf text-danger me-2"></i> PDF',
                        'className'     => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'print',
                        'text'          => '<i class="fas fa-print text-secondary me-2"></i> طباعة',
                        'className'     => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                ],
            ],
            [
                'text'      => '<i class="fas fa-plus me-2"></i> إضافة عرض',
                'className' => 'fs-7 m-1',
                'action'    => 'function(e, dt, node, config) {
                window.location.href = "' . route("admin.countdown_deals.create") . '";
            }',
            ],
        ];
    }


    protected function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false)
                ->width(50)
                ->addClass('text-center notexport fw-bold text-primary')
                ->responsivePriority(1),

            Column::make('product_info')
                ->title('معلومات المنتج')
                ->orderable(false)
                ->searchable('product.name')
                ->addClass('text-start')
                ->width(300)
                ->responsivePriority(1),

            Column::make('product_price')
                ->title('السعر الأصلي')
                ->addClass('text-center')
                ->width(130)
                ->responsivePriority(3)
                ->searchable(false),

            Column::make('discount_price')
                ->title('سعر العرض')
                ->addClass('text-center')
                ->width(160)
                ->responsivePriority(2)
                ->searchable(false),

            Column::make('duration')
                ->title('مدة العرض')
                ->addClass('text-center')
                ->width(200)
                ->responsivePriority(4)
                ->searchable(false),

            Column::make('days_left')
                ->title('الوقت المتبقي')
                ->addClass('text-center')
                ->width(140)
                ->responsivePriority(2)
                ->searchable(false)
                ->orderable(false),

            Column::make('status')
                ->title('حالة العرض')
                ->addClass('text-center')
                ->width(130)
                ->responsivePriority(2)
                ->searchable(false),

            Column::make('start_at')
                ->title('بدء العرض')
                ->addClass('text-center')
                ->width(160)
                ->responsivePriority(5),

            Column::make('end_at')
                ->title('نهاية العرض')
                ->addClass('text-center')
                ->width(160)
                ->responsivePriority(5),

            Column::make('created_at')
                ->title('تاريخ الإنشاء')
                ->addClass('text-center')
                ->width(160)
                ->responsivePriority(6),

            Column::make('action')
                ->title('الإجراءات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('notexport text-center')
                ->width(150)
                ->responsivePriority(1),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'product_info',
            'product_price',
            'discount_price',
            'duration',
            'days_left',
            'status',
            'start_at',
            'end_at',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['product.name', 'start_at', 'end_at', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [8, 'desc']; // end_at column
    }
}
