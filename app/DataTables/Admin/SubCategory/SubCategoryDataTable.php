<?php

namespace App\DataTables\Admin\SubCategory;

use App\DataTables\DataTable;
use App\Models\Subcategory;
use Yajra\DataTables\Html\Column;

class SubCategoryDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'subcategories-table';
    }

    public function resource()
    {
        return Subcategory::query()
            ->with('category')
            ->select('subcategories.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // الفئة الأم
            ->addColumn('category_name', function ($row) {
                return $row->category
                    ? '<span class="badge bg-primary">' . e($row->category->name) . '</span>'
                    : '<span class="badge bg-secondary">-</span>';
            })

            // اسم التصنيف الفرعي مع الـ slug
            ->editColumn('name', function ($row) {
                return '<div class="text-start">
                            <div class="fw-bold text-primary">' . e($row->name) . '</div>
                            <small class="text-muted">SKU: ' . e($row->slug) . '</small>
                        </div>';
            })

            // عدد المنتجات
            ->addColumn('products_count', function ($row) {
                $count = $row->products_count ?? $row->products()->count();
                $badgeClass = $count > 0 ? 'success' : 'secondary';
                $icon = $count > 0 ? 'fa-boxes' : 'fa-box-open';

                return '<div class="text-center">
                            <div class="badge bg-' . $badgeClass . ' mb-1">
                                <i class="fas ' . $icon . ' me-1"></i>' . $count . '
                            </div>
                            <small class="text-muted">منتج</small>
                        </div>';
            })

            // الحالة
            ->editColumn('is_active', function ($row) {
                $statuses = [
                    1 => ['text' => 'مفعل', 'color' => 'success', 'icon' => 'fa-check-circle'],
                    0 => ['text' => 'غير مفعل', 'color' => 'danger', 'icon' => 'fa-times-circle']
                ];

                $status = $statuses[$row->is_active] ?? ['text' => 'غير محدد', 'color' => 'secondary', 'icon' => 'fa-question'];

                return '<div class="text-center">
                            <span class="badge bg-' . $status['color'] . '">
                                <i class="fas ' . $status['icon'] . ' me-1"></i>
                                ' . $status['text'] . '
                            </span>
                        </div>';
            })

            // تاريخ الإنشاء
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? '<div class="text-center">
                          <div>' . $row->created_at->format('Y-m-d') . '</div>
                          <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                       </div>'
                    : '<div class="text-center">-</div>';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.Subcategory.action', compact('row'))->render();
            });
    }

    protected function buttons(): array
    {
        return [
            // أزرار التصدير
            [
                'extend' => 'collection',
                'text' => '<i class="fas fa-download"></i> الإجراءات',
                'className' => 'fs-7 dropdown-toggle m-1',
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
            // زر إضافة تصنيف فرعي
            [
                'text' => '<i class="fas fa-plus me-2"></i> إضافة تصنيف',
                'className' => 'fs-7 m-1',
                'action' => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.subcategories.create') . '";
                }'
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
                ->addClass('text-center notexport')
                ->responsivePriority(1),

            Column::make('category_name')
                ->title('الفئة الأم')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(120)
                ->responsivePriority(2),

            Column::make('name')
                ->title('اسم التصنيف')
                ->addClass('text-start')
                ->responsivePriority(1),

            Column::make('products_count')
                ->title('المنتجات')
                ->orderable(true)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(100)
                ->responsivePriority(3),

            Column::make('is_active')
                ->title('الحالة')
                ->addClass('text-center')
                ->width(120)
                ->responsivePriority(4),

            Column::make('created_at')
                ->title('تاريخ الإضافة')
                ->addClass('text-center')
                ->width(140)
                ->responsivePriority(5),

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
        return ['action', 'category_name', 'name', 'products_count', 'is_active', 'created_at'];
    }

    protected function filterableColumns(): array
    {
        return ['name', 'is_active', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [2, 'asc']; // ترتيب حسب اسم التصنيف
    }
}
