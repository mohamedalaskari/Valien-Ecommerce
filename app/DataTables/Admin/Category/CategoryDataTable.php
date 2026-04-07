<?php

namespace App\DataTables\Admin\Category;

use App\DataTables\DataTable;
use App\Models\Category;
use Yajra\DataTables\Html\Column;

class CategoryDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'categories-table';
    }

    public function resource()
    {
        return Category::query();
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // عمود الصورة مع معاينة
            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<div class="d-flex align-items-center justify-content-center">
                                <img src="' . asset('storage/' . $row->image) . '" 
                                     alt="' . $row->name . '" 
                                     class="rounded-circle object-fit-cover" 
                                     style="width: 50px; height: 50px; cursor: pointer;"
                                     onclick="showImageModal(\'' . asset('storage/' . $row->image) . '\', \'' . $row->name . '\')">
                            </div>';
                }
                return '<div class="text-center">
                            <i class="fas fa-image text-muted"></i>
                        </div>';
            })

            // اسم الفئة مع الـ slug
            ->editColumn('name', function ($row) {
                return '<div class="text-center">
                            <div class="fw-bold text-primary">' . $row->name . '</div>
                            <small class="text-muted">' . $row->slug . '</small>
                        </div>';
            })

            // عرض الألوان كـ gradient preview
            ->addColumn('colors', function ($row) {
                $opacity = $row->opacity / 100;
                $rgb1 = $this->hexToRgb($row->color1);
                $rgb2 = $this->hexToRgb($row->color2);
                
                return '<div class="d-flex flex-column align-items-center gap-2">
                            <!-- Gradient Preview -->
                            <div class="gradient-preview" 
                                 style="width: 100px; 
                                        height: 40px; 
                                        background: linear-gradient(135deg, 
                                                    rgba(' . $rgb1['r'] . ', ' . $rgb1['g'] . ', ' . $rgb1['b'] . ', ' . $opacity . ') 0%, 
                                                    rgba(' . $rgb2['r'] . ', ' . $rgb2['g'] . ', ' . $rgb2['b'] . ', ' . $opacity . ') 100%);
                                        border-radius: 8px;
                                        box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            </div>
                            <!-- Color Codes -->
                            <div class="d-flex gap-2">
                                <span class="badge" style="background-color: ' . $row->color1 . '; color: white; font-size: 0.7rem;">
                                    ' . $row->color1 . '
                                </span>
                                <span class="badge" style="background-color: ' . $row->color2 . '; color: white; font-size: 0.7rem;">
                                    ' . $row->color2 . '
                                </span>
                            </div>
                        </div>';
            })

            // Opacity مع عرض مرئي
            ->addColumn('opacity', function ($row) {
                return '<div class="text-center">
                            <div class="progress" style="height: 20px; width: 80px; margin: 0 auto;">
                                <div class="progress-bar bg-info" 
                                     role="progressbar" 
                                     style="width: ' . $row->opacity . '%;" 
                                     aria-valuenow="' . $row->opacity . '" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    ' . $row->opacity . '%
                                </div>
                            </div>
                        </div>';
            })

            // الحالة
            ->editColumn('is_active', function ($row) {
                return $row->is_active
                    ? $this->badge('مفعل', 'success')
                    : $this->badge('غير مفعل', 'danger');
            })

            // تاريخ الإنشاء
            ->editColumn('created_at', function ($row) {
                return $row->created_at 
                    ? '<div class="text-center">
                           <div>' . $row->created_at->format('Y-m-d') . '</div>
                           <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                       </div>' 
                    : '-';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.Category.action', compact('row'))->render();
            });
    }

    // Helper function لتحويل Hex to RGB
    private function hexToRgb($hex)
    {
        $hex = str_replace('#', '', $hex);
        
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        
        return ['r' => $r, 'g' => $g, 'b' => $b];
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
            // زر إضافة فئة
            [
                'text' => '<i class="fas fa-plus me-2"></i> إضافة فئة',
                'className' => 'fs-7 m-1',
                'action' => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.categories.create') . '";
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
            
            Column::make('image')
                ->title('الصورة')
                ->orderable(false)
                ->addClass('text-center notexport')
                ->width(80)
                ->responsivePriority(2),

            Column::make('name')
                ->title('اسم الفئة')
                ->addClass('text-center')
                ->responsivePriority(1),

            Column::make('colors')
                ->title('الألوان')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(150)
                ->responsivePriority(4),

            Column::make('opacity')
                ->title('الشفافية')
                ->orderable(true)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(120)
                ->responsivePriority(5),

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
        return ['action', 'is_active', 'image', 'name', 'colors', 'opacity', 'created_at'];
    }   

    protected function filterableColumns(): array
    {
        return ['name', 'is_active', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [2, 'asc']; // ترتيب حسب اسم الفئة
    }
}