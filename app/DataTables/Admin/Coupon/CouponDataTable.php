<?php
namespace App\DataTables\Admin\Coupon;


use App\DataTables\DataTable;
use App\Models\Coupon;
use Yajra\DataTables\Html\Column;

class CouponDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'coupons-table';
    }

    public function resource()
    {
        return Coupon::query();
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // code
            ->editColumn('code', function ($row) {
                return '<span class="fw-bold text-primary">' . e($row->code) . '</span>';
            })

            // type
            ->editColumn('type', function ($row) {
                return $row->type === 'percent'
                    ? $this->badge('نسبة مئوية', 'info')
                    : $this->badge('قيمة ثابتة', 'secondary');
            })

            // value
            ->editColumn('value', function ($row) {
                return $row->type === 'percent'
                    ? $row->value . ' %'
                    : number_format($row->value, 2) . ' EGP';
            })

            // min_purchase
            ->editColumn('min_purchase', function ($row) {
                return $row->min_purchase
                    ? number_format($row->min_purchase, 2) . ' EGP'
                    : '<span class="text-muted">—</span>';
            })

            // max_discount
            ->editColumn('max_discount', function ($row) {
                return $row->max_discount
                    ? number_format($row->max_discount, 2) . ' EGP'
                    : '<span class="text-muted">—</span>';
            })

            // usage_limit
            ->editColumn('usage_limit', function ($row) {
                return $row->usage_limit ?? '<span class="text-muted">غير محدود</span>';
            })

            // expire_at
            ->editColumn('expire_at', function ($row) {
                return $row->expire_at
                    ? '
                        <div class="text-center">
                            <div>' . $row->expire_at->format('Y-m-d') . '</div>
                            <small class="text-muted">' . $row->expire_at->format('h:i A') . '</small>
                        </div>'
                    : '<span class="text-muted">بدون تاريخ</span>';
            })

            // created_at
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? '
                        <div class="text-center">
                            <div>' . $row->created_at->format('Y-m-d') . '</div>
                            <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                        </div>'
                    : '-';
            })

            // actions
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.coupon.action', compact('row'))->render();
            });
    }

    protected function buttons(): array
    {
        return [
            [
                'extend' => 'collection',
                'text' => '<i class="fas fa-download"></i> الإجراءات',
                'className' => 'fs-7 dropdown-toggle m-1',
                'buttons' => [
                    [
                        'extend' => 'excel',
                        'text' => '<i class="fas fa-file-excel text-success me-2"></i> Excel',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'csv',
                        'text' => '<i class="fas fa-file-csv text-info me-2"></i> CSV',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'pdf',
                        'text' => '<i class="fas fa-file-pdf text-danger me-2"></i> PDF',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'print',
                        'text' => '<i class="fas fa-print text-secondary me-2"></i> طباعة',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                ],
            ],
            [
                'text' => '<i class="fas fa-plus me-2"></i> إضافة كوبون',
                'className' => 'fs-7 m-1',
                'action' => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.coupons.create') . '";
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
                ->width(30)
                ->addClass('text-center notexport')
                ->responsivePriority(1),

            Column::make('code')
                ->title('كود الكوبون')
                ->addClass('text-center')
                ->responsivePriority(1),

            Column::make('type')
                ->title('النوع')
                ->addClass('text-center')
                ->responsivePriority(2),

            Column::make('value')
                ->title('القيمة')
                ->addClass('text-center')
                ->responsivePriority(3),

            Column::make('min_purchase')
                ->title('أقل شراء')
                ->addClass('text-center')
                ->responsivePriority(4),

            Column::make('max_discount')
                ->title('أقصى خصم')
                ->addClass('text-center')
                ->responsivePriority(5),

            Column::make('usage_limit')
                ->title('عدد الاستخدام')
                ->addClass('text-center')
                ->responsivePriority(6),

            Column::make('expire_at')
                ->title('تاريخ الانتهاء')
                ->addClass('text-center')
                ->responsivePriority(7),

            Column::make('created_at')
                ->title('تاريخ الإنشاء')
                ->addClass('text-center')
                ->responsivePriority(8),

            Column::make('action')
                ->title('الإجراءات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('notexport text-center')
                ->width(150)
                ->responsivePriority(2),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'code',
            'type',
            'value',
            'min_purchase',
            'max_discount',
            'usage_limit',
            'expire_at',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['code', 'type', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [1, 'desc'];
    }
}
