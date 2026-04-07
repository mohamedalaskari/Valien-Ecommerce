<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العناوين - Delivery Address</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            direction: rtl;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            min-height: 100vh;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #e0e0e0;
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            padding: 4px;
            color: #333;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .country-selector {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            background: #f9f9f9;
            cursor: pointer;
            font-size: 14px;
        }

        .content {
            padding: 20px;
            padding-bottom: 90px;
        }

        .search-box {
            position: relative;
            margin-bottom: 16px;
        }

        .search-input {
            width: 100%;
            padding: 12px 40px 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            background: #fafafa;
        }

        .search-input:focus {
            outline: none;
            border-color: #2962ff;
            background: white;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }

        .autocomplete-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e0e0e0;
            border-top: none;
            border-radius: 0 0 8px 8px;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .autocomplete-dropdown.active {
            display: block;
        }

        .autocomplete-item {
            padding: 12px 16px;
            cursor: pointer;
            border-bottom: 1px solid #f5f5f5;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .autocomplete-item:hover {
            background: #f9f9f9;
        }

        .autocomplete-icon {
            font-size: 18px;
            color: #666;
        }

        .autocomplete-text {
            flex: 1;
        }

        .autocomplete-main {
            font-size: 14px;
            color: #333;
            margin-bottom: 2px;
        }

        .autocomplete-secondary {
            font-size: 12px;
            color: #999;
        }

        .add-address-btn {
            width: 100%;
            padding: 14px;
            background: white;
            border: 2px dashed #2962ff;
            border-radius: 8px;
            color: #2962ff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 24px;
            transition: all 0.2s;
        }

        .add-address-btn:hover {
            background: #f0f4ff;
        }

        .section-header {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .address-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: all 0.2s;
            position: relative;
            cursor: pointer;
        }

        .address-card:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .address-card.default {
            border-color: #2962ff;
            background: #f8fbff;
        }

        .address-card.selected {
            border-color: #0f6fff;
            box-shadow: 0 0 0 1px rgba(15, 111, 255, 0.3);
        }

        .default-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #2962ff;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .address-icon {
            width: 40px;
            height: 40px;
            background: #f0f4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .address-details {
            flex: 1;
        }

        .address-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .address-text {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .address-meta {
            font-size: 13px;
            color: #999;
        }

        .address-actions {
            display: flex;
            gap: 4px;
        }

        .action-btn {
            background: none;
            border: none;
            padding: 8px;
            cursor: pointer;
            color: #666;
            font-size: 18px;
            border-radius: 6px;
        }

        .action-btn:hover {
            background: #f5f5f5;
        }

        .section-footer {
            position: fixed;
            bottom: 0;
            right: 0;
            left: 0;
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 10px 20px 16px;
        }

        .confirm-address-btn {
            width: 100%;
            padding: 12px;
            border-radius: 999px;
            border: none;
            background: #0f6fff;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .confirm-address-btn:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
        }

        .modal.active {
            display: block;
        }

        .modal-content {
            background: white;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e0e0e0;
            background: white;
            position: relative;
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            text-align: center;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #666;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            padding: 0;
            line-height: 1;
        }

        .modal-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .map-section {
            flex: 1;
            position: relative;
            background: #e0e0e0;
            min-height: 300px;
        }

        .map-search-box {
            position: absolute;
            top: 16px;
            left: 16px;
            right: 16px;
            z-index: 1000;
        }

        .map-search {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            background: white;
        }

        .map-search:focus {
            outline: none;
            box-shadow: 0 2px 12px rgba(41, 98, 255, 0.4);
        }

        #map {
            width: 100%;
            height: 100%;
        }

        .location-controls {
            position: absolute;
            bottom: 20px;
            left: 16px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .map-control-btn {
            width: 44px;
            height: 44px;
            background: white;
            border: none;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            font-size: 20px;
        }

        .map-control-btn:active {
            transform: scale(0.95);
        }

        .center-marker {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -100%);
            z-index: 999;
            font-size: 40px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
            pointer-events: none;
        }

        .map-dropdown {
            position: absolute;
            top: 64px;
            left: 16px;
            right: 16px;
            background: white;
            border-radius: 10px;
            max-height: 250px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            display: none;
        }

        .map-dropdown.active {
            display: block;
        }

        .map-dropdown-item {
            padding: 12px 16px;
            cursor: pointer;
            border-bottom: 1px solid #f5f5f5;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .map-dropdown-item:hover {
            background: #f9f9f9;
        }

        .form-section {
            background: white;
            padding: 20px;
            max-height: 40vh;
            overflow-y: auto;
            flex-shrink: 0;
        }

        .location-info {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e0e0e0;
        }

        .location-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .location-address {
            font-size: 13px;
            color: #666;
            line-height: 1.4;
        }

        .address-form {
            display: grid;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 13px;
            color: #666;
            font-weight: 500;
        }

        .form-input {
            padding: 11px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-input:focus {
            outline: none;
            border-color: #2962ff;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-group label {
            font-size: 14px;
            color: #333;
            cursor: pointer;
        }

        .confirm-btn {
            width: 100%;
            padding: 14px;
            background: #2962ff;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
        }

        .confirm-btn:hover {
            background: #1e4fd6;
        }

        .confirm-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .toast {
            position: fixed;
            top: 80px;
            right: 20px;
            background: #4caf50;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 20000;
            animation: slideIn 0.3s ease;
            font-size: 14px;
        }

        .toast.error {
            background: #f44336;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #999;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        @media (min-width: 768px) {
            .modal-content {
                max-width: 600px;
                max-height: 90vh;
                border-radius: 16px;
                margin: 5vh auto;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-right">
                <button class="back-btn" onclick="history.back()">←</button>
                <h1 class="header-title">التوصيل إلى</h1>
            </div>
            <div class="country-selector">
                <span>🇪🇬</span>
                <span>مصر</span>
            </div>
        </div>

        <div class="content">
            <div class="search-box">
                <input type="text" class="search-input" id="mainSearch" placeholder="ابحث عن المبنى، المنطقة...">
                <span class="search-icon">🔍</span>
                <div class="autocomplete-dropdown" id="autocompleteDropdown"></div>
            </div>

            <button class="add-address-btn" id="addAddressBtn">
                <span style="font-size: 20px;">+</span>
                إضافة عنوان جديد
            </button>

            <div class="section-header">العناوين المحفوظة</div>
            <div id="addressList">
                <div class="loading">جاري التحميل...</div>
            </div>
        </div>

        <div class="section-footer">
            <button class="confirm-address-btn" id="goToCheckoutBtn" disabled>
                تأكيد العنوان والمتابعة للدفع
            </button>
        </div>
    </div>

    <div class="modal" id="addressModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">إضافة عنوان جديد</h2>
                <button class="close-btn" onclick="closeModal()">×</button>
            </div>

            <div class="modal-body">
                <div class="map-section">
                    <div class="map-search-box">
                        <input type="text" id="mapSearch" class="map-search" placeholder="ابحث عن موقعك...">
                        <div class="map-dropdown" id="mapDropdown"></div>
                    </div>

                    <div class="location-controls">
                        <button class="map-control-btn" onclick="useCurrentLocation()" title="موقعي الحالي">📍</button>
                    </div>

                    <div id="map"></div>
                    <div class="center-marker">📍</div>
                </div>

                <div class="form-section">
                    <div class="location-info">
                        <div class="location-title" id="locationTitle">اختر موقعك</div>
                        <div class="location-address" id="locationAddress">حرك الخريطة لتحديد الموقع بدقة</div>
                    </div>

                    <form class="address-form" id="addressForm">
                        <div class="form-group">
                            <label class="form-label">عنوان الموقع *</label>
                            <input type="text" class="form-input" name="title" placeholder="مثال: المنزل، العمل"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">العنوان الكامل</label>
                            <input type="text" class="form-input" name="full_address" id="fullAddress"
                                placeholder="سيتم ملؤه تلقائياً" readonly style="background: #f9f9f9;">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">الطابق</label>
                                <input type="text" class="form-input" name="floor" placeholder="رقم الطابق">
                            </div>
                            <div class="form-group">
                                <label class="form-label">رقم الشقة</label>
                                <input type="text" class="form-input" name="apartment" placeholder="رقم الشقة">
                            </div>
                        </div>

                        <input type="hidden" name="building" id="hiddenBuilding">
                        <input type="hidden" name="street" id="hiddenStreet">
                        <input type="hidden" name="region" id="hiddenRegion">
                        <input type="hidden" name="city" id="hiddenCity">
                        <input type="hidden" name="country" id="hiddenCountry">

                        <div class="checkbox-group">
                            <input type="checkbox" id="isDefault" name="is_default">
                            <label for="isDefault">تعيين كعنوان افتراضي</label>
                        </div>

                        <button type="submit" class="confirm-btn" id="confirmBtn">حفظ العنوان</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const CSRF_TOKEN = '{{ csrf_token() }}';
        let map, currentAddressData = {},
            mapInitialized = false,
            searchTimeout = null;
        let selectedAddressId = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadAddresses();
            setupEventListeners();
        });

        function setupEventListeners() {
            document.getElementById('mainSearch').addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                if (query.length < 3) {
                    document.getElementById('autocompleteDropdown').classList.remove('active');
                    return;
                }
                searchTimeout = setTimeout(() => searchPlaces(query), 500);
            });

            document.getElementById('addressForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                await saveAddress();
            });

            document.getElementById('addAddressBtn').addEventListener('click', openAddressModal);
            document.getElementById('addressModal').addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });

            document.getElementById('mapSearch').addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                if (query.length < 3) {
                    document.getElementById('mapDropdown').classList.remove('active');
                    return;
                }
                searchTimeout = setTimeout(() => searchMapPlaces(query), 500);
            });

            document.getElementById('goToCheckoutBtn').addEventListener('click', function() {
                if (!selectedAddressId) return;
                window.location.href = `/checkout?address_id=${selectedAddressId}`;

            });
        }

        function initMap() {
            if (mapInitialized) return;

            map = L.map('map', {
                center: [30.0444, 31.2357],
                zoom: 13,
                zoomControl: false
            });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap',
                maxZoom: 19
            }).addTo(map);

            map.on('moveend', function() {
                const center = map.getCenter();
                updateLocationInfo(center.lat, center.lng);
            });

            mapInitialized = true;
            setTimeout(() => {
                map.invalidateSize();
                tryUseCurrentLocation();
            }, 200);
        }

        function tryUseCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        if (map) map.setView([position.coords.latitude, position.coords.longitude], 15);
                    },
                    () => {}, {
                        timeout: 5000
                    }
                );
            }
        }

        async function searchPlaces(query) {
            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=eg&limit=5`
                    );
                const results = await response.json();
                displayPredictions(results);
            } catch (error) {
                console.error(error);
            }
        }

        async function searchMapPlaces(query) {
            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=eg&limit=5`
                    );
                const results = await response.json();
                displayMapPredictions(results);
            } catch (error) {
                console.error(error);
            }
        }

        function displayPredictions(results) {
            const dropdown = document.getElementById('autocompleteDropdown');
            if (!results || results.length === 0) {
                dropdown.classList.remove('active');
                return;
            }

            dropdown.innerHTML = results.map(r => `
            <div class="autocomplete-item" data-lat="${r.lat}" data-lon="${r.lon}">
                <span class="autocomplete-icon">📍</span>
                <div class="autocomplete-text">
                    <div class="autocomplete-main">${escapeHtml(r.display_name.split(',')[0])}</div>
                    <div class="autocomplete-secondary">${escapeHtml(r.display_name.split(',').slice(1).join(','))}</div>
                </div>
            </div>
        `).join('');

            dropdown.querySelectorAll('.autocomplete-item').forEach(item => {
                item.addEventListener('click', function() {
                    openAddressModal();
                    setTimeout(() => {
                        if (map) map.setView([parseFloat(this.dataset.lat), parseFloat(this.dataset
                            .lon)], 17);
                    }, 300);
                    dropdown.classList.remove('active');
                });
            });

            dropdown.classList.add('active');
        }

        function displayMapPredictions(results) {
            const dropdown = document.getElementById('mapDropdown');
            if (!results || results.length === 0) {
                dropdown.classList.remove('active');
                return;
            }

            dropdown.innerHTML = results.map(r => `
            <div class="map-dropdown-item" data-lat="${r.lat}" data-lon="${r.lon}">
                <span style="font-size:18px">📍</span>
                <div style="flex:1">
                    <div style="font-size:14px;color:#333">${escapeHtml(r.display_name.split(',')[0])}</div>
                    <div style="font-size:12px;color:#999">${escapeHtml(r.display_name.split(',').slice(1).join(','))}</div>
                </div>
            </div>
        `).join('');

            dropdown.querySelectorAll('.map-dropdown-item').forEach(item => {
                item.addEventListener('click', function() {
                    if (map) map.setView([parseFloat(this.dataset.lat), parseFloat(this.dataset.lon)], 17);
                    dropdown.classList.remove('active');
                });
            });

            dropdown.classList.add('active');
        }

        async function loadAddresses() {
            try {
                const response = await fetch('/addresses', {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();
                displayAddresses(data.addresses || []);
            } catch {
                document.getElementById('addressList').innerHTML =
                    '<div class="empty-state"><div class="empty-state-icon">📍</div><div>لا توجد عناوين</div></div>';
                document.getElementById('goToCheckoutBtn').disabled = true;
            }
        }

        function displayAddresses(list) {
            const el = document.getElementById('addressList');
            const btn = document.getElementById('goToCheckoutBtn');

            if (list.length === 0) {
                el.innerHTML =
                    '<div class="empty-state"><div class="empty-state-icon">📍</div><div>لا توجد عناوين محفوظة</div></div>';
                btn.disabled = true;
                selectedAddressId = null;
                return;
            }

            el.innerHTML = list.map(a => `
            <div class="address-card ${a.is_default ? 'default' : ''}" data-id="${a.id}">
                ${a.is_default ? '<div class="default-badge">افتراضي</div>' : ''}
                <div class="address-icon">${getIcon(a.title)}</div>
                <div class="address-details">
                    <div class="address-title">${escapeHtml(a.title)}</div>
                    <div class="address-text">
                        ${escapeHtml([a.street, a.region, a.city].filter(Boolean).join(' - ') || 'مصر')}
                    </div>
                    <div class="address-meta">
                        ${escapeHtml([
                            a.building && 'مبنى ' + a.building,
                            a.floor && 'الطابق ' + a.floor,
                            a.apartment && 'شقة ' + a.apartment
                        ].filter(Boolean).join(' - ') || 'تفاصيل إضافية')}
                    </div>
                </div>
                <div class="address-actions">
                    ${!a.is_default ? `<button class="action-btn" onclick="event.stopPropagation(); setDefaultAddress(${a.id})">⭐</button>` : ''}
                    <button class="action-btn" onclick="event.stopPropagation(); deleteAddress(${a.id})">🗑️</button>
                </div>
            </div>
        `).join('');

            el.querySelectorAll('.address-card').forEach(card => {
                card.addEventListener('click', function() {
                    el.querySelectorAll('.address-card').forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedAddressId = this.dataset.id;
                    btn.disabled = false;
                });
            });

            const defaultCard = el.querySelector('.address-card.default');
            if (defaultCard) {
                defaultCard.click();
            } else {
                btn.disabled = true;
                selectedAddressId = null;
            }
        }

        function getIcon(title) {
            const t = (title || '').toLowerCase();
            if (t.includes('منزل') || t.includes('home')) return '🏠';
            if (t.includes('عمل') || t.includes('work')) return '💼';
            return '📍';
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function openAddressModal() {
            document.getElementById('addressModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            if (!mapInitialized) {
                setTimeout(initMap, 100);
            } else if (map) {
                setTimeout(() => map.invalidateSize(), 100);
            }
        }

        function closeModal() {
            document.getElementById('addressModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('addressForm').reset();
            document.getElementById('fullAddress').value = '';
            document.getElementById('hiddenBuilding').value = '';
            document.getElementById('hiddenStreet').value = '';
            document.getElementById('hiddenRegion').value = '';
            document.getElementById('hiddenCity').value = '';
            document.getElementById('hiddenCountry').value = '';
        }

        function useCurrentLocation() {
            if (!navigator.geolocation) {
                showToast('المتصفح لا يدعم تحديد الموقع', true);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    if (map) {
                        map.setView([position.coords.latitude, position.coords.longitude], 17);
                        showToast('تم تحديد موقعك');
                    }
                },
                () => showToast('فشل تحديد الموقع. استخدم البحث', true), {
                    enableHighAccuracy: true,
                    timeout: 10000
                }
            );
        }

        async function updateLocationInfo(lat, lng) {
            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`
                );
                const result = await response.json();

                if (result) {
                    const addr = result.address || {};

                    const building =
                        addr.house_number ||
                        addr.building ||
                        addr.public_building ||
                        '';

                    const street =
                        addr.road ||
                        addr.street ||
                        addr.street_name ||
                        '';

                    const region =
                        addr.suburb ||
                        addr.neighbourhood ||
                        addr.residential ||
                        addr.city_district ||
                        addr.quarter ||
                        '';

                    const city =
                        addr.city ||
                        addr.town ||
                        addr.village ||
                        addr.state_district ||
                        addr.county ||
                        '';

                    const country = addr.country || 'Egypt';

                    currentAddressData = {
                        lat,
                        lng,
                        building,
                        street,
                        region,
                        city,
                        country
                    };

                    const fullAddressParts = [
                        building ? `مبنى ${building}` : '',
                        street,
                        region,
                        city,
                        country
                    ].filter(Boolean);

                    const fullAddressText = fullAddressParts.join(', ');

                    document.getElementById('locationTitle').textContent =
                        region || city || 'الموقع المحدد';

                    document.getElementById('locationAddress').textContent =
                        result.display_name || fullAddressText;

                    document.getElementById('fullAddress').value = fullAddressText;

                    document.getElementById('hiddenBuilding').value = building;
                    document.getElementById('hiddenStreet').value = street;
                    document.getElementById('hiddenRegion').value = region;
                    document.getElementById('hiddenCity').value = city;
                    document.getElementById('hiddenCountry').value = country;
                }
            } catch (error) {
                console.error(error);
            }
        }

        async function saveAddress() {
            const form = document.getElementById('addressForm');
            const formData = new FormData(form);

            const data = {
                title: formData.get('title'),
                building: document.getElementById('hiddenBuilding').value,
                floor: formData.get('floor') || '',
                apartment: formData.get('apartment') || '',
                street: document.getElementById('hiddenStreet').value,
                region: document.getElementById('hiddenRegion').value,
                city: document.getElementById('hiddenCity').value,
                country: document.getElementById('hiddenCountry').value || 'Egypt',
                lat: currentAddressData.lat || 30.0444,
                lng: currentAddressData.lng || 31.2357,
                is_default: formData.get('is_default') ? true : false
            };

            const btn = document.getElementById('confirmBtn');
            btn.disabled = true;
            btn.textContent = 'جاري الحفظ...';

            try {
                const response = await fetch('/addresses', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                if (response.ok) {
                    showToast('تم حفظ العنوان بنجاح');
                    closeModal();
                    await loadAddresses();
                } else {
                    showToast(result.message || 'حدث خطأ', true);
                }
            } catch {
                showToast('حدث خطأ في الاتصال', true);
            } finally {
                btn.disabled = false;
                btn.textContent = 'حفظ العنوان';
            }
        }

        async function setDefaultAddress(id) {
            try {
                const response = await fetch(`/addresses/${id}/set-default`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (response.ok) {
                    showToast('تم تعيين العنوان كافتراضي');
                    await loadAddresses();
                }
            } catch {
                showToast('حدث خطأ', true);
            }
        }

        async function deleteAddress(id) {
            if (!confirm('هل أنت متأكد من حذف هذا العنوان؟')) return;
            try {
                const response = await fetch(`/addresses/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (response.ok) {
                    showToast('تم حذف العنوان');
                    await loadAddresses();
                }
            } catch {
                showToast('حدث خطأ', true);
            }
        }

        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = `toast ${isError ? 'error' : ''}`;
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    </script>

</body>

</html>
