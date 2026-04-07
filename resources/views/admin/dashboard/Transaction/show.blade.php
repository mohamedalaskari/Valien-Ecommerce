@extends('admin.layouts.app')

@section('title', 'تفاصيل المعاملة')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">

        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="header-wrapper">
                <div class="header-content">
                    <h4 class="page-title mb-2">
                        <i class="fas fa-receipt me-2"></i>
                        <span>تفاصيل المعاملة #{{ $transaction->transaction_id }}</span>
                    </h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.index') }}">الرئيسية</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.transactions.index') }}">المعاملات</a>
                            </li>
                            <li class="breadcrumb-item active">تفاصيل المعاملة</li>
                        </ol>
                    </nav>
                </div>

                <div class="header-actions">
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-right me-2"></i>
                        رجوع
                    </a>
                </div>
            </div>
        </div>

        @php
            $providers = [
                'paymob' => 'Paymob',
                'fawry' => 'Fawry',
                'vodafone_cash' => 'Vodafone Cash',
                'paypal' => 'PayPal',
                'stripe' => 'Stripe',
            ];

            $statusLabels = [
                'success' => 'ناجح',
                'pending' => 'قيد الانتظار',
                'failed' => 'فشل',
            ];

            $statusClass = $transaction->status === 'success' ? 'success' :
                          ($transaction->status === 'pending' ? 'pending' : 'failed');
        @endphp

        <div class="row g-3 g-lg-4">

            <!-- Summary -->
            <div class="col-12 col-lg-4">
                <div class="profile-card animate-element">
                    <div class="profile-header transaction-header">
                        <div class="transaction-icon {{ $statusClass }}">
                            <i class="fas
                                @if($transaction->status === 'success') fa-check-circle
                                @elseif($transaction->status === 'pending') fa-clock
                                @elseif($transaction->status === 'failed') fa-times-circle
                                @else fa-question-circle
                                @endif"></i>
                        </div>

                        <h5 class="profile-name">
                            {{ number_format($transaction->amount, 2) }} ج.م
                        </h5>

                        <p class="profile-email">#{{ $transaction->transaction_id }}</p>

                        <span class="badge
                            @if($transaction->status === 'success') badge-success
                            @elseif($transaction->status === 'pending') badge-warning
                            @elseif($transaction->status === 'failed') badge-danger
                            @else badge-secondary
                            @endif">
                            {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                        </span>
                    </div>

                    <!-- Quick Stats -->
                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="stat-details">
                                <div class="stat-value">{{ $providers[$transaction->provider] ?? $transaction->provider }}</div>
                                <div class="stat-label">مزود الدفع</div>
                            </div>
                        </div>

                        @if($transaction->order)
                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="stat-details">
                                <div class="stat-value">#{{ $transaction->order->id }}</div>
                                <div class="stat-label">رقم الطلب</div>
                            </div>
                        </div>
                        @endif

                        <div class="stat-item">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="stat-details">
                                <div class="stat-value" style="font-size: 1rem;">
                                    {{ optional($transaction->created_at)->format('Y-m-d') ?? '-' }}
                                </div>
                                <div class="stat-label">تاريخ المعاملة</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="col-12 col-lg-8">

                <!-- Payment Info -->
                <div class="info-card animate-element mb-4">
                    <div class="card-header">
                        <h6 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>
                            معلومات الدفع
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-hashtag"></i>
                                        رقم المعاملة
                                    </div>
                                    <div class="info-value">{{ $transaction->transaction_id }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-money-bill-wave"></i>
                                        المبلغ
                                    </div>
                                    <div class="info-value text-primary">{{ number_format($transaction->amount, 2) }} ج.م</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-building"></i>
                                        مزود الدفع
                                    </div>
                                    <div class="info-value">{{ $providers[$transaction->provider] ?? $transaction->provider }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-receipt"></i>
                                        رقم الدفع
                                    </div>
                                    <div class="info-value">{{ $transaction->order_payment_id ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-info-circle"></i>
                                        الحالة
                                    </div>
                                    <div class="info-value">
                                        <span class="badge
                                            @if($transaction->status === 'success') badge-success
                                            @elseif($transaction->status === 'pending') badge-warning
                                            @elseif($transaction->status === 'failed') badge-danger
                                            @else badge-secondary
                                            @endif">
                                            {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-clock"></i>
                                        تاريخ المعاملة
                                    </div>
                                    <div class="info-value">{{ optional($transaction->created_at)->format('Y-m-d H:i') ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                @if($transaction->user)
                <div class="info-card animate-element mb-4">
                    <div class="card-header">
                        <h6 class="card-title">
                            <i class="fas fa-user me-2"></i>
                            معلومات العميل
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user-circle"></i>
                                        الاسم
                                    </div>
                                    <div class="info-value">{{ $transaction->user->name }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-envelope"></i>
                                        البريد الإلكتروني
                                    </div>
                                    <div class="info-value">
                                        <a href="mailto:{{ $transaction->user->email }}" class="text-primary">
                                            {{ $transaction->user->email }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-phone"></i>
                                        الهاتف
                                    </div>
                                    <div class="info-value">{{ $transaction->user->phone ?? '-' }}</div>
                                </div>
                            </div>

                            @if($transaction->user->address)
                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        العنوان
                                    </div>
                                    <div class="info-value">{{ $transaction->user->address }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Order Details -->
                @if($transaction->order)
                <div class="info-card animate-element mb-4">
                    <div class="card-header">
                        <h6 class="card-title">
                            <i class="fas fa-shopping-cart me-2"></i>
                            تفاصيل الطلب
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-hashtag"></i>
                                        رقم الطلب
                                    </div>
                                    <div class="info-value">#{{ $transaction->order->id }}</div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-info-circle"></i>
                                        حالة الطلب
                                    </div>
                                    <div class="info-value">
                                        <span class="badge badge-info">{{ $transaction->order->status }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-money-bill"></i>
                                        المبلغ الإجمالي
                                    </div>
                                    <div class="info-value text-success">
                                        {{ number_format($transaction->order->total ?? 0, 2) }} ج.م
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-calendar-check"></i>
                                        تاريخ الطلب
                                    </div>
                                    <div class="info-value">
                                        {{ optional($transaction->order->created_at)->format('Y-m-d H:i') ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            @if($transaction->order->shipping_address)
                            <div class="col-12">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-shipping-fast"></i>
                                        عنوان الشحن
                                    </div>
                                    <div class="info-value">{{ $transaction->order->shipping_address }}</div>
                                </div>
                            </div>
                            @endif

                            @if($transaction->order->notes)
                            <div class="col-12">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-sticky-note"></i>
                                        ملاحظات
                                    </div>
                                    <div class="info-value">{{ $transaction->order->notes }}</div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Order Items -->
                        @if($transaction->order->items && $transaction->order->items->count() > 0)
                        <div class="mt-4">
                            <h6 class="mb-3" style="color: var(--text-primary); font-weight: 700; padding-right: 16px;">
                                <i class="fas fa-box me-2"></i>
                                منتجات الطلب
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>المنتج</th>
                                            <th>الكمية</th>
                                            <th>السعر</th>
                                            <th>الإجمالي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transaction->order->items as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $item->product_name ?? $item->product->name ?? '-' }}</strong>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price, 2) }} ج.م</td>
                                            <td class="text-primary fw-bold">
                                                {{ number_format($item->price * $item->quantity, 2) }} ج.م
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-active">
                                            <td colspan="4" class="text-end"><strong>الإجمالي:</strong></td>
                                            <td class="text-success fw-bold">
                                                {{ number_format($transaction->order->total ?? 0, 2) }} ج.م
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

            </div>
        </div>

        <!-- Timeline -->
        <div class="info-card animate-element mt-4">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fas fa-history me-2"></i>
                    سجل المعاملة
                </h6>
            </div>

            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">تم إنشاء المعاملة</div>
                            <div class="timeline-description">
                                تم إنشاء المعاملة بنجاح وجاري معالجة الدفع
                            </div>
                            <div class="timeline-date">
                                <i class="fas fa-calendar-alt"></i>
                                {{ optional($transaction->created_at)->format('Y-m-d H:i A') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    @if($transaction->updated_at && $transaction->updated_at != $transaction->created_at)
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">آخر تحديث</div>
                            <div class="timeline-description">
                                تم تحديث حالة المعاملة إلى:
                                <strong>{{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}</strong>
                            </div>
                            <div class="timeline-date">
                                <i class="fas fa-clock"></i>
                                {{ optional($transaction->updated_at)->format('Y-m-d H:i A') }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($transaction->status === 'success')
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">تمت العملية بنجاح</div>
                            <div class="timeline-description">
                                تمت عملية الدفع بنجاح بمبلغ {{ number_format($transaction->amount, 2) }} ج.م
                            </div>
                        </div>
                    </div>
                    @elseif($transaction->status === 'failed')
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">فشلت العملية</div>
                            <div class="timeline-description">
                                فشلت عملية الدفع، يرجى المحاولة مرة أخرى
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all animated elements
    document.querySelectorAll('.animate-element').forEach(el => {
        observer.observe(el);
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.5);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
            `;

            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });

    // Smooth scroll for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add copy to clipboard functionality for transaction ID
    const transactionId = document.querySelector('.profile-email');
    if (transactionId) {
        transactionId.style.cursor = 'pointer';
        transactionId.title = 'انقر للنسخ';

        transactionId.addEventListener('click', function() {
            const text = this.textContent.replace('#', '');
            navigator.clipboard.writeText(text).then(() => {
                const originalText = this.textContent;
                const originalColor = this.style.color;

                this.innerHTML = '<i class="fas fa-check me-1"></i>تم النسخ!';
                this.style.color = '#48bb78';

                setTimeout(() => {
                    this.textContent = originalText;
                    this.style.color = originalColor;
                }, 2000);
            }).catch(err => {
                console.error('فشل النسخ:', err);
            });
        });
    }

    // Table row hover effect
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.transition = 'all 0.3s ease';
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = 'none';
        });
    });
});

// Add CSS animation for ripple
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-color: #48bb78;
        --danger-color: #e53e3e;
        --warning-color: #ed8936;
        --info-color: #4299e1;
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --border-color: #e2e8f0;
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.12);
        --radius-sm: 10px;
        --radius-md: 15px;
        --radius-lg: 20px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-content {
        min-height: 100vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        padding: 0;
    }

    .container-fluid {
        max-width: 1400px;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .transaction-icon {
        width: clamp(100px, 20vw, 130px);
        height: clamp(100px, 20vw, 130px);
        margin: 0 auto 1rem;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .transaction-icon.success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .transaction-icon.pending {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .transaction-icon.failed {
        background: linear-gradient(135deg, #d31027 0%, #ea384d 100%);
    }

    .transaction-icon:hover {
        transform: scale(1.05) rotate(5deg);
    }

    .transaction-icon i {
        font-size: clamp(2.5rem, 8vw, 3.5rem);
        color: white;
    }

    .timeline {
        position: relative;
        padding: 2rem 0;
        padding-left: 16px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        right: 24px;
        width: 3px;
        height: 100%;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        border-radius: 10px;
    }

    .timeline-item {
        position: relative;
        padding-right: 80px;
        margin-bottom: 2rem;
        opacity: 0;
        animation: fadeInRight 0.6s ease-out forwards;
    }

    .timeline-item:nth-child(1) { animation-delay: 0.1s; }
    .timeline-item:nth-child(2) { animation-delay: 0.2s; }
    .timeline-item:nth-child(3) { animation-delay: 0.3s; }
    .timeline-item:nth-child(4) { animation-delay: 0.4s; }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        right: 0;
        top: 0;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        z-index: 1;
        transition: transform 0.3s ease;
    }

    .timeline-item:hover .timeline-marker {
        transform: scale(1.15) rotate(10deg);
    }

    .timeline-content {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        padding: 1.5rem;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        border: 2px solid transparent;
        transition: var(--transition);
    }

    .timeline-item:hover .timeline-content {
        border-color: var(--border-color);
        box-shadow: var(--shadow-md);
        transform: translateX(-5px);
    }

    .timeline-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .timeline-description {
        color: var(--text-secondary);
        margin-bottom: 0.75rem;
        line-height: 1.6;
    }

    .timeline-date {
        font-size: 0.875rem;
        color: var(--text-secondary);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .page-header {
        margin-bottom: 1.5rem;
    }

    .header-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .header-content {
        flex: 1;
        min-width: 0;
    }

    .page-title {
        font-size: clamp(1.25rem, 4vw, 2rem);
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        flex-wrap: wrap;
    }

    .page-title i {
        color: #667eea;
        flex-shrink: 0;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: clamp(0.75rem, 2vw, 0.875rem);
        flex-wrap: wrap;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        content: "←";
        padding: 0 0.5rem;
    }

    .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #764ba2;
    }

    .breadcrumb-item.active {
        color: var(--text-secondary);
    }

    .header-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .profile-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        transition: var(--transition);
        height: 100%;
        opacity: 0;
        transform: scale(0.95);
    }

    .profile-card.visible {
        opacity: 1;
        transform: scale(1);
        animation: scaleIn 0.6s ease-out;
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .profile-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .profile-header {
        background: var(--primary-gradient);
        padding: clamp(1.5rem, 4vw, 2.5rem) clamp(1rem, 3vw, 2rem);
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 0.5;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .profile-name {
        font-size: clamp(1.25rem, 4vw, 1.75rem);
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
        word-break: break-word;
        padding: 0 1rem;
    }

    .profile-email {
        font-size: clamp(0.875rem, 2.5vw, 1rem);
        opacity: 0.95;
        margin-bottom: 1rem;
        position: relative;
        z-index: 1;
        word-break: break-all;
        padding: 0 1rem;
        transition: all 0.3s ease;
    }

    .profile-email:hover {
        transform: scale(1.05);
    }

    .badge-success, .badge-danger, .badge-warning, .badge-secondary {
        padding: 0.5rem 1rem;
        border-radius: 30px;
        font-weight: 600;
        font-size: clamp(0.75rem, 2vw, 0.875rem);
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        white-space: nowrap;
        color: white;
    }

    .badge-success {
        background: var(--success-color);
        box-shadow: 0 4px 12px rgba(72, 187, 120, 0.4);
    }

    .badge-danger {
        background: var(--danger-color);
        box-shadow: 0 4px 12px rgba(229, 62, 62, 0.4);
    }

    .badge-warning {
        background: var(--warning-color);
        box-shadow: 0 4px 12px rgba(237, 137, 54, 0.4);
    }

    .badge-info {
        background: linear-gradient(135deg, var(--info-color) 0%, #3182ce 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: clamp(0.75rem, 2vw, 0.813rem);
        box-shadow: 0 3px 10px rgba(66, 153, 225, 0.3);
    }

    .profile-stats {
        padding: clamp(1rem, 3vw, 2rem) clamp(0.75rem, 2vw, 1.5rem);
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        background: linear-gradient(to bottom, var(--bg-light) 0%, var(--bg-white) 100%);
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-white);
        border-radius: var(--radius-md);
        transition: var(--transition);
        border: 2px solid transparent;
        box-shadow: var(--shadow-sm);
    }

    .stat-item:hover {
        background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
        transform: translateX(-5px);
        border-color: var(--border-color);
        box-shadow: var(--shadow-md);
    }

    .stat-icon {
        width: clamp(50px, 12vw, 60px);
        height: clamp(50px, 12vw, 60px);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.25rem, 4vw, 1.75rem);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }

    .stat-item:hover .stat-icon {
        transform: rotate(10deg) scale(1.1);
    }

    .stat-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        min-width: 0;
    }

    .stat-value {
        font-size: clamp(1.25rem, 4vw, 1.75rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
        word-break: break-word;
    }

    .stat-label {
        font-size: clamp(0.813rem, 2vw, 0.938rem);
        color: var(--text-secondary);
        font-weight: 500;
    }

    .info-card {
        background: var(--bg-white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        transition: var(--transition);
        opacity: 0;
        transform: translateY(30px);
    }

    .info-card.visible {
        opacity: 1;
        transform: translateY(0);
        animation: fadeInUp 0.7s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .card-header {
        background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
        padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 3vw, 2rem);
        border-bottom: 2px solid var(--border-color);
    }

    .card-title {
        font-size: clamp(1rem, 3vw, 1.25rem);
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .card-title i {
        color: #667eea;
        font-size: clamp(1.25rem, 3vw, 1.5rem);
        flex-shrink: 0;
    }

    .card-body {
        padding: clamp(1rem, 3vw, 2rem);
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: clamp(1rem, 2vw, 1.25rem);
        background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
        border-radius: var(--radius-sm);
        transition: var(--transition);
        border: 2px solid transparent;
    }

    .info-item:hover {
        background: var(--bg-white);
        border-color: var(--border-color);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .info-label {
        font-size: clamp(0.75rem, 2vw, 0.875rem);
        color: var(--text-secondary);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        flex-wrap: wrap;
    }

    .info-label i {
        color: #667eea;
        flex-shrink: 0;
    }

    .info-value {
        font-size: clamp(1rem, 2.5vw, 1.125rem);
        color: var(--text-primary);
        font-weight: 600;
        word-break: break-word;
    }

    .table-responsive {
        border-radius: var(--radius-sm);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table thead th {
        font-weight: 600;
        border: none;
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-color: var(--border-color);
    }

    .table-hover tbody tr {
        transition: all 0.3s ease;
    }

    .table-hover tbody tr:hover {
        background-color: var(--bg-light);
    }

    .table tfoot {
        background: var(--bg-light);
        font-weight: 700;
    }

    .btn {
        font-weight: 600;
        padding: clamp(0.625rem, 2vw, 0.75rem) clamp(1.25rem, 3vw, 2rem);
        border-radius: var(--radius-sm);
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
        font-size: clamp(0.875rem, 2vw, 0.938rem);
        text-decoration: none;
        white-space: nowrap;
        position: relative;
        overflow: hidden;
    }

    .btn i {
        flex-shrink: 0;
    }

    .btn-info {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(66, 153, 225, 0.4);
    }

    .btn-info:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(66, 153, 225, 0.5);
        color: white;
    }

    .btn-light {
        border: 2px solid var(--border-color);
        background: var(--bg-white);
        color: #4a5568;
    }

    .btn-light:hover {
        background: var(--bg-light);
        border-color: #cbd5e0;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .profile-card {
            margin-bottom: 1.5rem;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }
    }

    @media (max-width: 767px) {
        .header-wrapper {
            flex-direction: column;
            align-items: stretch;
        }

        .header-actions {
            flex-direction: column;
        }

        .header-actions .btn {
            width: 100%;
        }

        .timeline::before {
            right: 20px;
        }

        .timeline-item {
            padding-right: 60px;
        }

        .timeline-marker {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    @media (max-width: 575px) {
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .transaction-icon {
            width: 90px;
            height: 90px;
        }

        .transaction-icon i {
            font-size: 2rem;
        }

        .table-responsive {
            font-size: 0.875rem;
        }

        .table thead th,
        .table tbody td {
            padding: 0.75rem 0.5rem;
        }
    }
</style>

@endsection
