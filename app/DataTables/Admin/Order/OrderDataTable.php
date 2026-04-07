<?php

namespace App\DataTables\Admin\Order;

use App\DataTables\DataTable;
use App\Models\Order;
use Yajra\DataTables\Html\Column;

class OrderDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'orders-table';
    }

    public function resource()
    {
        return Order::query()
            ->with(['user', 'coupon', 'address', 'items'])
            ->select('orders.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            ->addIndexColumn()

            // رقم الطلب
            ->editColumn('id', function ($row) {
                return '<span class="fw-bold text-primary">#' . str_pad($row->id, 6, '0', STR_PAD_LEFT) . '</span>';
            })

            // العميل
            ->addColumn('customer', function ($row) {
                $userName = $row->user ? e($row->user->name) : 'عميل محذوف';
                $userEmail = $row->user ? e($row->user->email) : '-';

                return '
                    <div class="text-center">
                        <div class="fw-bold">' . $userName . '</div>
                        <small class="text-muted">' . $userEmail . '</small>
                    </div>';
            })

            // عدد المنتجات
            ->addColumn('items_count', function ($row) {
                $count = $row->items->count();
                $totalQty = $row->items->sum('quantity');

                return '
                    <div class="text-center">
                        <span class="badge bg-info">' . $count . ' منتج</span>
                        <small class="text-muted d-block mt-1">' . $totalQty . ' قطعة</small>
                    </div>';
            })

            // المبلغ الإجمالي
            ->editColumn('total', function ($row) {
                return '
                    <div class="text-center">
                        <div class="fw-bold text-success">' . number_format($row->total, 2) . ' ج.م</div>
                        <small class="text-muted">من ' . number_format($row->subtotal, 2) . ' ج.م</small>
                    </div>';
            })

            // طريقة الدفع
            ->editColumn('payment_method', function ($row) {
                $methods = [
                    'cash' => ['نقدي', 'success', 'fa-money-bill-wave'],
                    'card' => ['بطاقة', 'info', 'fa-credit-card'],
                    'wallet' => ['محفظة', 'warning', 'fa-wallet'],
                ];

                $method = $methods[$row->payment_method] ?? ['غير محدد', 'secondary', 'fa-question'];

                return '<span class="badge bg-' . $method[1] . '">
                    <i class="fas ' . $method[2] . ' me-1"></i>' . $method[0] . '
                </span>';
            })

            // حالة الدفع
            ->editColumn('payment_status', function ($row) {
                $statuses = [
                    'pending' => ['قيد الانتظار', 'warning', 'fa-clock'],
                    'paid' => ['مدفوع', 'success', 'fa-check-circle'],
                    'failed' => ['فشل', 'danger', 'fa-times-circle'],
                ];

                $status = $statuses[$row->payment_status] ?? ['غير محدد', 'secondary', 'fa-question'];

                return '<span class="badge bg-' . $status[1] . '">
                    <i class="fas ' . $status[2] . ' me-1"></i>' . $status[0] . '
                </span>';
            })

            // حالة الطلب
            ->editColumn('order_status', function ($row) {
                $statuses = [
                    'pending' => ['جديد', 'secondary', 'fa-circle'],
                    'processing' => ['قيد التجهيز', 'info', 'fa-spinner'],
                    'shipped' => ['قيد الشحن', 'primary', 'fa-truck'],
                    'delivered' => ['تم التوصيل', 'success', 'fa-check-circle'],
                    'cancelled' => ['ملغي', 'danger', 'fa-times-circle'],
                ];

                $status = $statuses[$row->order_status] ?? ['غير محدد', 'secondary', 'fa-question'];

                return '<span class="badge bg-' . $status[1] . ' py-2 px-3">
                    <i class="fas ' . $status[2] . ' me-1"></i>' . $status[0] . '
                </span>';
            })

            // الكوبون
            ->addColumn('coupon', function ($row) {
                if ($row->coupon) {
                    return '<span class="badge bg-success">
                        <i class="fas fa-ticket-alt me-1"></i>' . e($row->coupon->code) . '
                    </span>';
                }
                return '<span class="text-muted">-</span>';
            })

            // تاريخ الطلب
            ->editColumn('created_at', function ($row) {
                return '
                    <div class="text-center">
                        <div>' . $row->created_at->format('Y-m-d') . '</div>
                        <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                        <small class="badge bg-light text-dark border mt-1 d-block">' . $row->created_at->diffForHumans() . '</small>
                    </div>';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.order.action', compact('row'))->render();
            });

        return $datatable;
    }

    protected function buttons(): array
    {
        return [
            [
                'extend' => 'collection',
                'text' => '<i class="fas fa-download me-2"></i> تصدير',
                'className' => 'btn btn-sm btn-primary dropdown-toggle',
                'buttons' => [
                    [
                        'extend' => 'excel',
                        'text' => '<i class="fas fa-file-excel me-2"></i> Excel',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'csv',
                        'text' => '<i class="fas fa-file-csv me-2"></i> CSV',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'pdf',
                        'text' => '<i class="fas fa-file-pdf me-2"></i> PDF',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend' => 'print',
                        'text' => '<i class="fas fa-print me-2"></i> طباعة',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                ],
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
                ->addClass('text-center notexport fw-bold')
                ->width('40px')
                ->responsivePriority(1),

            Column::make('id')
                ->title('رقم الطلب')
                ->addClass('text-center')
                ->responsivePriority(1),

            Column::make('customer')
                ->title('العميل')
                ->orderable(false)
                ->addClass('text-center')
                ->responsivePriority(2),

            Column::make('items_count')
                ->title('المنتجات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->responsivePriority(3),

            Column::make('total')
                ->title('المبلغ الإجمالي')
                ->addClass('text-center')
                ->responsivePriority(2),

            Column::make('payment_method')
                ->title('طريقة الدفع')
                ->addClass('text-center')
                ->responsivePriority(4),

            Column::make('payment_status')
                ->title('حالة الدفع')
                ->addClass('text-center')
                ->responsivePriority(5),

            Column::make('order_status')
                ->title('حالة الطلب')
                ->addClass('text-center')
                ->responsivePriority(3),

            Column::make('coupon')
                ->title('الكوبون')
                ->orderable(false)
                ->addClass('text-center')
                ->responsivePriority(6),

            Column::make('created_at')
                ->title('تاريخ الطلب')
                ->addClass('text-center')
                ->responsivePriority(4),

            Column::make('action')
                ->title('الإجراءات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('notexport text-center')
                ->width('120px')
                ->responsivePriority(1),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'id',
            'customer',
            'items_count',
            'total',
            'payment_method',
            'payment_status',
            'order_status',
            'coupon',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return [
            'id',
            'payment_method',
            'payment_status',
            'order_status',
            'created_at'
        ];
    }

    protected function getCustomOrder(): array
    {
        return [1, 'desc']; 
    }
}
