<!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="navbar-container">
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Search -->
            <div class="navbar-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="ابحث عن منتج، طلب، عميل...">
            </div>

            <!-- Actions -->
            <div class="navbar-actions">
                <!-- Theme Toggle -->
                <button class="btn-icon" onclick="toggleTheme()" title="تبديل الوضع">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn-icon" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge-notification">5</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">الإشعارات</li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-shopping-cart" style="color: var(--color-green);"></i>
                            <div>
                                <div style="font-weight: 700;">طلب جديد #1234</div>
                                <small style="color: var(--text-muted);">منذ 5 دقائق</small>
                            </div>
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-star" style="color: var(--color-orange);"></i>
                            <div>
                                <div style="font-weight: 700;">تقييم جديد</div>
                                <small style="color: var(--text-muted);">منذ ساعة</small>
                            </div>
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="#" style="font-weight: 700; color: var(--primary); justify-content: center;">عرض الكل</a></li>
                    </ul>
                </div>

                <!-- Messages -->
                <button class="btn-icon" title="الرسائل">
                    <i class="fas fa-envelope"></i>
                    <span class="badge-notification">2</span>
                </button>

                <!-- User Menu -->
                <div class="dropdown">
                    <button class="user-menu" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=أحمد+محمد&background=3B82F6&color=fff&size=128" alt="User">
                        <span class="user-name">أحمد محمد</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-user"></i> الملف الشخصي
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="openSettings(); return false;">
                            <i class="fas fa-palette"></i> تخصيص المظهر
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-cog"></i> الإعدادات
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>