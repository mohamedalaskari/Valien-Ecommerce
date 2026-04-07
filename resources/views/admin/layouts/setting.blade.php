<!-- Settings Overlay -->
    <div class="settings-overlay" id="settingsOverlay" onclick="closeSettings()"></div>

    <!-- Settings Panel -->
    <div class="settings-panel" id="settingsPanel">
        <div class="settings-header">
            <h3>
                <i class="fas fa-palette"></i>
                تخصيص المظهر
            </h3>
            <button class="btn-close-settings" onclick="closeSettings()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="settings-body">
            <!-- Theme Mode -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-moon"></i>
                    وضع المظهر
                </label>
                <p class="setting-description">اختر بين الوضع الفاتح والداكن لراحة عينيك</p>
                <div class="toggle-switch">
                    <span class="toggle-label">
                        <i class="fas fa-moon"></i>
                        الوضع الداكن
                    </span>
                    <label class="switch">
                        <input type="checkbox" id="darkModeToggle" onchange="toggleTheme()">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- Theme Color -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-palette"></i>
                    اللون الرئيسي
                </label>
                <p class="setting-description">اختر اللون المناسب لعلامتك التجارية</p>
                <div class="color-options">
                    <div class="color-option active" data-color="blue" onclick="changeThemeColor('blue')">
                        <div class="color-preview" style="background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);"></div>
                        <div class="color-name">أزرق</div>
                    </div>
                    <div class="color-option" data-color="green" onclick="changeThemeColor('green')">
                        <div class="color-preview" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);"></div>
                        <div class="color-name">أخضر</div>
                    </div>
                    <div class="color-option" data-color="purple" onclick="changeThemeColor('purple')">
                        <div class="color-preview" style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);"></div>
                        <div class="color-name">بنفسجي</div>
                    </div>
                    <div class="color-option" data-color="orange" onclick="changeThemeColor('orange')">
                        <div class="color-preview" style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);"></div>
                        <div class="color-name">برتقالي</div>
                    </div>
                    <div class="color-option" data-color="red" onclick="changeThemeColor('red')">
                        <div class="color-preview" style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);"></div>
                        <div class="color-name">أحمر</div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Mode -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-bars"></i>
                    وضع القائمة الجانبية
                </label>
                <p class="setting-description">اختر كيف تريد عرض القائمة الجانبية</p>
                <div class="size-options">
                    <div class="size-option active" data-mode="normal" onclick="changeSidebarMode('normal')">
                        <i class="fas fa-grip-vertical"></i>
                        عادي
                    </div>
                    <div class="size-option" data-mode="compact" onclick="changeSidebarMode('compact')">
                        <i class="fas fa-compress-alt"></i>
                        مضغوط
                    </div>
                    <div class="size-option" data-mode="hover" onclick="changeSidebarMode('hover')">
                        <i class="fas fa-hand-pointer"></i>
                        توسع بالمرور
                    </div>
                </div>
            </div>

            <!-- Sidebar Size -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-arrows-alt-h"></i>
                    عرض القائمة الجانبية
                </label>
                <p class="setting-description">اختر عرض القائمة الجانبية (يعمل فقط في الوضع العادي)</p>
                <div class="size-options">
                    <div class="size-option active" data-size="normal" onclick="changeSidebarSize('normal')">
                        <i class="fas fa-arrows-alt-h"></i>
                        عادي
                    </div>
                    <div class="size-option" data-size="wide" onclick="changeSidebarSize('wide')">
                        <i class="fas fa-expand-alt"></i>
                        واسع
                    </div>
                </div>
            </div>

            <!-- Navbar Size -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-window-maximize"></i>
                    حجم شريط التنقل
                </label>
                <p class="setting-description">اختر ارتفاع شريط التنقل العلوي</p>
                <div class="size-options">
                    <div class="size-option active" data-navbar="normal" onclick="changeNavbarSize('normal')">
                        <i class="fas fa-minus"></i>
                        عادي
                    </div>
                    <div class="size-option" data-navbar="large" onclick="changeNavbarSize('large')">
                        <i class="fas fa-plus"></i>
                        كبير
                    </div>
                </div>
            </div>

            <!-- Font Size -->
            <div class="setting-group">
                <label class="setting-label">
                    <i class="fas fa-font"></i>
                    حجم الخط
                </label>
                <p class="setting-description">اختر حجم الخط المناسب لراحتك</p>
                <div class="size-options">
                    <div class="size-option" data-font="small" onclick="changeFontSize('small')">
                        <span style="font-size: 12px;">Aa</span>
                        صغير
                    </div>
                    <div class="size-option active" data-font="medium" onclick="changeFontSize('medium')">
                        <span style="font-size: 14px;">Aa</span>
                        متوسط
                    </div>
                    <div class="size-option" data-font="large" onclick="changeFontSize('large')">
                        <span style="font-size: 16px;">Aa</span>
                        كبير
                    </div>
                </div>
            </div>
        </div>

        <div class="settings-footer">
            <button class="btn-primary" onclick="saveSettings()">
                <i class="fas fa-save"></i> حفظ
            </button>
            <button class="btn-secondary" onclick="resetSettings()">
                <i class="fas fa-redo"></i> إعادة تعيين
            </button>
        </div>
    </div>

    <!-- Settings Trigger Button -->
    <button class="settings-trigger" onclick="toggleSettings()">
        <i class="fas fa-cog"></i>
    </button>