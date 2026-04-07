@extends('admin.layouts.app')
@section('title', 'لوحة التحكم الرئيسية')
@section('content')
    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 6px; color: var(--text-primary);">مرحباً بك،
                    أحمد 👋</h1>
                <p style="color: var(--text-secondary); margin: 0; font-size: 14px; font-weight: 600;">إليك نظرة عامة على
                    أداء متجرك اليوم</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>125,430</h3>
                        <p>إجمالي المبيعات (ر.س)</p>
                        <div class="stat-change up">
                            <i class="fas fa-arrow-up"></i>
                            <span>12.5% من الشهر الماضي</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>354</h3>
                        <p>الطلبات اليوم</p>
                        <div class="stat-change up">
                            <i class="fas fa-arrow-up"></i>
                            <span>8.2% من الأمس</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2,847</h3>
                        <p>إجمالي العملاء</p>
                        <div class="stat-change up">
                            <i class="fas fa-arrow-up"></i>
                            <span>45 عميل جديد</span>
                        </div>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3>1,256</h3>
                        <p>المنتجات النشطة</p>
                        <div class="stat-change down">
                            <i class="fas fa-arrow-down"></i>
                            <span>3 منتجات نفذت</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">إجراءات سريعة</h3>
                </div>
                <div class="quick-actions">
                    <a href="{{ route('admin.products.create') }}" class="quick-action">
                        <i class="fas fa-plus-circle" style="color: var(--color-blue);"></i>
                        <span>إضافة منتج</span>
                    </a>
                    <a href="{{ route('admin.brands.create') }}" class="quick-action">
                        <i class="fas fa-tags" style="color: var(--color-green);"></i>
                        <span>إضافة براند</span>
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="quick-action">
                        <i class="fas fa-user-plus" style="color: var(--color-purple);"></i>
                        <span>عميل جديد</span>
                    </a>
                    <a href="{{ route('admin.coupons.create') }}" class="quick-action">
                        <i class="fas fa-tag" style="color: var(--color-orange);"></i>
                        <span>كوبون جديد</span>
                    </a>
                    <a href="{{ route('admin.transactions.index') }}" class="quick-action">
                        <i class="fas fa-chart-bar" style="color: var(--color-red);"></i>
                        <span>التقارير</span>
                    </a>
                    <a href="#" class="quick-action">
                        <i class="fas fa-cog" style="color: var(--text-muted);"></i>
                        <span>الإعدادات</span>
                    </a>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">إحصائيات المبيعات</h3>
                            <select class="form-select" style="width: auto;" onchange="updateChart(this.value)">
                                <option value="7">آخر 7 أيام</option>
                                <option value="30">آخر 30 يوم</option>
                                <option value="90">آخر 3 أشهر</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <div id="salesChart"></div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">آخر الطلبات</h3>
                            <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 700;">عرض
                                الكل</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>رقم الطلب</th>
                                        <th>العميل</th>
                                        <th>المنتجات</th>
                                        <th>المبلغ</th>
                                        <th>الحالة</th>
                                        <th>التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>#12345</strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <img src="https://ui-avatars.com/api/?name=محمد+أحمد&size=28"
                                                    style="width: 28px; height: 28px; border-radius: 50%;">
                                                <span>محمد أحمد</span>
                                            </div>
                                        </td>
                                        <td>3 منتجات</td>
                                        <td><strong>1,250 ر.س</strong></td>
                                        <td><span class="badge bg-success">مكتمل</span></td>
                                        <td>2025-12-09</td>
                                    </tr>
                                    <tr>
                                        <td><strong>#12344</strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <img src="https://ui-avatars.com/api/?name=فاطمة+علي&size=28"
                                                    style="width: 28px; height: 28px; border-radius: 50%;">
                                                <span>فاطمة علي</span>
                                            </div>
                                        </td>
                                        <td>2 منتجات</td>
                                        <td><strong>890 ر.س</strong></td>
                                        <td><span class="badge bg-warning">قيد المعالجة</span></td>
                                        <td>2025-12-09</td>
                                    </tr>
                                    <tr>
                                        <td><strong>#12343</strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <img src="https://ui-avatars.com/api/?name=خالد+سعيد&size=28"
                                                    style="width: 28px; height: 28px; border-radius: 50%;">
                                                <span>خالد سعيد</span>
                                            </div>
                                        </td>
                                        <td>5 منتجات</td>
                                        <td><strong>2,100 ر.س</strong></td>
                                        <td><span class="badge bg-info">قيد التوصيل</span></td>
                                        <td>2025-12-08</td>
                                    </tr>
                                    <tr>
                                        <td><strong>#12342</strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <img src="https://ui-avatars.com/api/?name=سارة+علي&size=28"
                                                    style="width: 28px; height: 28px; border-radius: 50%;">
                                                <span>سارة علي</span>
                                            </div>
                                        </td>
                                        <td>1 منتج</td>
                                        <td><strong>450 ر.س</strong></td>
                                        <td><span class="badge bg-success">مكتمل</span></td>
                                        <td>2025-12-08</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Top Products -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">أفضل المنتجات مبيعاً</h3>
                        </div>
                        <div id="topProductsChart" style="height: 280px;"></div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">النشاطات الأخيرة</h3>
                        </div>
                        <div class="activity-timeline">
                            <div class="activity-item">
                                <div class="activity-icon blue">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">طلب جديد</div>
                                    <div class="activity-desc">طلب #12345 من محمد أحمد</div>
                                    <div class="activity-time">منذ 5 دقائق</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon green">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">تم التوصيل</div>
                                    <div class="activity-desc">طلب #12340 تم توصيله بنجاح</div>
                                    <div class="activity-time">منذ ساعة</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon orange">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">تقييم جديد</div>
                                    <div class="activity-desc">تقييم 5 نجوم على قميص رجالي</div>
                                    <div class="activity-time">منذ ساعتين</div>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-icon red">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">تنبيه مخزون</div>
                                    <div class="activity-desc">حذاء رياضي قارب على النفاد</div>
                                    <div class="activity-time">منذ 3 ساعات</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar Widget -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">التقويم</h3>
                        </div>
                        <div class="calendar-widget">
                            <div class="calendar-header">
                                <div class="calendar-title">ديسمبر 2025</div>
                                <div class="calendar-nav">
                                    <button><i class="fas fa-chevron-right"></i></button>
                                    <button><i class="fas fa-chevron-left"></i></button>
                                </div>
                            </div>
                            <div class="calendar-days">
                                <div class="calendar-day-name">أحد</div>
                                <div class="calendar-day-name">إثنين</div>
                                <div class="calendar-day-name">ثلاثاء</div>
                                <div class="calendar-day-name">أربعاء</div>
                                <div class="calendar-day-name">خميس</div>
                                <div class="calendar-day-name">جمعة</div>
                                <div class="calendar-day-name">سبت</div>

                                <div class="calendar-day">1</div>
                                <div class="calendar-day">2</div>
                                <div class="calendar-day">3</div>
                                <div class="calendar-day has-event">4</div>
                                <div class="calendar-day">5</div>
                                <div class="calendar-day">6</div>
                                <div class="calendar-day">7</div>
                                <div class="calendar-day">8</div>
                                <div class="calendar-day today">9</div>
                                <div class="calendar-day">10</div>
                                <div class="calendar-day">11</div>
                                <div class="calendar-day has-event">12</div>
                                <div class="calendar-day">13</div>
                                <div class="calendar-day">14</div>
                                <div class="calendar-day">15</div>
                                <div class="calendar-day">16</div>
                                <div class="calendar-day">17</div>
                                <div class="calendar-day">18</div>
                                <div class="calendar-day">19</div>
                                <div class="calendar-day">20</div>
                                <div class="calendar-day">21</div>
                                <div class="calendar-day">22</div>
                                <div class="calendar-day">23</div>
                                <div class="calendar-day has-event">24</div>
                                <div class="calendar-day">25</div>
                                <div class="calendar-day">26</div>
                                <div class="calendar-day">27</div>
                                <div class="calendar-day">28</div>
                                <div class="calendar-day">29</div>
                                <div class="calendar-day">30</div>
                                <div class="calendar-day">31</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
