<?php

namespace App\DataTables\Admin\Transaction;

use App\DataTables\DataTable;
use App\Models\Transaction;
use Yajra\DataTables\Html\Column;

class TransactionDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'transactions-table';
    }

    public function resource()
    {
        return Transaction::with(['order', 'user'])->latest();
    }

    protected function addCustomColumns($datatable)
    {
        $datatable

            // رقم المعاملة
            ->editColumn('transaction_id', function ($row) {
                return '
                    <div class="text-center">
                        <span class="badge bg-primary rounded-pill px-3 py-2">
                            ' . e($row->transaction_id) . '
                        </span>
                    </div>
                ';
            })

            // رقم الطلب (بدون route)
            ->editColumn('order_id', function ($row) {
                return $row->order_id
                    ? '
                        <div class="text-center">
                            <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                #' . e($row->order_id) . '
                            </span>
                        </div>
                      '
                    : '<div class="text-center"><span class="text-muted">-</span></div>';
            })

            // المستخدم
            ->editColumn('user_id', function ($row) {
                if (!$row->user) {
                    return '<div class="text-center"><span class="text-muted">غير محدد</span></div>';
                }

                return '
                    <div class="text-center">
                        <div class="fw-bold text-primary">
                            ' . e($row->user->name) . '
                        </div>
                        <small class="text-muted">
                            ' . e($row->user->email) . '
                        </small>
                    </div>
                ';
            })

            // المبلغ
            ->editColumn('amount', function ($row) {
                return '
                    <div class="text-center">
                        <div class="fw-bold text-success fs-6">
                            ' . number_format($row->amount, 2) . ' ج.م
                        </div>
                    </div>
                ';
            })

            // مزود الخدمة
            ->editColumn('provider', function ($row) {
                $providers = [
                    'paymob' => ['text' => 'Paymob', 'color' => 'primary'],
                    'fawry' => ['text' => 'Fawry', 'color' => 'warning'],
                    'vodafone_cash' => ['text' => 'Vodafone Cash', 'color' => 'danger'],
                    'paypal' => ['text' => 'PayPal', 'color' => 'info'],
                    'stripe' => ['text' => 'Stripe', 'color' => 'dark'],
                ];

                $provider = $providers[$row->provider] ?? [
                    'text' => ucfirst($row->provider),
                    'color' => 'secondary'
                ];

                return '
                    <div class="text-center">
                        <span class="badge bg-' . $provider['color'] . ' rounded-pill px-3 py-2">
                            ' . $provider['text'] . '
                        </span>
                    </div>
                ';
            })

            // رقم الدفع
            ->editColumn('order_payment_id', function ($row) {
                return '
                    <div class="text-center">
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                            #' . e($row->order_payment_id) . '
                        </span>
                    </div>
                ';
            })

            // الحالة
            ->editColumn('status', function ($row) {
                $statuses = [
                    'success'   => ['text' => 'ناجحة', 'color' => 'success', 'icon' => 'fa-check-circle'],
                    'pending'   => ['text' => 'قيد الانتظار', 'color' => 'warning', 'icon' => 'fa-clock'],
                    'failed'    => ['text' => 'فاشلة', 'color' => 'danger', 'icon' => 'fa-times-circle'],
                    'cancelled' => ['text' => 'ملغاة', 'color' => 'secondary', 'icon' => 'fa-ban'],
                ];

                $status = $statuses[$row->status] ?? [
                    'text' => ucfirst($row->status),
                    'color' => 'secondary',
                    'icon' => 'fa-question'
                ];

                return '
                    <div class="text-center">
                        <span class="badge bg-' . $status['color'] . '">
                            <i class="fas ' . $status['icon'] . ' me-1"></i>
                            ' . $status['text'] . '
                        </span>
                    </div>
                ';
            })

            // تاريخ الإنشاء
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? '
                        <div class="text-center">
                            <div>' . $row->created_at->format('Y-m-d') . '</div>
                            <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                        </div>
                      '
                    : '<div class="text-center">-</div>';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.Transaction.action', compact('row'))->render();
            });
    }

    /**
     * نفس Logic أزرار ProductDataTable (Export فقط)
     */
    protected function buttons(): array
    {
        return [
            [
                'extend' => 'collection',
                'text' => '<i class="fas fa-download"></i> تصدير',
                'className' => 'btn btn-primary btn-sm dropdown-toggle m-1',
                'buttons' => [
                    [
                        'extend' => 'excel',
                        'text' => '<i class="fas fa-file-excel text-success me-2"></i> Excel',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)']
                    ],
                    [
                        'extend' => 'csv',
                        'text' => '<i class="fas fa-file-csv text-info me-2"></i> CSV',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)']
                    ],
                    [
                        'extend' => 'pdf',
                        'text' => '<i class="fas fa-file-pdf text-danger me-2"></i> PDF',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)']
                    ],
                    [
                        'extend' => 'print',
                        'text' => '<i class="fas fa-print text-secondary me-2"></i> طباعة',
                        'className' => 'dropdown-item',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)']
                    ],
                ]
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
                ->addClass('text-center notexport')
                ->responsivePriority(1),

            Column::make('transaction_id')->title('رقم المعاملة')->addClass('text-center'),
            Column::make('order_id')->title('رقم الطلب')->addClass('text-center'),
            Column::make('user_id')->title('المستخدم')->addClass('text-center'),
            Column::make('amount')->title('المبلغ')->addClass('text-center'),
            Column::make('provider')->title('مزود الخدمة')->addClass('text-center'),
            Column::make('order_payment_id')->title('رقم الدفع')->addClass('text-center'),
            Column::make('status')->title('الحالة')->addClass('text-center'),
            Column::make('created_at')->title('تاريخ الإنشاء')->addClass('text-center'),

            Column::make('action')
                ->title('الإجراءات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport'),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'transaction_id',
            'order_id',
            'user_id',
            'amount',
            'provider',
            'order_payment_id',
            'status',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['transaction_id', 'order_id', 'amount', 'provider', 'status', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [7, 'desc']; // أحدث المعاملات أولاً
    }
}
