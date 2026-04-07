<?php

namespace App\DataTables\Admin\Brand;

use App\DataTables\DataTable;
use App\Models\Brand;
use Yajra\DataTables\Html\Column;

class BrandDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'brands-table';
    }

    public function resource()
    {
        return Brand::with('category')->select('brands.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // logo
            ->editColumn('logo', function ($row) {
                if ($row->logo) {
                    return '
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="' . asset('storage/' . $row->logo) . '"
                                 alt="' . e($row->name) . '"
                                 class="rounded-circle object-fit-cover"
                                 style="width: 50px; height: 50px; cursor: pointer;"
                                 onclick="showImageModal(\'' . asset('storage/' . $row->logo) . '\', \'' . e($row->name) . '\')">
                        </div>';
                }

                return '
                    <div class="text-center">
                        <i class="fas fa-image text-muted"></i>
                    </div>';
            })

            // name + slug
            ->editColumn('name', function ($row) {
                return '
                    <div class="text-center">
                        <div class="fw-bold text-primary">' . e($row->name) . '</div>
                        <small class="text-muted">' . e($row->slug) . '</small>
                    </div>';
            })

            // category name (لو حابب تظهرها)
            ->addColumn('category', function ($row) {
                return $row->category
                    ? '<div class="text-center">' . e($row->category->name) . '</div>'
                    : '<div class="text-center text-muted">بدون فئة</div>';
            })

            // is_active
            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? $this->badge('مفعل', 'success')
                    : $this->badge('غير مفعل', 'danger');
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
                // غيّر المسار حسب فولدر الـ view عندك
                return view('admin.dashboard.brand.action', compact('row'))->render();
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
            [
                'text' => '<i class="fas fa-plus me-2"></i> إضافة براند',
                'className' => 'fs-7 m-1',
                'action' => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.brands.create') . '";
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
                ->width(30)
                ->addClass('text-center notexport')
                ->responsivePriority(1),

            Column::make('logo')
                ->title('الشعار')
                ->orderable(false)
                ->addClass('text-center notexport')
                ->width(80)
                ->responsivePriority(2),

            Column::make('name')
                ->title('اسم البراند')
                ->addClass('text-center')
                ->responsivePriority(1),

            Column::make('category')
                ->title('الفئة')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->responsivePriority(3),

            Column::make('is_active')
                ->title('الحالة')
                ->addClass('text-center')
                ->width(100)
                ->responsivePriority(3),

            Column::make('created_at')
                ->title('تاريخ الإنشاء')
                ->addClass('text-center')
                ->responsivePriority(4),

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
        return ['action', 'is_active', 'logo', 'name', 'category', 'created_at'];
    }

    protected function filterableColumns(): array
    {
        return ['name', 'is_active', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [2, 'asc'];
    }
}
