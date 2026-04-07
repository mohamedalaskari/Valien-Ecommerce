     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

     <script>
         function loadSettings() {
             const theme = localStorage.getItem('dashboardTheme') || 'light';
             const color = localStorage.getItem('dashboardColor') || 'blue';
             const sidebarMode = localStorage.getItem('dashboardSidebarMode') || 'normal';
             const sidebarSize = localStorage.getItem('dashboardSidebarSize') || 'normal';
             const navbarSize = localStorage.getItem('dashboardNavbarSize') || 'normal';
             const fontSize = localStorage.getItem('dashboardFontSize') || 'medium';

             // Apply theme
             document.documentElement.setAttribute('data-theme', theme);

             // Apply color
             document.body.className = `theme-${color} font-${fontSize}`;

             // Apply sidebar
             applySidebarMode(sidebarMode);
             applySidebarSize(sidebarSize);

             // Apply navbar
             applyNavbarSize(navbarSize);

             // Update UI Controls
             document.getElementById('darkModeToggle').checked = theme === 'dark';
             const themeIcon = document.getElementById('themeIcon');
             themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';

             // Update active states
             updateActiveStates(color, sidebarMode, sidebarSize, navbarSize, fontSize);
         }

         function updateActiveStates(color, sidebarMode, sidebarSize, navbarSize, fontSize) {
             // Color
             document.querySelectorAll('.color-option').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-color') === color);
             });

             // Sidebar Mode
             document.querySelectorAll('[data-mode]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-mode') === sidebarMode);
             });

             // Sidebar Size
             document.querySelectorAll('[data-size]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-size') === sidebarSize);
             });

             // Navbar Size
             document.querySelectorAll('[data-navbar]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-navbar') === navbarSize);
             });

             // Font Size
             document.querySelectorAll('[data-font]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-font') === fontSize);
             });
         }

         function toggleTheme() {
             const html = document.documentElement;
             const currentTheme = html.getAttribute('data-theme');
             const newTheme = currentTheme === 'light' ? 'dark' : 'light';

             html.setAttribute('data-theme', newTheme);
             localStorage.setItem('dashboardTheme', newTheme);

             const themeIcon = document.getElementById('themeIcon');
             themeIcon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';

             document.getElementById('darkModeToggle').checked = newTheme === 'dark';

             // Update charts
             if (window.salesChart) {
                 updateChartTheme();
             }
         }

         function changeThemeColor(color) {
             const currentClass = document.body.className;
             const fontSize = localStorage.getItem('dashboardFontSize') || 'medium';
             document.body.className = `theme-${color} font-${fontSize}`;
             localStorage.setItem('dashboardColor', color);

             // Update active state
             document.querySelectorAll('.color-option').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-color') === color);
             });

             // Update charts
             if (window.salesChart) {
                 updateChartTheme();
             }
         }

         function changeSidebarMode(mode) {
             localStorage.setItem('dashboardSidebarMode', mode);
             applySidebarMode(mode);

             // Update active state
             document.querySelectorAll('[data-mode]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-mode') === mode);
             });
         }

         function applySidebarMode(mode) {
             const sidebar = document.getElementById('sidebar');

             sidebar.classList.remove('compact-mode', 'hover-mode', 'wide-mode');

             if (mode === 'compact') {
                 sidebar.classList.add('compact-mode');
                 document.documentElement.style.setProperty('--sidebar-width', 'var(--sidebar-compact)');
             } else if (mode === 'hover') {
                 sidebar.classList.add('hover-mode');
                 document.documentElement.style.setProperty('--sidebar-width', 'var(--sidebar-normal)');
             } else {
                 const sidebarSize = localStorage.getItem('dashboardSidebarSize') || 'normal';
                 applySidebarSize(sidebarSize);
             }
         }

         function changeSidebarSize(size) {
             localStorage.setItem('dashboardSidebarSize', size);
             applySidebarSize(size);

             // Update active state
             document.querySelectorAll('[data-size]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-size') === size);
             });
         }

         function applySidebarSize(size) {
             const mode = localStorage.getItem('dashboardSidebarMode') || 'normal';
             if (mode === 'compact' || mode === 'hover') return;

             const sidebar = document.getElementById('sidebar');
             sidebar.classList.remove('wide-mode');

             if (size === 'wide') {
                 sidebar.classList.add('wide-mode');
                 document.documentElement.style.setProperty('--sidebar-width', 'var(--sidebar-wide)');
             } else {
                 document.documentElement.style.setProperty('--sidebar-width', 'var(--sidebar-normal)');
             }
         }

         function changeNavbarSize(size) {
             localStorage.setItem('dashboardNavbarSize', size);
             applyNavbarSize(size);

             // Update active state
             document.querySelectorAll('[data-navbar]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-navbar') === size);
             });
         }

         function applyNavbarSize(size) {
             const navbar = document.getElementById('navbar');

             if (size === 'large') {
                 navbar.classList.add('large-navbar');
                 document.documentElement.style.setProperty('--navbar-height', 'var(--navbar-large)');
             } else {
                 navbar.classList.remove('large-navbar');
                 document.documentElement.style.setProperty('--navbar-height', 'var(--navbar-normal)');
             }
         }

         function changeFontSize(size) {
             const currentClass = document.body.className;
             const color = localStorage.getItem('dashboardColor') || 'blue';
             document.body.className = `theme-${color} font-${size}`;
             localStorage.setItem('dashboardFontSize', size);

             // Update active state
             document.querySelectorAll('[data-font]').forEach(opt => {
                 opt.classList.toggle('active', opt.getAttribute('data-font') === size);
             });
         }

         function saveSettings() {
             closeSettings();

             // Show notification
             const notification = document.createElement('div');
             notification.style.cssText = `
                position: fixed;
                top: 80px;
                left: 50%;
                transform: translateX(-50%);
                background: var(--primary);
                color: white;
                padding: 14px 28px;
                border-radius: 10px;
                font-weight: 700;
                z-index: 10000;
                box-shadow: 0 6px 28px var(--shadow-lg);
                animation: slideDown 0.4s ease;
                font-size: 14px;
            `;
             notification.innerHTML = '<i class="fas fa-check-circle" style="margin-left: 8px;"></i> تم حفظ الإعدادات بنجاح!';
             document.body.appendChild(notification);

             setTimeout(() => {
                 notification.remove();
             }, 3000);
         }

         function resetSettings() {
             if (confirm('هل أنت متأكد من إعادة تعيين جميع الإعدادات إلى الوضع الافتراضي؟')) {
                 localStorage.removeItem('dashboardTheme');
                 localStorage.removeItem('dashboardColor');
                 localStorage.removeItem('dashboardSidebarMode');
                 localStorage.removeItem('dashboardSidebarSize');
                 localStorage.removeItem('dashboardNavbarSize');
                 localStorage.removeItem('dashboardFontSize');
                 location.reload();
             }
         }

         // =============== SETTINGS PANEL ===============
         function toggleSettings() {
             const panel = document.getElementById('settingsPanel');
             const overlay = document.getElementById('settingsOverlay');

             if (panel.classList.contains('show')) {
                 closeSettings();
             } else {
                 openSettings();
             }
         }

         function openSettings() {
             document.getElementById('settingsPanel').classList.add('show');
             document.getElementById('settingsOverlay').classList.add('show');
             document.body.style.overflow = 'hidden';
         }

         function closeSettings() {
             document.getElementById('settingsPanel').classList.remove('show');
             document.getElementById('settingsOverlay').classList.remove('show');
             document.body.style.overflow = '';
         }

         // =============== SIDEBAR ===============
         function toggleDropdown(event, element) {
             event.preventDefault();
             const parent = element.parentElement;
             const dropdown = parent.querySelector('.dropdown-menu-sidebar');

             // Close other dropdowns
             document.querySelectorAll('.dropdown-menu-sidebar.show').forEach(d => {
                 if (d !== dropdown) {
                     d.classList.remove('show');
                     d.parentElement.querySelector('.has-dropdown').classList.remove('active');
                 }
             });

             dropdown.classList.toggle('show');
             element.classList.toggle('active');
         }

         function toggleSidebar() {
             document.getElementById('sidebar').classList.toggle('show');
         }

         // Close sidebar when clicking outside (Mobile)
         document.addEventListener('click', function(event) {
             const sidebar = document.getElementById('sidebar');
             const toggler = document.querySelector('.navbar-toggler');

             if (window.innerWidth <= 768) {
                 if (!sidebar.contains(event.target) && !toggler.contains(event.target)) {
                     sidebar.classList.remove('show');
                 }
             }
         });

         // =============== CHARTS ===============
         let salesChart, topProductsChart;

         function getChartColors() {
             const computedStyle = getComputedStyle(document.documentElement);
             const primary = computedStyle.getPropertyValue('--primary').trim();
             const theme = document.documentElement.getAttribute('data-theme');
             const textColor = theme === 'dark' ? '#F1F5F9' : '#1E293B';
             const gridColor = theme === 'dark' ? '#334155' : '#E2E8F0';

             return {
                 primary
                 , textColor
                 , gridColor
             };
         }

         function initCharts() {
             const {
                 primary
                 , textColor
                 , gridColor
             } = getChartColors();

             // Sales Chart
             const salesOptions = {
                 series: [{
                     name: 'المبيعات'
                     , data: [45000, 52000, 48000, 65000, 72000, 68000, 85000]
                 }]
                 , chart: {
                     type: 'area'
                     , height: 320
                     , fontFamily: 'Cairo, sans-serif'
                     , toolbar: {
                         show: false
                     }
                     , zoom: {
                         enabled: false
                     }
                 }
                 , dataLabels: {
                     enabled: false
                 }
                 , stroke: {
                     curve: 'smooth'
                     , width: 2.5
                 }
                 , colors: [primary]
                 , fill: {
                     type: 'gradient'
                     , gradient: {
                         shadeIntensity: 1
                         , opacityFrom: 0.5
                         , opacityTo: 0.1
                         , stops: [0, 90, 100]
                     }
                 }
                 , xaxis: {
                     categories: ['السبت', 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة']
                     , labels: {
                         style: {
                             colors: textColor
                             , fontSize: '12px'
                             , fontWeight: 600
                         }
                     }
                 }
                 , yaxis: {
                     labels: {
                         formatter: function(value) {
                             return value.toLocaleString() + ' ر.س';
                         }
                         , style: {
                             colors: textColor
                             , fontSize: '12px'
                             , fontWeight: 600
                         }
                     }
                 }
                 , grid: {
                     borderColor: gridColor
                     , strokeDashArray: 5
                 }
                 , tooltip: {
                     y: {
                         formatter: function(value) {
                             return value.toLocaleString() + ' ر.س';
                         }
                     }
                     , style: {
                         fontSize: '13px'
                     }
                     , theme: document.documentElement.getAttribute('data-theme')
                 }
             };

             salesChart = new ApexCharts(document.querySelector("#salesChart"), salesOptions);
             salesChart.render();

             // Top Products Chart
             const topProductsOptions = {
                 series: [245, 198, 156, 134, 98]
                 , chart: {
                     type: 'donut'
                     , height: 280
                     , fontFamily: 'Cairo, sans-serif'
                 }
                 , labels: ['قميص رجالي', 'حذاء رياضي', 'ساعة ذكية', 'حقيبة', 'نظارة']
                 , colors: ['#3B82F6', '#10B981', '#F97316', '#8B5CF6', '#EF4444']
                 , legend: {
                     position: 'bottom'
                     , fontSize: '12px'
                     , fontWeight: 600
                     , labels: {
                         colors: textColor
                     }
                 }
                 , plotOptions: {
                     pie: {
                         donut: {
                             size: '68%'
                             , labels: {
                                 show: true
                                 , total: {
                                     show: true
                                     , label: 'إجمالي المبيعات'
                                     , fontSize: '13px'
                                     , fontWeight: 600
                                     , color: textColor
                                     , formatter: function(w) {
                                         return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                     }
                                 }
                                 , value: {
                                     color: textColor
                                     , fontSize: '20px'
                                     , fontWeight: 700
                                 }
                             }
                         }
                     }
                 }
                 , dataLabels: {
                     enabled: false
                 }
                 , theme: {
                     mode: document.documentElement.getAttribute('data-theme')
                 }
             };

             topProductsChart = new ApexCharts(document.querySelector("#topProductsChart"), topProductsOptions);
             topProductsChart.render();
         }

         function updateChartTheme() {
             const {
                 primary
                 , textColor
                 , gridColor
             } = getChartColors();
             const theme = document.documentElement.getAttribute('data-theme');

             const chartOptions = {
                 colors: [primary]
                 , xaxis: {
                     labels: {
                         style: {
                             colors: textColor
                         }
                     }
                 }
                 , yaxis: {
                     labels: {
                         style: {
                             colors: textColor
                         }
                     }
                 }
                 , grid: {
                     borderColor: gridColor
                 }
                 , tooltip: {
                     theme: theme
                 }
             };

             if (salesChart) salesChart.updateOptions(chartOptions);
             if (topProductsChart) topProductsChart.updateOptions({
                 legend: {
                     labels: {
                         colors: textColor
                     }
                 }
                 , plotOptions: {
                     pie: {
                         donut: {
                             labels: {
                                 total: {
                                     color: textColor
                                 }
                                 , value: {
                                     color: textColor
                                 }
                             }
                         }
                     }
                 }
                 , theme: {
                     mode: theme
                 }
             });
         }

         function updateChart(days) {
             let data;
             if (days === '7') {
                 data = [45000, 52000, 48000, 65000, 72000, 68000, 85000];
             } else if (days === '30') {
                 data = [42000, 48000, 50000, 55000, 60000, 58000, 65000];
             } else {
                 data = [38000, 42000, 45000, 48000, 52000, 54000, 58000];
             }

             salesChart.updateSeries([{
                 name: 'المبيعات'
                 , data: data
             }]);
         }

         // =============== INITIALIZE ===============
         document.addEventListener('DOMContentLoaded', function() {
             loadSettings();
             initCharts();
         });

         // Add animation for slideDown
         const style = document.createElement('style');
         style.textContent = `
            @keyframes slideDown {
                from {
                    transform: translate(-50%, -100%);
                    opacity: 0;
                }
                to {
                    transform: translate(-50%, 0);
                    opacity: 1;
                }
            }
        `;
         document.head.appendChild(style);

     </script>
