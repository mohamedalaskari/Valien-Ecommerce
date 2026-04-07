@extends('admin.layouts.app')

@include('admin.datatable.link')

@section('title', 'إدارة الطلبات')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">

        {{-- إحصائيات --}}
        <div class="row mb-4">

            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card border-start border-primary border-4 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي الطلبات
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                {{ $stats['total'] ?? 0 }}
                            </div>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card border-start border-warning border-4 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                قيد الانتظار
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                {{ $stats['pending'] ?? 0 }}
                            </div>
                        </div>
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card border-start border-info border-4 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                قيد التجهيز
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                {{ $stats['processing'] ?? 0 }}
                            </div>
                        </div>
                        <i class="fas fa-spinner fa-2x text-info"></i>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card border-start border-success border-4 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                تم التوصيل
                            </div>
                            <div class="h5 mb-0 font-weight-bold">
                                {{ $stats['delivered'] ?? 0 }}
                            </div>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- جدول الطلبات --}}
        <div class="card shadow">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    قائمة الطلبات
                </h5>
            </div>

            <div class="card-body">
                {!! $dataTable->table([
                    'class' => 'table table-hover table-bordered align-middle',
                    'id' => 'orders-table'
                ], true) !!}
            </div>
        </div>

    </div>
</div>

{!! $dataTable->scripts() !!}
@include('admin.datatable.script')

{{-- ================= JS ================= --}}
<script>
$(document).ready(function () {

    // ============================================
    // تغيير حالة الطلب
    // ============================================
    $(document).on('click', '.order-status-btn', function () {
        let orderId = $(this).data('id');
        let currentStatus = $(this).data('current-status');

        // الحالات المتاحة حسب الحالة الحالية
        let nextStatuses = {
            'pending': [
                { value: 'confirmed', text: 'تأكيد الطلب', icon: 'fa-check', color: 'info' },
                { value: 'cancelled', text: 'إلغاء الطلب', icon: 'fa-times', color: 'danger' }
            ],
            'confirmed': [
                { value: 'processing', text: 'بدء التجهيز', icon: 'fa-cog', color: 'primary' },
                { value: 'cancelled', text: 'إلغاء الطلب', icon: 'fa-times', color: 'danger' }
            ],
            'processing': [
                { value: 'shipped', text: 'تم الشحن', icon: 'fa-truck', color: 'primary' }
            ],
            'shipped': [
                { value: 'delivered', text: 'تم التوصيل', icon: 'fa-check-circle', color: 'success' }
            ]
        };

        let options = nextStatuses[currentStatus] || [];

        if (options.length === 0) {
            Swal.fire('تنبيه', 'لا يمكن تغيير حالة هذا الطلب', 'info');
            return;
        }

        // بناء الخيارات
        let optionsHtml = options.map(opt => `
            <button class="btn btn-${opt.color} btn-lg w-100 mb-2 status-option" data-status="${opt.value}">
                <i class="fas ${opt.icon} me-2"></i>${opt.text}
            </button>
        `).join('');

        Swal.fire({
            title: 'اختر الحالة الجديدة',
            html: `<div class="d-grid gap-2">${optionsHtml}</div>`,
            showConfirmButton: false,
            showCancelButton: true,
            cancelButtonText: 'إلغاء',
            width: '400px'
        });

        // عند الضغط على أي خيار
        $(document).on('click', '.status-option', function () {
            let newStatus = $(this).data('status');
            updateOrderStatus(orderId, newStatus);
            Swal.close();
        });
    });


});
</script>

{{-- ================= CSS ================= --}}
<style>
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.card {
    transition: transform .3s ease;
}
.card:hover {
    transform: translateY(-5px);
}

.badge {
    font-size: .85rem;
    padding: .5rem .75rem;
}
</style>

@endsection
