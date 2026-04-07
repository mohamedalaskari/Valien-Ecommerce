@extends('admin.layouts.app')

@section('title', 'تفاصيل المستخدم')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="header-wrapper">
                    <div class="header-content">
                        <h4 class="page-title mb-2">
                            <i class="fas fa-user-circle me-2"></i>
                            <span>تفاصيل المستخدم</span>
                        </h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.users.index') }}">المستخدمون</a>
                                </li>
                                <li class="breadcrumb-item active">تفاصيل المستخدم</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="header-actions">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>
                            <span>تعديل</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-right me-2"></i>
                            <span>رجوع</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                <!-- User Profile Card -->
                <div class="col-12 col-lg-4">
                    <div class="profile-card">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                @if ($user->avatar)
                                    <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
                                @else
                                    <div class="avatar-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </div>
                            <h5 class="profile-name">{{ $user->name }}</h5>
                            <p class="profile-email">{{ $user->email }}</p>
                            <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                <i class="fas {{ $user->is_active ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                {{ $user->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </div>

                        <div class="profile-stats">
                            <div class="stat-item">
                                <div class="stat-icon orders">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="stat-details">
                                    <span class="stat-value">{{ $user->orders()->count() }}</span>
                                    <span class="stat-label">الطلبات</span>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon reviews">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="stat-details">
                                    <span class="stat-value">{{ $user->reviews()->count() }}</span>
                                    <span class="stat-label">التقييمات</span>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon wishlist">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="stat-details">
                                    <span class="stat-value">{{ $user->wishlists()->count() }}</span>
                                    <span class="stat-label">المفضلة</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Details -->
                <div class="col-12 col-lg-8">
                    <!-- Personal Information -->
                    <div class="info-card mb-3 mb-lg-4" style="padding-right: 16px ; padding-left: 16px;">
                        <div class="card-header">
                            <h6 class="card-title">
                                <i class="fas fa-id-card me-2"></i>
                                <span>المعلومات الشخصية</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-user me-2"></i>
                                            <span>الاسم الكامل</span>
                                        </span>
                                        <span class="info-value">{{ $user->name ?? 'غير محدد' }}</span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-envelope me-2"></i>
                                            <span>البريد الإلكتروني</span>
                                        </span>
                                        <span class="info-value">{{ $user->email }}</span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-phone me-2"></i>
                                            <span>رقم الهاتف</span>
                                        </span>
                                        <span class="info-value">{{ $user->phone ?? 'غير محدد' }}</span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-venus-mars me-2"></i>
                                            <span>النوع</span>
                                        </span>
                                        <span class="info-value">
                                            @if ($user->gender == 'male')
                                                ذكر
                                            @elseif($user->gender == 'female')
                                                أنثى
                                            @else
                                                غير محدد
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-birthday-cake me-2"></i>
                                            <span>تاريخ الميلاد</span>
                                        </span>
                                        <span class="info-value">{{ $user->birthday ?? 'غير محدد' }}</span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            <i class="fas fa-calendar-check me-2"></i>
                                            <span>تاريخ التسجيل</span>
                                        </span>
                                        <span class="info-value">{{ $user->created_at->format('Y-m-d H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notification Settings -->
                    <div class="info-card mb-3 mb-lg-4" style="padding-right: 16px ; padding-left: 16px;">
                        <div class="card-header">
                            <h6 class="card-title">
                                <i class="fas fa-bell me-2"></i>
                                <span>إعدادات الإشعارات</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="notification-item">
                                        <i
                                            class="fas fa-envelope {{ $user->notify_email_marketing ? 'text-success' : 'text-muted' }}"></i>
                                        <span>البريد الإلكتروني</span>
                                        <span
                                            class="badge {{ $user->notify_email_marketing ? 'badge-success' : 'badge-secondary' }}">
                                            {{ $user->notify_email_marketing ? 'مفعل' : 'غير مفعل' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="notification-item">
                                        <i
                                            class="fas fa-sms {{ $user->notify_sms_marketing ? 'text-success' : 'text-muted' }}"></i>
                                        <span>الرسائل النصية</span>
                                        <span
                                            class="badge {{ $user->notify_sms_marketing ? 'badge-success' : 'badge-secondary' }}">
                                            {{ $user->notify_sms_marketing ? 'مفعل' : 'غير مفعل' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="notification-item">
                                        <i
                                            class="fab fa-whatsapp {{ $user->notify_whatsapp_marketing ? 'text-success' : 'text-muted' }}"></i>
                                        <span>واتساب</span>
                                        <span
                                            class="badge {{ $user->notify_whatsapp_marketing ? 'badge-success' : 'badge-secondary' }}">
                                            {{ $user->notify_whatsapp_marketing ? 'مفعل' : 'غير مفعل' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Statistics -->
                    <div class="info-card" style="padding-right: 16px ; padding-left: 16px;">
                        <div class="card-header">
                            <h6 class="card-title">
                                <i class="fas fa-chart-line me-2"></i>
                                <span>إحصائيات النشاط</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-6 col-md-3">
                                    <div class="activity-stat">
                                        <div class="stat-icon bg-primary">
                                            <i class="fas fa-shopping-bag"></i>
                                        </div>
                                        <div class="stat-content">
                                            <span class="stat-number">{{ $user->orders()->count() }}</span>
                                            <span class="stat-text">إجمالي الطلبات</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="activity-stat">
                                        <div class="stat-icon bg-success">
                                            <i class="fas fa-comments"></i>
                                        </div>
                                        <div class="stat-content">
                                            <span class="stat-number">{{ $user->reviews()->count() }}</span>
                                            <span class="stat-text">التقييمات</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="activity-stat">
                                        <div class="stat-icon bg-warning">
                                            <i class="fas fa-ticket-alt"></i>
                                        </div>
                                        <div class="stat-content">
                                            <span class="stat-number">{{ $user->supportTickets()->count() }}</span>
                                            <span class="stat-text">التذاكر</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="activity-stat">
                                        <div class="stat-icon bg-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div class="stat-content">
                                            <span class="stat-number">{{ $user->addresses()->count() }}</span>
                                            <span class="stat-text">العناوين</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Tabs -->
            <div class="row mt-3 mt-lg-4">
                <div class="col-12">
                    <div class="info-card" style="padding-right: 16px ; padding-left: 16px;">
                        <div class="card-header">
                            <h6 class="card-title">
                                <i class="fas fa-history me-2"></i>
                                <span>النشاط الأخير</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="tabs-wrapper">
                                <ul class="nav nav-tabs mb-3" id="activityTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="orders-tab" data-bs-toggle="tab"
                                            data-bs-target="#orders" type="button">
                                            <i class="fas fa-shopping-cart me-2"></i>
                                            <span>الطلبات</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab"
                                            data-bs-target="#reviews" type="button">
                                            <i class="fas fa-star me-2"></i>
                                            <span>التقييمات</span>
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="addresses-tab" data-bs-toggle="tab"
                                            data-bs-target="#addresses" type="button">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            <span>العناوين</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-content" id="activityTabContent">
                                <!-- Orders Tab -->
                                <div class="tab-pane fade show active" id="orders" role="tabpanel">
                                    @if ($user->orders()->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>رقم الطلب</th>
                                                        <th>التاريخ</th>
                                                        <th>الحالة</th>
                                                        <th>المبلغ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($user->orders()->latest()->take(5)->get() as $order)
                                                        <tr>
                                                            <td><span class="order-number">#{{ $order->id }}</span>
                                                            </td>
                                                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                                            <td><span
                                                                    class="badge badge-info">{{ $order->status ?? 'جديد' }}</span>
                                                            </td>
                                                            <td><strong>{{ $order->total ?? '0' }} ج.م</strong></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="empty-state">
                                            <i class="fas fa-shopping-cart"></i>
                                            <p>لا توجد طلبات حتى الآن</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Reviews Tab -->
                                <div class="tab-pane fade" id="reviews" role="tabpanel">
                                    @if ($user->reviews()->count() > 0)
                                        <div class="reviews-list">
                                            @foreach ($user->reviews()->latest()->take(5)->get() as $review)
                                                <div class="review-item">
                                                    <div class="review-header">
                                                        <div class="review-rating">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <i
                                                                    class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                            @endfor
                                                        </div>
                                                        <span
                                                            class="review-date">{{ $review->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="review-text">{{ $review->comment }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="empty-state">
                                            <i class="fas fa-star"></i>
                                            <p>لا توجد تقييمات حتى الآن</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Addresses Tab -->
                                <div class="tab-pane fade" id="addresses" role="tabpanel">
                                    @if ($user->addresses()->count() > 0)
                                        <div class="row g-3">
                                            @foreach ($user->addresses as $address)
                                                <div class="col-12 col-md-6">
                                                    <div class="address-card">
                                                        <div class="address-header">
                                                            <h6>{{ $address->title ?? 'عنوان' }}</h6>
                                                            @if ($address->is_default)
                                                                <span class="badge badge-primary">افتراضي</span>
                                                            @endif
                                                        </div>
                                                        <p class="address-details">
                                                            <i class="fas fa-map-marker-alt me-2"></i>
                                                            {{ $address->full_address ?? 'غير محدد' }}
                                                        </p>
                                                        @if ($address->phone)
                                                            <p class="address-phone">
                                                                <i class="fas fa-phone me-2"></i>
                                                                {{ $address->phone }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="empty-state">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <p>لا توجد عناوين مسجلة</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* ===================================
       Enhanced Responsive User Profile Styles
       =================================== */

        /* CSS Variables for Easy Theming */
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

        /* Main Layout */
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

        /* Page Header - Enhanced Responsive */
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

        .page-title span {
            word-break: break-word;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            flex-wrap: wrap;
        }

        .breadcrumb-item {
            max-width: 100%;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "←";
            padding: 0 0.5rem;
        }

        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
            transition: color 0.3s ease;
            word-break: break-word;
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

        /* Profile Card - Enhanced Responsive */
        .profile-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
            transition: var(--transition);
            height: 100%;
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

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .profile-avatar {
            width: clamp(100px, 20vw, 130px);
            height: clamp(100px, 20vw, 130px);
            margin: 0 auto 1rem;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-placeholder {
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .avatar-placeholder i {
            font-size: clamp(2.5rem, 8vw, 3.5rem);
            color: rgba(255, 255, 255, 0.9);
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
        }

        .badge-success,
        .badge-danger {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: clamp(0.75rem, 2vw, 0.875rem);
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            white-space: nowrap;
        }

        .badge-success {
            background: var(--success-color);
            box-shadow: 0 4px 12px rgba(72, 187, 120, 0.4);
            color: white;
        }

        .badge-danger {
            background: var(--danger-color);
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.4);
            color: white;
        }

        /* Profile Stats - Enhanced Responsive */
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

        .stat-icon.orders {
            background: var(--primary-gradient);
        }

        .stat-icon.reviews {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
        }

        .stat-icon.wishlist {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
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
        }

        .stat-label {
            font-size: clamp(0.813rem, 2vw, 0.938rem);
            color: var(--text-secondary);
            font-weight: 500;
        }

        .profile-actions {
            padding: clamp(1rem, 2vw, 1.5rem);
            border-top: 2px solid var(--border-color);
        }

        /* Info Card - Enhanced Responsive */
        .info-card {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: fadeInUp 0.7s ease-out;
            transition: var(--transition);
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            margin-right: 10px;
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            padding: clamp(1rem, 3vw, 1.5rem) clamp(1rem, 3vw, 2rem);
            border-bottom: 2px solid var(--border-color);
            padding-top: 16px !important;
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

        /* Notification Settings - Enhanced Responsive */
        .notification-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: clamp(1.25rem, 3vw, 2rem) clamp(1rem, 2vw, 1.5rem);
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            border-radius: var(--radius-md);
            text-align: center;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .notification-item:hover {
            transform: translateY(-5px);
            border-color: var(--border-color);
            box-shadow: var(--shadow-md);
        }

        .notification-item i {
            font-size: clamp(2rem, 5vw, 2.5rem);
            transition: transform 0.3s ease;
        }

        .notification-item:hover i {
            transform: scale(1.15);
        }

        .notification-item span:not(.badge) {
            font-weight: 600;
            color: #4a5568;
            font-size: clamp(0.875rem, 2vw, 1rem);
        }

        .badge-secondary {
            background: var(--text-secondary);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            font-size: clamp(0.75rem, 2vw, 0.813rem);
        }

        /* Activity Stats - Enhanced Responsive */
        .activity-stat {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: clamp(1rem, 2vw, 1.5rem);
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            border-radius: var(--radius-md);
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .activity-stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .activity-stat:hover::before {
            opacity: 1;
        }

        .activity-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            border-color: var(--border-color);
        }

        .activity-stat .stat-icon {
            width: clamp(55px, 12vw, 70px);
            height: clamp(55px, 12vw, 70px);
            border-radius: var(--radius-md);
            font-size: clamp(1.5rem, 4vw, 2rem);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
        }

        .activity-stat:hover .stat-icon {
            transform: rotate(5deg) scale(1.1);
        }

        .activity-stat .stat-content {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            min-width: 0;
        }

        .activity-stat .stat-number {
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        .activity-stat .stat-text {
            font-size: clamp(0.813rem, 2vw, 0.938rem);
            color: var(--text-secondary);
            font-weight: 600;
        }

        .bg-primary {
            background: var(--primary-gradient) !important;
        }

        .bg-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%) !important;
        }

        .bg-warning {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%) !important;
        }

        .bg-info {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%) !important;
        }

        /* Tabs - Enhanced Responsive */
        .tabs-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--border-color) transparent;
        }

        .tabs-wrapper::-webkit-scrollbar {
            height: 4px;
        }

        .tabs-wrapper::-webkit-scrollbar-track {
            background: transparent;
        }

        .tabs-wrapper::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }

        .nav-tabs {
            border-bottom: 3px solid var(--border-color);
            gap: 0.5rem;
            flex-wrap: nowrap;
            min-width: max-content;
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--text-secondary);
            font-weight: 600;
            padding: clamp(0.75rem, 2vw, 1rem) clamp(1rem, 3vw, 1.75rem);
            transition: var(--transition);
            border-radius: 10px 10px 0 0;
            position: relative;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: clamp(0.875rem, 2vw, 1rem);
        }

        .nav-tabs .nav-link i {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
        }

        .nav-tabs .nav-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #667eea;
            background: transparent;
        }

        .nav-tabs .nav-link.active::after {
            transform: scaleX(1);
        }

        .tab-content {
            padding-top: 1.5rem;
        }

        /* Table - Enhanced Responsive */
        .table-responsive {
            border-radius: var(--radius-sm);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            box-shadow: var(--shadow-sm);
        }

        .table {
            margin-bottom: 0;
            min-width: 600px;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            color: #4a5568;
            font-weight: 700;
            border: none;
            padding: clamp(1rem, 2vw, 1.25rem) clamp(0.75rem, 2vw, 1.5rem);
            font-size: clamp(0.813rem, 2vw, 0.938rem);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: clamp(1rem, 2vw, 1.25rem) clamp(0.75rem, 2vw, 1.5rem);
            vertical-align: middle;
            color: #4a5568;
            font-weight: 500;
            font-size: clamp(0.875rem, 2vw, 1rem);
        }

        .table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            transform: scale(1.01);
            box-shadow: var(--shadow-sm);
        }

        .order-number {
            font-weight: 700;
            color: #667eea;
        }

        .badge-info {
            background: linear-gradient(135deg, var(--info-color) 0%, #3182ce 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: clamp(0.75rem, 2vw, 0.813rem);
            box-shadow: 0 3px 10px rgba(66, 153, 225, 0.3);
            white-space: nowrap;
        }

        .badge-primary {
            background: var(--primary-gradient);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: clamp(0.75rem, 2vw, 0.813rem);
            box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
            white-space: nowrap;
        }

        /* Reviews List - Enhanced Responsive */
        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .review-item {
            padding: clamp(1rem, 2vw, 1.5rem);
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            border-radius: var(--radius-md);
            border-left: 5px solid #667eea;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .review-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
            border-left-width: 8px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .review-rating i {
            font-size: clamp(1rem, 2.5vw, 1.125rem);
            margin-right: 0.125rem;
        }

        .review-date {
            font-size: clamp(0.813rem, 2vw, 0.875rem);
            color: var(--text-secondary);
            font-weight: 500;
        }

        .review-text {
            color: #4a5568;
            margin: 0;
            line-height: 1.7;
            font-size: clamp(0.938rem, 2vw, 1rem);
            word-break: break-word;
        }

        /* Address Card - Enhanced Responsive */
        .address-card {
            padding: clamp(1rem, 2vw, 1.5rem);
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-white) 100%);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 2px solid transparent;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .address-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary-gradient);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .address-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
            transform: translateY(-5px);
        }

        .address-card:hover::before {
            transform: scaleY(1);
        }

        .address-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .address-header h6 {
            font-size: clamp(1rem, 3vw, 1.25rem);
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            word-break: break-word;
        }

        .address-details,
        .address-phone {
            font-size: clamp(0.938rem, 2vw, 1rem);
            color: #4a5568;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            line-height: 1.6;
            word-break: break-word;
        }

        .address-details i,
        .address-phone i {
            color: #667eea;
            font-size: clamp(1rem, 2.5vw, 1.125rem);
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .address-phone {
            font-weight: 600;
            margin-bottom: 0;
        }

        /* Empty State - Enhanced Responsive */
        .empty-state {
            text-align: center;
            padding: clamp(2rem, 5vw, 4rem) clamp(1rem, 3vw, 2rem);
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: clamp(3rem, 8vw, 5rem);
            margin-bottom: 1.5rem;
            opacity: 0.2;
            color: #667eea;
        }

        .empty-state p {
            font-size: clamp(1rem, 3vw, 1.25rem);
            margin: 0;
            font-weight: 600;
        }

        /* Buttons - Enhanced Responsive */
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
        }

        .btn i {
            flex-shrink: 0;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .btn-primary:active {
            transform: translateY(-1px);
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

        .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-block {
            width: 100%;
            justify-content: center;
        }

        /* Animations */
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

        /* Responsive Breakpoints */

        /* Large Desktop (1200px and above) */
        @media (min-width: 1200px) {
            .container-fluid {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        /* Desktop/Tablet (992px - 1199px) */
        @media (max-width: 1199px) {
            .container-fluid {
                max-width: 100%;
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* Tablet (768px - 991px) */
        @media (max-width: 991px) {
            .profile-card {
                margin-bottom: 1.5rem;
            }

            .stat-item {
                justify-content: flex-start;
            }

            .card-body {
                padding: clamp(1rem, 2vw, 1.5rem);
            }

            .activity-stat {
                gap: 0.875rem;
            }

            .header-wrapper {
                gap: 1rem;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }
        }

        /* Mobile Large (576px - 767px) */
        @media (max-width: 767px) {
            .page-header {
                margin-bottom: 1rem;
            }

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

            .profile-avatar {
                width: 110px;
                height: 110px;
            }

            .profile-name {
                font-size: 1.5rem;
            }

            .profile-email {
                font-size: 0.875rem;
            }

            .profile-stats {
                padding: 1.5rem 1rem;
            }

            .stat-item {
                padding: 0.875rem;
            }

            .activity-stat {
                flex-direction: row;
                text-align: right;
                padding: 1rem;
            }

            .activity-stat .stat-content {
                align-items: flex-start;
            }

            .nav-tabs {
                gap: 0.25rem;
            }

            .nav-tabs .nav-link {
                padding: 0.875rem 1rem;
                font-size: 0.875rem;
            }

            .nav-tabs .nav-link i {
                font-size: 1rem;
            }

            .card-header {
                padding: 1rem 1.25rem;
            }

            .card-body {
                padding: 1rem;
            }

            .info-item {
                padding: 1rem;
            }

            .notification-item {
                padding: 1.5rem 1rem;
            }

            .table thead th,
            .table tbody td {
                padding: 0.875rem;
                font-size: 0.875rem;
            }

            .review-item {
                padding: 1rem;
            }

            .address-card {
                padding: 1rem;
            }

            .empty-state {
                padding: 3rem 1rem;
            }

            .empty-state i {
                font-size: 4rem;
            }
        }

        /* Mobile Small (less than 576px) */
        @media (max-width: 575px) {
            .container-fluid {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .page-title {
                font-size: 1.25rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
                padding: 0.875rem 1.5rem;
                font-size: 0.875rem;
            }

            .btn:not(.btn-block) {
                width: auto;
                min-width: 120px;
            }

            .header-actions .btn {
                width: 100%;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }

            .stat-value {
                font-size: 1.5rem;
            }

            .stat-label {
                font-size: 0.813rem;
            }

            .activity-stat .stat-icon {
                width: 55px;
                height: 55px;
                font-size: 1.5rem;
            }

            .activity-stat .stat-number {
                font-size: 1.5rem;
            }

            .activity-stat .stat-text {
                font-size: 0.813rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .card-title i {
                font-size: 1.25rem;
            }

            .info-label {
                font-size: 0.75rem;
            }

            .info-value {
                font-size: 1rem;
            }

            .notification-item {
                padding: 1.25rem 0.75rem;
            }

            .notification-item i {
                font-size: 2rem;
            }

            .notification-item span:not(.badge) {
                font-size: 0.875rem;
            }

            .badge {
                font-size: 0.75rem;
                padding: 0.4rem 0.875rem;
            }

            .nav-tabs .nav-link {
                padding: 0.75rem 0.875rem;
                font-size: 0.813rem;
            }

            .nav-tabs .nav-link span {
                display: none;
            }

            .nav-tabs .nav-link i {
                margin: 0;
                font-size: 1.125rem;
            }

            .table {
                min-width: 500px;
                font-size: 0.813rem;
            }

            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.75rem;
            }

            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.813rem;
            }

            .review-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .review-rating i {
                font-size: 1rem;
            }

            .review-text {
                font-size: 0.938rem;
            }

            .address-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .address-header h6 {
                font-size: 1rem;
            }

            .address-details,
            .address-phone {
                font-size: 0.875rem;
            }

            .empty-state {
                padding: 2.5rem 1rem;
            }

            .empty-state i {
                font-size: 3rem;
                margin-bottom: 1rem;
            }

            .empty-state p {
                font-size: 1rem;
            }
        }

        /* Extra Small Mobile (less than 375px) */
        @media (max-width: 374px) {
            .container-fluid {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            .page-title {
                font-size: 1.125rem;
            }

            .profile-avatar {
                width: 90px;
                height: 90px;
            }

            .profile-name {
                font-size: 1.25rem;
            }

            .profile-header {
                padding: 1.5rem 1rem;
            }

            .profile-stats {
                padding: 1rem 0.75rem;
            }

            .stat-item {
                padding: 0.75rem;
                gap: 0.75rem;
            }

            .stat-icon {
                width: 45px;
                height: 45px;
                font-size: 1.125rem;
            }

            .stat-value {
                font-size: 1.25rem;
            }

            .activity-stat {
                padding: 0.875rem;
                gap: 0.75rem;
            }

            .activity-stat .stat-icon {
                width: 50px;
                height: 50px;
            }

            .card-header {
                padding: 0.875rem 1rem;
            }

            .card-body {
                padding: 0.875rem;
            }

            .info-item {
                padding: 0.875rem;
            }

            .notification-item {
                padding: 1rem 0.625rem;
            }

            .btn {
                padding: 0.75rem 1.25rem;
                font-size: 0.813rem;
            }
        }

        /* Print Styles */
        @media print {

            .btn,
            .nav-tabs,
            .breadcrumb,
            .header-actions {
                display: none !important;
            }

            .profile-card,
            .info-card {
                box-shadow: none !important;
                border: 1px solid var(--border-color);
                page-break-inside: avoid;
            }

            .profile-card:hover,
            .info-card:hover {
                transform: none !important;
            }

            .main-content {
                background: white !important;
            }

            .page-header {
                border-bottom: 2px solid var(--border-color);
                padding-bottom: 1rem;
                margin-bottom: 1.5rem;
            }

            .activity-stat,
            .stat-item {
                box-shadow: none !important;
                border: 1px solid var(--border-color);
            }

            .table {
                border: 1px solid var(--border-color);
            }

            .tab-content {
                display: block !important;
            }

            .tab-pane {
                display: block !important;
                opacity: 1 !important;
            }
        }

        /* Landscape Orientation on Mobile */
        @media (max-width: 767px) and (orientation: landscape) {
            .profile-header {
                padding: 1.5rem 1rem;
            }

            .profile-avatar {
                width: 80px;
                height: 80px;
            }

            .profile-name {
                font-size: 1.25rem;
            }

            .profile-email {
                font-size: 0.813rem;
                margin-bottom: 0.75rem;
            }

            .profile-stats {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .stat-item {
                flex: 1;
                min-width: calc(50% - 0.25rem);
            }
        }

        /* High Resolution Displays */
        @media (-webkit-min-device-pixel-ratio: 2),
        (min-resolution: 192dpi) {

            .profile-avatar img,
            .avatar-placeholder {
                image-rendering: -webkit-optimize-contrast;
                image-rendering: crisp-edges;
            }
        }

        /* Dark Mode Support (Optional) */
        @media (prefers-color-scheme: dark) {
            /* Add dark mode styles here if needed */
        }

        /* Reduced Motion for Accessibility */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus Styles for Accessibility */
        .btn:focus,
        .nav-link:focus,
        a:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* High Contrast Mode Support */
        @media (prefers-contrast: high) {

            .profile-card,
            .info-card,
            .stat-item,
            .activity-stat {
                border: 2px solid currentColor;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .btn {
                min-height: 44px;
                min-width: 44px;
            }

            .nav-tabs .nav-link {
                min-height: 44px;
            }

            .stat-item,
            .activity-stat,
            .info-item {
                cursor: default;
            }
        }

        /* Utility Classes */
        .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .text-break {
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* RTL Support Enhancement */
        [dir="rtl"] .breadcrumb-item+.breadcrumb-item::before {
            content: "→";
        }

        [dir="rtl"] .stat-item:hover {
            transform: translateX(5px);
        }

        [dir="rtl"] .review-item {
            border-left: none;
            border-right: 5px solid #667eea;
        }

        [dir="rtl"] .review-item:hover {
            transform: translateX(-5px);
        }

        [dir="rtl"] .address-card::before {
            left: auto;
            right: 0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bootstrap tabs initialization
            const triggerTabList = document.querySelectorAll('#activityTab button');
            triggerTabList.forEach(triggerEl => {
                const tabTrigger = new bootstrap.Tab(triggerEl);

                triggerEl.addEventListener('click', event => {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });

            // Add animation on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.info-card, .activity-stat').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s ease-out';
                observer.observe(el);
            });
        });
    </script>
