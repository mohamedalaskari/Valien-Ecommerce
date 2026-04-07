 <!-- Sidebar -->
 <aside class="sidebar" id="sidebar">
     <!-- Header -->
     <div class="sidebar-header">
         <a href="#" class="sidebar-logo">
             <div class="logo-icon">
                 <i class="fas fa-store"></i>
             </div>
             <span class="logo-text">متجري Pro</span>
         </a>
     </div>

     <!-- Navigation -->
     <nav class="sidebar-nav">
         <!-- Main Section -->
         <div class="nav-section-title">القائمة الرئيسية</div>
         <ul class="nav-list">
             <li class="nav-item">
                 <a href="{{ route('admin.index') }}" class="nav-link @if (request()->routeIs('admin.index')) active @endif">
                     <i class="fas fa-home"></i>
                     <span class="nav-link-text">الرئيسية</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a href="{{ route('admin.categories.index') }}"
                     class="nav-link @if (request()->routeIs('admin.categories.*')) active @endif">
                     <i class="fas fa-layer-group"></i>
                     <span class="nav-link-text">الفئات</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('admin.subcategories.index') }}"
                     class="nav-link @if (request()->routeIs('admin.subcategories.*')) active @endif">
                     <i class="fas fa-layer-group"></i>
                     <span class="nav-link-text">الفئات الفرعية</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a href="{{ route('admin.products.index') }}"
                     class="nav-link @if (request()->routeIs('admin.products.*')) active @endif">
                     <i class="fas fa-box-open"></i>
                     <span class="nav-link-text">المنتجات</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('admin.brands.index') }}"
                     class="nav-link @if (request()->routeIs('admin.products.*')) active @endif">
                     <i class="fas fa-tags"></i>
                     <span class="nav-link-text">الماركة</span>
                 </a>
             </li>


             <li class="nav-item">
                 <a href="{{ route('admin.orders.index') }}" class="nav-link">
                     <i class="fas fa-shopping-cart"></i>
                     <span class="nav-link-text">الطلبات</span>
                     <span class="badge bg-danger">12</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a href="{{ route('admin.users.index') }}" class="nav-link">
                     <i class="fas fa-users"></i>
                     <span class="nav-link-text">العملاء</span>
                 </a>
             </li>
         </ul>

         <!-- Management Section -->
         <div class="nav-section-title">الإدارة</div>
         <ul class="nav-list">
             <li class="nav-item">
                 <a href="#" class="nav-link has-dropdown" onclick="toggleDropdown(event, this)">
                     <i class="fas fa-bullhorn"></i>
                     <span class="nav-link-text">التسويق</span>
                     <i class="fas fa-chevron-down dropdown-icon"></i>
                 </a>
                 <ul class="dropdown-menu-sidebar">
                     <li><a href="{{ route('admin.countdown_deals.index') }}">عروض لفترة محدودة</a></li>
                     <li><a href="{{ route('admin.spin_entries.index') }}">عجلت الحظ</a></li>


                     <li class="nav-item">
                         <a href="{{ route('admin.coupons.index') }}"
                             class="nav-link">
                             <i class="fas fa-ticket-alt"></i>
                             <span class="nav-link-text">الكوبونات</span>
                         </a>
                     </li>
                 </ul>
             </li>

             <li class="nav-item">
                 <a href="#" class="nav-link">
                     <i class="fas fa-star"></i>
                     <span class="nav-link-text">التقييمات</span>
                     <span class="badge bg-warning">3</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a href="{{ route('admin.transactions.index') }}" class="nav-link">
                     <i class="fas fa-file-invoice-dollar"></i>
                     <span class="nav-link-text">التقارير المالية</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a href="{{ route('admin.order-charges.index') }}" class="nav-link">
                     <i class="fas fa-file-invoice-dollar"></i>
                     <span class="nav-link-text">رسوم الطلب</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a href="#" class="nav-link" onclick="openSettings(); return false;">
                     <i class="fas fa-cog"></i>
                     <span class="nav-link-text">الإعدادات</span>
                 </a>
             </li>
         </ul>
     </nav>

     <!-- Footer -->
     <div class="sidebar-footer">
         <div class="user-profile" data-bs-toggle="dropdown">
             <img src="https://ui-avatars.com/api/?name=أحمد+محمد&background=3B82F6&color=fff&size=128" alt="User"
                 class="user-avatar">
             <div class="user-info">
                 <h6>أحمد محمد</h6>
                 <p>المدير العام</p>
             </div>
         </div>
     </div>
 </aside>
