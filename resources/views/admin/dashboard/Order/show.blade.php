@extends('admin.layouts.app')

@section('title', 'تفاصيل الطلب #' . $order->id)

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1">
                        <i class="fas fa-shopping-cart me-2"></i>
                        تفاصيل الطلب #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                    </h3>
                    <p class="text-muted mb-0">
                        <i class="fas fa-calendar-alt me-1"></i>
                        @if ($order->created_at)
                            {{ $order->created_at->format('Y-m-d h:i A') }}
                            <span class="ms-2 text-secondary">{{ $order->created_at->diffForHumans() }}</span>
                        @else
                            <span class="text-danger">التاريخ غير متوفر</span>
                        @endif
                    </p>
                </div>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-2"></i>
                        العودة للقائمة
                    </a>
                    <button onclick="window.print()" class="btn btn-info">
                        <i class="fas fa-print me-2"></i>
                        طباعة
                    </button>
                </div>
            </div>

            <div class="row">

                {{-- معلومات الطلب --}}
                <div class="col-lg-8 mb-4">

                    {{-- قسم تعديل حالة الطلب --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-status text-white border-0">
                            <h5 class="mb-0">
                                <i class="fas fa-cog me-2"></i>
                                إدارة حالة الطلب
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            {{-- الحالة الحالية --}}
                            <div class="current-status-section mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    الحالة الحالية:
                                </label>
                                @php
                                    $orderStatuses = [
                                        'pending' => ['قيد الانتظار', 'warning'],
                                        'confirmed' => ['مؤكد', 'info'],
                                        'processing' => ['قيد التجهيز', 'primary'],
                                        'shipped' => ['قيد الشحن', 'primary'],
                                        'delivered' => ['تم التوصيل', 'success'],
                                        'completed' => ['مكتمل', 'success'],
                                        'cancelled' => ['ملغي', 'danger'],
                                        'returned' => ['مرتجع', 'secondary'],
                                    ];
                                    $status = $orderStatuses[$order->order_status] ?? ['غير محدد', 'secondary'];
                                @endphp
                                <div class="status-badge-wrapper">
                                    <span class="badge bg-{{ $status[1] }} fs-5 px-4 py-3 rounded-3">
                                        <i class="fas fa-circle me-2 pulse-animation"></i>
                                        {{ $status[0] }}
                                    </span>
                                </div>
                            </div>

                            {{-- زر تعديل الحالة --}}
                            <div class="text-center">
                                <button class="action-btn btn-status" type="button" title="تعديل حالة الطلب"
                                    data-bs-toggle="modal" data-bs-target="#statusModal{{ $order->id }}">
                                    <div class="btn-content">
                                        <div class="btn-icon">
                                            <i class="fas fa-edit"></i>
                                        </div>
                                        <div class="btn-text-wrapper">
                                            <span class="btn-main-text">تعديل الحالة</span>
                                            <span class="btn-sub-text">تحديث حالة الطلب</span>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Modal تعديل حالة الطلب --}}
                    <div class="modal fade" id="statusModal{{ $order->id }}" tabindex="-1"
                        aria-labelledby="statusModalLabel{{ $order->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-gradient-status border-0">
                                    <h5 class="modal-title text-white mb-0" id="statusModalLabel{{ $order->id }}">
                                        <i class="fas fa-sync-alt me-2"></i>
                                        تحديث حالة الطلب #{{ $order->id }}
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="status-icon mb-4">
                                        <i class="fas fa-exchange-alt fa-3x text-primary"></i>
                                    </div>
                                    <h6 class="text-center mb-4 text-muted">اختر الحالة الجديدة للطلب:</h6>

                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" name="order_id" value="{{ $order->id }}">

                                        <div class="d-grid gap-3">
                                            {{-- زر قيد التجهيز --}}
                                            <button type="submit" name="order_status" value="processing"
                                                class="btn btn-processing status-btn shadow-sm">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-cogs me-2 fa-lg"></i>
                                                    <span class="fw-bold">قيد التجهيز</span>
                                                </div>
                                            </button>

                                            {{-- زر الإلغاء --}}
                                            <button type="submit" name="order_status" value="cancelled"
                                                class="btn btn-cancelled status-btn shadow-sm"
                                                onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-times-circle me-2 fa-lg"></i>
                                                    <span class="fw-bold">إلغاء الطلب</span>
                                                </div>
                                            </button>

                                            {{-- زر الإرجاع --}}
                                            <button type="submit" name="order_status" value="returned"
                                                class="btn btn-returned status-btn shadow-sm"
                                                onclick="return confirm('هل أنت متأكد من إرجاع هذا الطلب؟')">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-undo-alt me-2 fa-lg"></i>
                                                    <span class="fw-bold">إرجاع الطلب</span>
                                                </div>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- حالة الطلب --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                معلومات الطلب
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <label class="form-label fw-bold text-muted mb-2">
                                            <i class="fas fa-tasks me-1"></i>
                                            حالة الطلب
                                        </label>
                                        <div>
                                            <span class="badge bg-{{ $status[1] }} fs-6 px-3 py-2">
                                                {{ $status[0] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="info-box">
                                        <label class="form-label fw-bold text-muted mb-2">
                                            <i class="fas fa-credit-card me-1"></i>
                                            طريقة الدفع
                                        </label>
                                        <div>
                                            @php
                                                $paymentMethods = [
                                                    'cash' => ['نقدي عند الاستلام', 'success', 'fa-money-bill-wave'],
                                                    'card' => ['بطاقة ائتمان', 'info', 'fa-credit-card'],
                                                    'wallet' => ['محفظة إلكترونية', 'warning', 'fa-wallet'],
                                                ];
                                                $method = $paymentMethods[$order->payment_method] ?? [
                                                    'غير محدد',
                                                    'secondary',
                                                    'fa-question',
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $method[1] }} fs-6 px-3 py-2">
                                                <i class="fas {{ $method[2] }} me-1"></i>
                                                {{ $method[0] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="info-box">
                                        <label class="form-label fw-bold text-muted mb-2">
                                            <i class="fas fa-money-check-alt me-1"></i>
                                            حالة الدفع
                                        </label>
                                        <div>
                                            @php
                                                $paymentStatuses = [
                                                    'pending' => ['قيد الانتظار', 'warning'],
                                                    'paid' => ['مدفوع', 'success'],
                                                    'failed' => ['فشل', 'danger'],
                                                    'refunded' => ['تم الاسترجاع', 'info'],
                                                ];
                                                $pStatus = $paymentStatuses[$order->payment_status] ?? [
                                                    'غير محدد',
                                                    'secondary',
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $pStatus[1] }} fs-6 px-3 py-2">
                                                {{ $pStatus[0] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- منتجات الطلب --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-box-open me-2"></i>
                                منتجات الطلب ({{ $order->items->count() }})
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" width="80">الصورة</th>
                                            <th>المنتج</th>
                                            <th class="text-center">السعر</th>
                                            <th class="text-center">الكمية</th>
                                            <th class="text-center">الإجمالي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td class="text-center">
                                                    <div class="product-img-wrapper">
                                                        <img src="{{ $item->product->image }}"
                                                            alt="{{ $item->product->name }}" class="rounded shadow-sm"
                                                            style="width: 60px; height: 60px; object-fit: cover;">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark">{{ $item->product->name }}</div>
                                                    @if ($item->product)
                                                        <small class="text-muted">
                                                            <i class="fas fa-barcode me-1"></i>
                                                            {{ $item->product->sku ?? 'N/A' }}
                                                        </small>
                                                    @else
                                                        <small class="text-danger">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            المنتج محذوف
                                                        </small>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="fw-bold text-primary">
                                                        {{ number_format($item->price, 2) }} ج.م
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary fs-6">
                                                        {{ $item->quantity }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="fw-bold text-success fs-6">
                                                        {{ number_format($item->price * $item->quantity, 2) }} ج.م
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- معاملات الدفع --}}
                    @if ($order->transactions && $order->transactions->count() > 0)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-gradient-warning text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-exchange-alt me-2"></i>
                                    سجل المعاملات
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>رقم المعاملة</th>
                                                <th>المبلغ</th>
                                                <th>الحالة</th>
                                                <th>التاريخ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->transactions as $transaction)
                                                <tr>
                                                    <td class="fw-bold">{{ $transaction->transaction_id ?? 'N/A' }}</td>
                                                    <td class="text-success fw-bold">
                                                        {{ number_format($transaction->amount, 2) }} ج.م
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $transaction->status === 'success' ? 'success' : 'danger' }}">
                                                            {{ $transaction->status }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $transaction->created_at->format('Y-m-d h:i A') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- الشريط الجانبي --}}
                <div class="col-lg-4">

                    {{-- ملخص الطلب --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>
                                ملخص الطلب
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="summary-item d-flex justify-content-between mb-3">
                                <span class="text-muted">المجموع الفرعي:</span>
                                <span class="fw-bold">{{ number_format($order->subtotal, 2) }} ج.م</span>
                            </div>

                            @if ($order->discount > 0)
                                <div class="summary-item d-flex justify-content-between mb-3 text-success">
                                    <span>
                                        <i class="fas fa-tag me-1"></i>
                                        الخصم:
                                    </span>
                                    <span class="fw-bold">- {{ number_format($order->discount, 2) }} ج.م</span>
                                </div>
                            @endif

                            @if ($order->tax > 0)
                                <div class="summary-item d-flex justify-content-between mb-3">
                                    <span class="text-muted">الضريبة:</span>
                                    <span class="fw-bold">{{ number_format($order->tax, 2) }} ج.م</span>
                                </div>
                            @endif

                            @if ($order->shipping_cost > 0)
                                <div class="summary-item d-flex justify-content-between mb-3">
                                    <span class="text-muted">تكلفة الشحن:</span>
                                    <span class="fw-bold">{{ number_format($order->shipping_cost, 2) }} ج.م</span>
                                </div>
                            @endif

                            <hr class="my-3">

                            <div class="summary-total d-flex justify-content-between p-3 bg-light rounded">
                                <span class="h5 mb-0 fw-bold">الإجمالي النهائي:</span>
                                <span class="h5 mb-0 text-success fw-bold">
                                    {{ number_format($order->total, 2) }} ج.م
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- معلومات العميل --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-dark text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-user me-2"></i>
                                معلومات العميل
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($order->user)
                                <div class="customer-info mb-3">
                                    <label class="text-muted small mb-1">
                                        <i class="fas fa-user-circle me-1"></i>
                                        الاسم
                                    </label>
                                    <div class="fw-bold">{{ $order->user->name }}</div>
                                </div>
                                <div class="customer-info mb-3">
                                    <label class="text-muted small mb-1">
                                        <i class="fas fa-envelope me-1"></i>
                                        البريد الإلكتروني
                                    </label>
                                    <div class="fw-bold">{{ $order->user->email }}</div>
                                </div>
                                <div class="customer-info mb-0">
                                    <label class="text-muted small mb-1">
                                        <i class="fas fa-phone me-1"></i>
                                        رقم الهاتف
                                    </label>
                                    <div class="fw-bold">{{ $order->user->phone ?? 'غير متوفر' }}</div>
                                </div>
                            @else
                                <div class="alert alert-danger mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    العميل محذوف
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- عنوان التوصيل --}}
                    @if ($order->address)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-gradient-secondary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    عنوان التوصيل
                                </h5>
                            </div>
                            <div class="card-body">
                                @if ($order->address->country)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-flag text-primary me-2"></i>
                                        <strong>الدولة:</strong> {{ $order->address->country }}
                                    </div>
                                @endif

                                @if ($order->address->city)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-city text-primary me-2"></i>
                                        <strong>المدينة:</strong> {{ $order->address->city }}
                                    </div>
                                @endif

                                @if ($order->address->region)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-map text-primary me-2"></i>
                                        <strong>المنطقة:</strong> {{ $order->address->region }}
                                    </div>
                                @endif

                                @if ($order->address->street)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-road text-primary me-2"></i>
                                        <strong>الشارع:</strong> {{ $order->address->street }}
                                    </div>
                                @endif

                                @if ($order->address->building)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-building text-primary me-2"></i>
                                        <strong>رقم المبنى:</strong> {{ $order->address->building }}
                                    </div>
                                @endif

                                @if ($order->address->floor)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-layer-group text-primary me-2"></i>
                                        <strong>الطابق:</strong> {{ $order->address->floor }}
                                    </div>
                                @endif

                                @if ($order->address->apartment)
                                    <div class="address-item mb-2">
                                        <i class="fas fa-door-closed text-primary me-2"></i>
                                        <strong>الشقة:</strong> {{ $order->address->apartment }}
                                    </div>
                                @endif

                                @if ($order->address->lat && $order->address->lng)
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-map-pin me-1"></i>
                                            الموقع الجغرافي:
                                        </small>
                                        <a href="https://www.google.com/maps?q={{ $order->address->lat }},{{ $order->address->lng }}"
                                            target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                            <i class="fas fa-external-link-alt me-2"></i>
                                            عرض الموقع على الخريطة
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- الكوبون --}}
                    @if ($order->coupon)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-gradient-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-ticket-alt me-2"></i>
                                    كوبون الخصم
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="coupon-item mb-2">
                                    <strong>
                                        <i class="fas fa-tag me-1"></i>
                                        الكود:
                                    </strong>
                                    <span class="badge bg-success fs-6 ms-2">{{ $order->coupon->code }}</span>
                                </div>

                                <div class="coupon-item mb-2">
                                    <strong>
                                        <i class="fas fa-percentage me-1"></i>
                                        نوع الخصم:
                                    </strong>
                                    <span class="badge bg-info fs-6 ms-2">
                                        {{ $order->coupon->type === 'percent' ? 'نسبة مئوية' : 'قيمة ثابتة' }}
                                    </span>
                                </div>

                                <div class="coupon-item mb-2">
                                    <strong>
                                        <i class="fas fa-coins me-1"></i>
                                        قيمة الخصم:
                                    </strong>
                                    @if ($order->coupon->type === 'percent')
                                        <span class="text-success fw-bold fs-5">{{ $order->coupon->value }}%</span>
                                    @else
                                        <span
                                            class="text-success fw-bold fs-5">{{ number_format($order->coupon->value, 2) }}
                                            ج.م</span>
                                    @endif
                                </div>

                                <div class="coupon-item mb-2">
                                    <strong>
                                        <i class="fas fa-calendar-times me-1"></i>
                                        انتهاء الصلاحية:
                                    </strong>
                                    <span class="text-muted">
                                        {{ $order->coupon->expire_at ? $order->coupon->expire_at->format('Y-m-d') : 'غير محدد' }}
                                    </span>
                                </div>


                            </div>
                        </div>
                    @endif


                </div>

            </div>

        </div>
    </div>

    <style>
        /* General Styles - ألوان هادئة */
        :root {
            --primary-color: #2563eb;
            --primary-light: #60a5fa;
            --primary-lighter: #93c5fd;
            --primary-lightest: #dbeafe;
            --secondary-color: #64748b;
            --secondary-light: #94a3b8;
            --success-color: #10b981;
            --success-light: #6ee7b7;
            --danger-color: #ef4444;
            --danger-light: #fca5a5;
            --warning-color: #f59e0b;
            --warning-light: #fcd34d;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
        }

        body {
            background-color: var(--gray-50);
            color: var(--gray-900);
        }

        /* Card Improvements */
        .card {
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            overflow: hidden;
            background: var(--white);
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
            transform: translateY(-2px);
        }

        .card-header {
            border: none;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }

        /* Gradient Backgrounds - ألوان هادئة */
        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, var(--success-color) 0%, var(--success-light) 100%);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-light) 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, var(--warning-light) 100%);
        }

        .bg-gradient-status {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-lighter) 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-lighter) 100%);
        }

        .bg-gradient-dark {
            background: linear-gradient(135deg, var(--gray-700) 0%, var(--gray-900) 100%);
        }

        .bg-gradient-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-light) 100%);
        }

        /* Current Status Section */
        .current-status-section {
            background: linear-gradient(135deg, var(--white) 0%, var(--primary-lightest) 100%);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid var(--gray-200);
        }

        .status-badge-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }

        /* Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.6;
            }
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Action Button - تصميم محسّن */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 237px !important;
            height: 62px !important;
            padding: 0;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--white);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.25);
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 32px rgba(37, 99, 235, 0.35);
        }

        .action-btn:active {
            transform: translateY(-1px) scale(0.98);
        }

        .btn-content {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 32px;
            position: relative;
            z-index: 1;
        }

        .btn-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .btn-icon i {
            font-size: 1.3rem;
            color: var(--white);
        }

        .btn-text-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .btn-main-text {
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--white);
        }

        .btn-sub-text {
            font-size: 0.85rem;
            font-weight: 400;
            opacity: 0.9;
            color: var(--white);
        }

        /* Status Buttons in Modal */
        .status-btn {
            border: none;
            border-radius: 10px;
            padding: 16px 24px;
            font-weight: 600;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-height: 60px;
            color: var(--white);
        }

        .status-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.5s;
        }

        .status-btn:hover::before {
            left: 100%;
        }

        .status-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
            filter: brightness(1.05);
        }

        /* Button Colors */
        .btn-processing {
            background: linear-gradient(135deg, var(--success-color) 0%, var(--success-light) 100%);
        }

        .btn-cancelled {
            background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-light) 100%);
        }

        .btn-returned {
            background: linear-gradient(135deg, var(--warning-color) 0%, var(--warning-light) 100%);
        }

        /* Modal Improvements */
        .modal-content {
            border-radius: 16px;
            border: 1px solid var(--gray-200);
        }

        .status-icon {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        /* Info Box */
        .info-box {
            padding: 1rem;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .info-box:hover {
            background: var(--primary-lightest);
            border-color: var(--primary-lighter);
        }

        /* Summary Items */
        .summary-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-total {
            background: linear-gradient(135deg, var(--white) 0%, var(--primary-lightest) 100%);
            border: 1px solid var(--primary-lighter);
        }

        /* Customer & Address Info */
        .customer-info,
        .address-item,
        .coupon-item {
            padding: 0.75rem;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .customer-info:hover,
        .address-item:hover,
        .coupon-item:hover {
            background: var(--primary-lightest);
            border-color: var(--primary-lighter);
        }

        /* Product Image */
        .product-img-wrapper img {
            transition: transform 0.3s ease;
            border: 2px solid var(--gray-200);
        }

        .product-img-wrapper:hover img {
            transform: scale(1.08);
            border-color: var(--primary-color);
        }

        /* Table Improvements */
        .table {
            color: var(--gray-900);
        }

        .table thead th {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--gray-300);
            background: var(--gray-50);
            color: var(--gray-700);
        }

        .table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid var(--gray-200);
        }

        .table tbody tr:hover {
            background: var(--primary-lightest);
        }

        /* Badge Improvements */
        .badge {
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Primary Button */
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: var(--primary-light);
            border-color: var(--primary-light);
        }

        /* Secondary Button */
        .btn-secondary {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-info {
            background: var(--primary-light);
            border-color: var(--primary-light);
        }

        /* Alert Auto-dismiss - إزالة الستايلات غير المستخدمة */
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Text Colors */
        .text-primary {
            color: var(--primary-color) !important;
        }

        .text-success {
            color: var(--success-color) !important;
        }

        .text-danger {
            color: var(--danger-color) !important;
        }

        .text-warning {
            color: var(--warning-color) !important;
        }

        .text-muted {
            color: var(--gray-600) !important;
        }

        .text-secondary {
            color: var(--secondary-color) !important;
        }

        /* Print Styles */
        @media print {

            .btn,
            .card-header,
            .main-sidebar,
            .navbar,
            form,
            .action-btn,
            .modal {
                display: none !important;
            }

            .card {
                border: 1px solid var(--gray-300) !important;
                box-shadow: none !important;
                page-break-inside: avoid;
            }

            body {
                font-size: 12pt;
                background: var(--white);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .action-btn .btn-content {
                padding: 14px 24px;
                gap: 12px;
            }

            .btn-icon {
                width: 40px;
                height: 40px;
            }

            .btn-icon i {
                font-size: 1.1rem;
            }

            .btn-main-text {
                font-size: 1rem;
            }

            .btn-sub-text {
                font-size: 0.75rem;
            }

            .card {
                margin-bottom: 1rem;
            }

            .table {
                font-size: 0.85rem;
            }

            .status-btn {
                padding: 14px 20px;
                font-size: 0.95rem;
            }
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Focus States */
        .action-btn:focus,
        .status-btn:focus {
            outline: 3px solid var(--primary-lighter);
            outline-offset: 2px;
        }
    </style>

@endsection
