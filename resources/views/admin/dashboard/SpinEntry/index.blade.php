@extends('admin.layouts.app')

@include('admin.datatable.link')

@section('title', 'إدارة مكونات عجلة الحظ')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">إجمالي المكونات</p>
                                    <h5 class="font-weight-bolder mb-0" id="total-entries">
                                        <span class="spinner-border spinner-border-sm"></span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                    <i class="fas fa-cog text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">متاح للعجلة</p>
                                    <h5 class="font-weight-bolder mb-0 text-success" id="available-entries">
                                        <span class="spinner-border spinner-border-sm"></span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                    <i class="fas fa-check-circle text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">مخصص لمستخدمين</p>
                                    <h5 class="font-weight-bolder mb-0 text-info" id="assigned-entries">
                                        <span class="spinner-border spinner-border-sm"></span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                    <i class="fas fa-users text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-capitalize font-weight-bold">جوائز مستخدمة</p>
                                    <h5 class="font-weight-bolder mb-0 text-warning" id="used-rewards">
                                        <span class="spinner-border spinner-border-sm"></span>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                    <i class="fas fa-gift text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Table Card -->
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>قائمة مكونات عجلة الحظ</h6>
                    <!-- Bulk Actions -->
                    <div id="bulk-actions" style="display: none;">
                        <button type="button" class="btn btn-sm btn-danger" id="bulk-delete-btn">
                            <i class="fas fa-trash me-1"></i>
                            حذف المحدد (<span id="selected-count">0</span>)
                        </button>
                    </div>
                </div>
            </div>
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
    let selectedIds = [];
    const table = $('#spin-entries-table').DataTable();

    // Load Stats
    loadStats();

    function loadStats() {
        $.ajax({
            url: "{{ route('admin.spin_entries.stats') }}",
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const stats = response.stats;
                    $('#total-entries').text(stats.total_entries || 0);
                    $('#available-entries').text(stats.available_entries || 0);
                    $('#assigned-entries').text(stats.assigned_entries || 0);
                    $('#used-rewards').text(stats.used_rewards || 0);
                }
            },
            error: function() {
                $('#total-entries, #available-entries, #assigned-entries, #used-rewards').text('--');
            }
        });
    }

    // Checkbox Selection for Bulk Actions
    $(document).on('change', '.select-row', function() {
        const id = $(this).val();
        if ($(this).is(':checked')) {
            selectedIds.push(id);
        } else {
            selectedIds = selectedIds.filter(item => item !== id);
        }
        updateBulkActions();
    });

    // Select All Checkbox
    $(document).on('change', '#select-all', function() {
        const isChecked = $(this).is(':checked');
        $('.select-row').prop('checked', isChecked);

        if (isChecked) {
            selectedIds = $('.select-row').map(function() {
                return $(this).val();
            }).get();
        } else {
            selectedIds = [];
        }
        updateBulkActions();
    });

    function updateBulkActions() {
        $('#selected-count').text(selectedIds.length);
        if (selectedIds.length > 0) {
            $('#bulk-actions').fadeIn();
        } else {
            $('#bulk-actions').fadeOut();
        }
    }

    // Bulk Delete
    $(document).on('click', '#bulk-delete-btn', function() {
        if (selectedIds.length === 0) return;

        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: `سيتم حذف ${selectedIds.length} مكون`,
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
                    url: "{{ route('admin.spin_entries.bulk-destroy') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: { ids: selectedIds },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'تم الحذف!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'حسناً',
                                timer: 3000
                            });
                            selectedIds = [];
                            updateBulkActions();
                            table.ajax.reload();
                            loadStats();
                        } else {
                            Swal.fire({
                                title: 'خطأ!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'حدث خطأ أثناء الحذف';
                        Swal.fire({
                            title: 'خطأ!',
                            text: message,
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            }
        });
    });

    // Single Delete
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const deleteUrl = "{{ route('admin.spin_entries.destroy', ':id') }}".replace(':id', id);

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
                        if (response.success) {
                            Swal.fire({
                                title: 'تم الحذف!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'حسناً',
                                timer: 3000
                            });
                            table.ajax.reload();
                            loadStats();
                        } else {
                            Swal.fire({
                                title: 'خطأ!',
                                text: response.message || 'حدث خطأ أثناء الحذف',
                                icon: 'error',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'حدث خطأ أثناء الحذف';
                        Swal.fire({
                            title: 'خطأ!',
                            text: message,
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            }
        });
    });

    // Toggle Status
    $(document).on('click', '.toggle-status-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const toggleUrl = "{{ route('admin.spin_entries.toggle-status', ':id') }}".replace(':id', id);

        $.ajax({
            url: toggleUrl,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: response.message,
                        icon: 'success',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    table.ajax.reload(null, false);
                    loadStats();
                }
            },
            error: function() {
                Swal.fire({
                    title: 'خطأ!',
                    text: 'حدث خطأ أثناء تغيير الحالة',
                    icon: 'error',
                    confirmButtonText: 'حسناً'
                });
            }
        });
    });

    // Duplicate Entry
    $(document).on('click', '.duplicate-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const duplicateUrl = "{{ route('admin.spin_entries.duplicate', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'نسخ المكون',
            text: "هل تريد إنشاء نسخة من هذا المكون؟",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، انسخ!',
            cancelButtonText: 'إلغاء',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: duplicateUrl,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'تم النسخ!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'حسناً',
                                timer: 3000
                            });
                            table.ajax.reload();
                            loadStats();
                        } else {
                            Swal.fire({
                                title: 'خطأ!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'حدث خطأ أثناء النسخ';
                        Swal.fire({
                            title: 'خطأ!',
                            text: message,
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            }
        });
    });

    // Reload stats after table reload
    table.on('draw', function() {
        loadStats();
    });
});
</script>

<style>
.icon-shape {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#bulk-actions {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}
</style>
@endsection
