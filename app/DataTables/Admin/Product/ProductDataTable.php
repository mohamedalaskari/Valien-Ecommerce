<?php

namespace App\DataTables\Admin\Product;

use App\DataTables\DataTable;
use App\Models\Product;
use Yajra\DataTables\Html\Column;

class ProductDataTable extends DataTable
{
    protected function getTableId(): string
    {
        return 'products-table';
    }

    public function resource()
    {
        return Product::query()
            ->with(['subcategory', 'brand'])  // ✅ إزالة category
            ->select('products.*');
    }

    protected function addCustomColumns($datatable)
    {
        $datatable
            // الصورة الرئيسية
            ->editColumn('images', function ($row) {
                $images = $row->images ?? [];

                // Get first image from any color
                $firstImage = null;
                $totalImages = 0;

                if (is_array($images) && !empty($images)) {
                    foreach ($images as $color => $colorImages) {
                        if (is_array($colorImages) && !empty($colorImages)) {
                            if (!$firstImage) {
                                $firstImage = $colorImages[0];
                            }
                            $totalImages += count($colorImages);
                        }
                    }
                }

                if ($firstImage) {
                    $imageUrl = asset('storage/' . $firstImage);
                    return '
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="position-relative">
                                <img src="' . $imageUrl . '"
                                     alt="' . e($row->name) . '"
                                     class="rounded object-fit-cover product-thumb"
                                     style="width: 60px; height: 60px; cursor: pointer; border: 2px solid #e2e8f0;"
                                     onclick="showImageModal(\'' . $imageUrl . '\', \'' . e($row->name) . '\')">
                                ' . ($totalImages > 1
                        ? '<span class="badge bg-primary position-absolute top-0 start-100 translate-middle" style="font-size: 0.65rem;">+' . ($totalImages - 1) . '</span>'
                        : ''
                    ) . '
                            </div>
                        </div>';
                }

                return '
                    <div class="text-center">
                        <div class="d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px; background: #f7fafc; border-radius: 8px;">
                          <i class="fas fa-box text-muted" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>';
            })

            // ✅ عمود الفيديو الجديد
            ->addColumn('video_display', function ($row) {
                if ($row->has_video) {
                    $videoUrl = $row->video_url;
                    return '
                        <div class="text-center">
                            <div class="position-relative">
                                <video width="50" height="40" class="rounded shadow-sm" muted
                                       onmouseover="this.play()" onmouseout="this.pause();this.currentTime=0;">
                                    <source src="' . $videoUrl . '" type="video/mp4">
                                </video>
                                <button class="btn btn-sm btn-outline-primary position-absolute top-0 start-100 translate-middle p-0"
                                        style="width: 18px; height: 18px; border-radius: 50%; font-size: 0.7rem;"
                                        onclick="playVideoModal(\'' . $videoUrl . '\', \'' . e($row->name) . '\')">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>
                        </div>';
                }

                return '
                    <div class="text-center">
                        <div class="d-flex align-items-center justify-content-center p-2"
                             style="width: 50px; height: 40px; background: #f8f9fa; border-radius: 6px; border: 2px dashed #dee2e6;">
                           <i class="fas fa-video text-muted" style="font-size: 1.1rem;"></i>
                        </div>
                    </div>';
            })

            // اسم المنتج + وصف مختصر
            ->editColumn('name', function ($row) {
                $description = $row->description
                    ? '<small class="text-muted d-block mt-1"
                              style="max-width: 250px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">'
                    . e(mb_substr($row->description, 0, 50)) . '...</small>'
                    : '';

                return '
                    <div>
                    <div class="fw-bold text-primary">' . e($row->name) . '</div>
                    <small class="text-muted">SKU: ' . ($row->slug ?? '-') . '</small>
                    ' . $description . '
                    </div>';
            })

            // السعر مع الخصم / final_price accessor
            ->addColumn('price_display', function ($row) {
                if ($row->has_discount) {
                    $discountPercent = round((($row->price - $row->discount_price) / $row->price) * 100);
                    return '
                        <div class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="text-decoration-line-through text-muted" style="font-size: 0.85rem;">
                                    ' . number_format($row->price, 2) . ' ج.م
                                </span>
                                <span class="badge bg-danger">' . $discountPercent . '%</span>
                            </div>
                            <div class="fw-bold text-success" style="font-size: 1.1rem;">
                                ' . number_format($row->final_price, 2) . ' ج.م
                            </div>
                        </div>';
                }

                return '
                    <div class="text-center">
                        <div class="fw-bold text-dark" style="font-size: 1.1rem;">
                            ' . number_format($row->final_price, 2) . ' ج.م
                        </div>
                    </div>';
            })

            // المخزون
            ->editColumn('stock', function ($row) {
                $stockClass = 'success';
                $stockIcon  = 'fa-check-circle';
                $stockText  = 'متوفر';

                if ($row->stock == 0) {
                    $stockClass = 'danger';
                    $stockIcon  = 'fa-times-circle';
                    $stockText  = 'نفذ';
                } elseif ($row->stock < 10) {
                    $stockClass = 'warning';
                    $stockIcon  = 'fa-exclamation-circle';
                    $stockText  = 'ينفذ قريباً';
                }

                return '
                    <div class="text-center">
                        <div class="badge bg-' . $stockClass . ' mb-1">
                            <i class="fas ' . $stockIcon . ' me-1"></i>
                            ' . $stockText . '
                        </div>
                        <div class="fw-bold">' . $row->stock . ' قطعة</div>
                    </div>';
            })

            // ✅ الفئة الفرعية فقط (بدون category)
            ->addColumn('category_display', function ($row) {
                $subcategory = $row->subcategory
                    ? '<span class="badge bg-info">' . e($row->subcategory->name) . '</span>'
                    : '<span class="badge bg-secondary">-</span>';

                return '
                    <div class="text-center d-flex flex-column align-items-center gap-1">
                    ' . $subcategory . '
                    </div>';
            })

            // العلامة التجارية
            ->addColumn('brand_display', function ($row) {
                return $row->brand
                    ? '
                        <div class="text-center">
                            <span class="badge bg-dark">' . e($row->brand->name) . '</span>
                        </div>'
                    : '
                        <div class="text-center">
                            <span class="text-muted">-</span>
                        </div>';
            })

            // الألوان المتاحة
            ->addColumn('colors_display', function ($row) {
                $images = $row->images ?? [];
                $colors = [];

                if (is_array($images)) {
                    foreach (array_keys($images) as $color) {
                        $colors[] = '<span class="badge bg-secondary">' . e($color) . '</span>';
                    }
                }

                return $colors
                    ? '<div class="text-center">' . implode(' ', $colors) . '</div>'
                    : '<div class="text-center text-muted">-</div>';
            })

            // الحالة
            ->editColumn('status', function ($row) {
                $statuses = [
                    'active'   => ['text' => 'نشط',       'color' => 'success',  'icon' => 'fa-check-circle'],
                    'inactive' => ['text' => 'غير نشط',   'color' => 'danger',   'icon' => 'fa-times-circle'],
                ];

                $status = $statuses[$row->status] ?? ['text' => 'غير محدد', 'color' => 'secondary', 'icon' => 'fa-question'];

                return '
                    <div class="text-center">
                    <span class="badge bg-' . $status['color'] . '">
                        <i class="fas ' . $status['icon'] . ' me-1"></i>
                        ' . $status['text'] . '
                    </span>
                    </div>';
            })

            // تاريخ الإنشاء
            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? '
                        <div class="text-center">
                            <div>' . $row->created_at->format('Y-m-d') . '</div>
                            <small class="text-muted">' . $row->created_at->format('h:i A') . '</small>
                        </div>'
                    : '
                        <div class="text-center">-</div>';
            })

            // الإجراءات
            ->addColumn('action', function ($row) {
                return view('admin.dashboard.Product.action', compact('row'))->render();
            });
    }

    protected function buttons(): array
    {
        return [
            [
                'extend'     => 'collection',
                'text'       => '<i class="fas fa-download"></i> تصدير',
                'className'  => 'btn btn-primary btn-sm dropdown-toggle m-1',
                'buttons'    => [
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
                'text'      => '<i class="fas fa-plus me-2"></i> إضافة منتج',
                'className' => 'btn btn-success btn-sm m-1',
                'action'    => 'function(e, dt, node, config) {
                    window.location.href = "' . route('admin.products.create') . '";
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
                ->addClass('text-center notexport')
                ->responsivePriority(1),

            Column::make('images')
                ->title('الصورة')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(100)
                ->responsivePriority(2),

            // ✅ عمود الفيديو الجديد
            Column::make('video_display')
                ->title('الفيديو')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(80)
                ->responsivePriority(3),

            Column::make('name')
                ->title('المنتج')
                ->addClass('text-start')
                ->responsivePriority(1),

            Column::make('price_display')
                ->title('السعر')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(150)
                ->responsivePriority(2),

            Column::make('stock')
                ->title('المخزون')
                ->addClass('text-center')
                ->width(120)
                ->responsivePriority(4),

            Column::make('colors_display')
                ->title('الألوان')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(150)
                ->responsivePriority(5),

            // ✅ الفئة الفرعية فقط (بدون category)
            Column::make('category_display')
                ->title('الفئة الفرعية')  // ✅ تغيير العنوان
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(150)
                ->responsivePriority(6),

            Column::make('brand_display')
                ->title('العلامة')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center notexport')
                ->width(100)
                ->responsivePriority(7),

            Column::make('status')
                ->title('الحالة')
                ->addClass('text-center')
                ->width(130)
                ->responsivePriority(3),

            Column::make('created_at')
                ->title('تاريخ الإضافة')
                ->addClass('text-center')
                ->width(140)
                ->responsivePriority(8),

            Column::make('action')
                ->title('الإجراءات')
                ->orderable(false)
                ->searchable(false)
                ->addClass('notexport text-center')
                ->width(120)
                ->responsivePriority(1),
        ];
    }

    protected function rawColumns(): array
    {
        return [
            'action',
            'images',
            'video_display',
            'name',
            'price_display',
            'stock',
            'colors_display',
            'category_display',
            'brand_display',
            'status',
            'created_at',
        ];
    }

    protected function filterableColumns(): array
    {
        return ['name', 'price', 'stock', 'status', 'created_at'];
    }

    protected function getCustomOrder(): array
    {
        return [10, 'desc'];
    }
}
