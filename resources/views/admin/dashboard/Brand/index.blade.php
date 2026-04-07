@extends('admin.layouts.app')

@include('admin.datatable.link')
@section('title', 'إدارة الفئات')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <div class="card">
                <div class="card-body">
                    {!! $dataTable->table(['class' => 'table table-hover align-middle'], true) !!}
                </div>
            </div>
        </div>
    </div>

    {!! $dataTable->scripts() !!}
    @include('admin.datatable.script')

    <script>
        $(document).ready(function() {
            // Delete with SweetAlert
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var deleteUrl = "{{ route('admin.brands.destroy', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من التراجع عن هذا الإجراء!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، احذف!',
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
                            success: function(response) {
                                if (response.success == true) {
                                    Swal.fire({
                                        title: response.message,
                                        text: 'تم حذف الفئة بنجاح',
                                        icon: 'success',
                                        confirmButtonText: 'حسناً',
                                        timer: 4000
                                    });
                                    $('#categories-table').DataTable().ajax.reload();
                                } else {
                                    Swal.fire({
                                        title: 'خطأ!',
                                        text: 'حدث خطأ أثناء الحذف',
                                        icon: 'error',
                                        confirmButtonText: 'حسناً'
                                    });
                                }
                            }

                        });
                    }
                });
            });
        });
    </script>

@endsection
