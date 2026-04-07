<?php

namespace App\DataTables\Admin\User;

use App\DataTables\DataTable;
use App\Models\User;
use Yajra\DataTables\Html\Column;

class UserDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'users-table';
    }

    public function resource()
    {
        return User::query()
            ->where('role', 'user');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            ->editColumn('name', function ($row) {
                return '
                    <div class="text-center">
                        <div class="fw-bold text-primary">' . e($row->name) . '</div>
                        <small class="text-muted">' . e($row->email) . '</small>
                    </div>
                ';
            })

            // الهاتف
            ->editColumn('phone', function ($row) {
                return $row->phone
                    ? '<span class="badge bg-light text-dark">' . e($row->phone) . '</span>'
                    : '<span class="text-muted">لا يوجد</span>';
            })

            // النوع (ذكر/أنثى)
            ->editColumn('gender', function ($row) {
                if (! $row->gender) {
                    return '<span class="text-muted">غير محدد</span>';
                }

                return $row->gender === 'male'
                    ? $this->badge('ذكر', 'info')
                    : $this->badge('أنثى', 'warning');
            })

            // الدور (أدمن / مستخدم)
            ->editColumn('role', function ($row) {
                return $row->role === 'admin'
                    ? $this->badge('مشرف', 'dark')
                    : $this->badge('مستخدم', 'secondary');
            })

            // الحالة (مفعل / غير مفعل)
            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? $this->badge('مفعل', 'success')
                    : $this->badge('غير مفعل', 'danger');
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
                    : '-';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.user.action', compact('row'))->render();
            });
    }

    protected function buttons(): array
    {
        return [
            [
                'extend'     => 'collection',
                'text'       => '<i class="fas fa-download"></i> الإجراءات',
                'className'  => 'fs-7 dropdown-toggle m-1',
                'buttons'    => [
                    [
                        'extend'        => 'excel',
                        'text'          => 'Excel <i class="fas fa-file-excel text-success ms-2"></i>',
                        'className'     => 'dropdown-item text-end',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'csv',
                        'text'          => 'CSV <i class="fas fa-file-csv text-info ms-2"></i>',
                        'className'     => 'dropdown-item text-end',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'pdf',
                        'text'          => 'PDF <i class="fas fa-file-pdf text-danger ms-2"></i>',
                        'className'     => 'dropdown-item text-end',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                    [
                        'extend'        => 'print',
                        'text'          => 'طباعة <i class="fas fa-print text-secondary ms-2"></i>',
                        'className'     => 'dropdown-item text-end',
                        'exportOptions' => ['columns' => ':visible:not(.notexport)'],
                    ],
                ],
            ],
            [
                'text'      => '<i class="fas fa-plus me-2"></i> إضافة مستخدم',
                'className' => 'fs-7 m-1',
                'action'    => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.users.create') . '";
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

            Column::make('name')
                ->title('الاسم / البريد')
                ->addClass('text-center')
                ->responsivePriority(1),

            Column::make('phone')
                ->title('رقم الهاتف')
                ->addClass('text-center')
                ->responsivePriority(3),

            Column::make('gender')
                ->title('النوع')
                ->addClass('text-center')
                ->responsivePriority(4),

            Column::make('role')
                ->title('الدور')
                ->addClass('text-center')
                ->responsivePriority(2),

            Column::make('is_active')
                ->title('الحالة')
                ->addClass('text-center')
                ->responsivePriority(5),

            Column::make('created_at')
                ->title('تاريخ التسجيل')
                ->addClass('text-center')
                ->responsivePriority(6),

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
            'name',
            'phone',
            'gender',
            'role',
            'is_active',
            'created_at',
            'action',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['name', 'email', 'phone', 'role', 'is_active', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [6, 'desc'];
    }
}
