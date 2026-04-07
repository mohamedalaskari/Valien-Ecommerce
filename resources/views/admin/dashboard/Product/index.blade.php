@extends('admin.layouts.app')

@include('admin.datatable.link')
@section('title', 'إدارة المنتجات')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-box-open text-primary"></i>
                    إدارة المنتجات
                </h2>
                <p class="text-muted mb-0">عرض وإدارة جميع المنتجات في المتجر</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-left-primary shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    إجمالي المنتجات
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \App\Models\Product::count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-boxes fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-success shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    المنتجات النشطة
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \App\Models\Product::where('status', 'active')->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-warning shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    مخزون منخفض
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \App\Models\Product::where('stock', '<', 10)->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-left-info shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    المنتجات مع فيديو
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \App\Models\Product::whereNotNull('video')->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-video fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DataTable Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list"></i>
                    قائمة المنتجات
                </h6>
            </div>
            <div class="card-body">
                {!! $dataTable->table(['class' => 'table table-hover align-middle'], true) !!}
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">صورة المنتج</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product Image" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<!-- ✅ Video Modal الجديد -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="videoModalLabel">فيديو المنتج</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4 bg-dark">
                <video id="modalVideo" controls class="w-100 rounded shadow" style="max-height: 70vh;">
                    <source src="" type="video/mp4">
                    متصفحك لا يدعم تشغيل الفيديوهات.
                </video>
            </div>
        </div>
    </div>
</div>

{!! $dataTable->scripts() !!}
@include('admin.datatable.script')

<script>
    $(document).ready(function() {
        // Image Modal
        window.showImageModal = function(imageUrl, productName) {
            $('#modalImage').attr('src', imageUrl);
            $('#imageModalLabel').text(productName);
            $('#imageModal').modal('show');
        };

        // ✅ Video Modal الجديد
        window.playVideoModal = function(videoUrl, productName) {
            $('#modalVideo source').attr('src', videoUrl);
            $('#videoModalLabel').text(productName);
            $('#videoModal').modal('show');
            $('#modalVideo')[0].load(); // إعادة تحميل الفيديو
        };

        // Delete Product with SweetAlert
        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var productName = $(this).data('name') || 'هذا المنتج';
            var deleteUrl = "{{ route('admin.products.destroy', ':id') }}".replace(':id', id);

            Swal.fire({
                title: 'هل أنت متأكد؟',
                html: `سيتم حذف المنتج <strong>${productName}</strong> وجميع صوره وفيديوه بشكل نهائي!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> نعم، احذف!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> إلغاء',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value.success) {
                        Swal.fire({
                            title: 'تم الحذف!',
                            text: result.value.message || 'تم حذف المنتج بنجاح',
                            icon: 'success',
                            confirmButtonText: 'حسناً',
                            timer: 3000
                        });
                        $('#products-table').DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            title: 'خطأ!',
                            text: result.value.message || 'حدث خطأ أثناء الحذف',
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                }
            }).catch((error) => {
                Swal.fire({
                    title: 'خطأ!',
                    text: 'حدث خطأ في الاتصال بالخادم',
                    icon: 'error',
                    confirmButtonText: 'حسناً'
                });
            });
        });

        // ✅ Delete Video الجديد
        window.deleteVideo = function(productId, productName) {
            Swal.fire({
                title: 'حذف الفيديو؟',
                html: `سيتم حذف فيديو المنتج <strong>${productName}</strong> بشكل نهائي`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> نعم، احذف الفيديو!',
                cancelButtonText: '<i class="fas fa-times me-1"></i> إلغاء',
                reverseButtons: true,
                showLoaderOnConfirm: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/products/${productId}/video`,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').getAttribute('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'تم الحذف!',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000
                                });
                                $('#products-table').DataTable().ajax.reload();
                            } else {
                                Swal.fire('خطأ!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('خطأ!', 'حدث خطأ أثناء حذف الفيديو', 'error');
                        }
                    });
                }
            });
        };

        // Delete Single Image
        $(document).on('click', '.delete-image-btn', function(e) {
            e.preventDefault();
            var productId = $(this).data('product-id');
            var color = $(this).data('color');
            var imageIndex = $(this).data('image-index');
            var deleteUrl = "{{ route('admin.products.delete-image', ':id') }}".replace(':id', productId);

            Swal.fire({
                title: 'حذف الصورة؟',
                text: 'سيتم حذف هذه الصورة بشكل نهائي',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            color: color,
                            image_index: imageIndex
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'تم الحذف!',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000
                                });
                                $('#products-table').DataTable().ajax.reload();
                            } else {
                                Swal.fire('خطأ!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('خطأ!', 'حدث خطأ أثناء حذف الصورة', 'error');
                        }
                    });
                }
            });
        });

        // Toggle Status
        $(document).on('click', '.toggle-status', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var currentStatus = $(this).data('status');
            var newStatus = currentStatus === 'active' ? 'inactive' : 'active';

            $.ajax({
                url: "{{ route('admin.products.update', ':id') }}".replace(':id', id),
                type: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    status: newStatus,
                    _method: 'PUT'
                },
                success: function(response) {
                    if (response.success) {
                        $('#products-table').DataTable().ajax.reload();
                        toastr.success('تم تغيير حالة المنتج بنجاح');
                    }
                }
            });
        });
    });
</script>

<style>
    .border-left-primary { border-left: 4px solid #4e73df !important; }
    .border-left-success { border-left: 4px solid #1cc88a !important; }
    .border-left-warning { border-left: 4px solid #f6c23e !important; }
    .border-left-danger { border-left: 4px solid #e74a3b !important; }
    .border-left-info { border-left: 4px solid #36b9cc !important; } /* ✅ للفيديو */

    .product-thumb {
        transition: transform 0.3s ease;
    }

    .product-thumb:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    /* ✅ Video thumbnail styles */
    video[muted] {
        transition: transform 0.2s ease;
    }

    video[muted]:hover {
        transform: scale(1.1);
    }

    #imageModal .modal-body img,
    #videoModal .modal-body video {
        max-height: 70vh;
        object-fit: contain;
    }

    .card {
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
    }
</style>

@endsection
