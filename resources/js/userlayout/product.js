
    // Price Range Slider
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    const minHandle = document.getElementById('minHandle');
    const maxHandle = document.getElementById('maxHandle');
    const sliderRange = document.getElementById('sliderRange');
    const sliderTrack = sliderRange.parentElement;

    const MIN = 0;
    const MAX = 100000; // زوّد المدى هنا براحتك

    function clamp(value, min, max) {
        return Math.min(Math.max(value, min), max);
    }

    function updateSlider() {
        let minVal = parseInt(minPrice.value || MIN, 10);
        let maxVal = parseInt(maxPrice.value || MAX, 10);

        minVal = clamp(minVal, MIN, MAX);
        maxVal = clamp(maxVal, MIN, MAX);

        if (minVal > maxVal) {
            [minVal, maxVal] = [maxVal, minVal];
        }

        minPrice.value = minVal;
        maxPrice.value = maxVal;

        const minPercent = ((minVal - MIN) / (MAX - MIN)) * 100;
        const maxPercent = ((maxVal - MIN) / (MAX - MIN)) * 100;

        minHandle.style.left = `${minPercent}%`;
        maxHandle.style.left = `${maxPercent}%`;
        sliderRange.style.left = `${minPercent}%`;
        sliderRange.style.width = `${maxPercent - minPercent}%`;
    }

    // Dragging functionality
    let isDragging = false;
    let currentHandle = null;

    function startDrag(handle) {
        isDragging = true;
        currentHandle = handle;
        document.body.style.userSelect = 'none';
    }

    function stopDrag() {
        isDragging = false;
        currentHandle = null;
        document.body.style.userSelect = '';
    }

    function dragFromClientX(clientX) {
        const rect = sliderTrack.getBoundingClientRect();
        const x = Math.max(0, Math.min(clientX - rect.left, rect.width));
        const percent = (x / rect.width) * 100;
        const value = Math.round(MIN + (percent / 100) * (MAX - MIN));

        if (currentHandle === minHandle) {
            const maxVal = parseInt(maxPrice.value || MAX, 10);
            minPrice.value = Math.min(value, maxVal);
        } else {
            const minVal = parseInt(minPrice.value || MIN, 10);
            maxPrice.value = Math.max(value, minVal);
        }

        updateSlider();
    }

    function handleDrag(e) {
        if (!isDragging || !currentHandle) return;
        dragFromClientX(e.clientX);
    }

    function handleTouchDrag(e) {
        if (!isDragging || !currentHandle) return;
        const touch = e.touches[0];
        dragFromClientX(touch.clientX);
    }

    minHandle.addEventListener('mousedown', () => startDrag(minHandle));
    maxHandle.addEventListener('mousedown', () => startDrag(maxHandle));
    minHandle.addEventListener('touchstart', () => startDrag(minHandle));
    maxHandle.addEventListener('touchstart', () => startDrag(maxHandle));

    document.addEventListener('mousemove', handleDrag);
    document.addEventListener('touchmove', handleTouchDrag);
    document.addEventListener('mouseup', stopDrag);
    document.addEventListener('touchend', stopDrag);

    minPrice.addEventListener('input', updateSlider);
    maxPrice.addEventListener('input', updateSlider);

    // Reset Price
    document.getElementById('resetPrice').addEventListener('click', () => {
        minPrice.value = 200;
        maxPrice.value = 800;
        updateSlider();
    });

    // Set Price Button
    document.getElementById('setPriceBtn').addEventListener('click', () => {
        const url = new URL(window.location.href);
        url.searchParams.set('min_price', minPrice.value || '');
        url.searchParams.set('max_price', maxPrice.value || '');
        window.location.href = url.toString();
    });

    // Category tabs
    document.querySelectorAll('.category-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            const category = this.dataset.category || 'all';

            document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const url = new URL(window.location.href);
            url.searchParams.set('category', category);
            window.location.href = url.toString();
        });
    });

    // Filters Toggle - Desktop & Mobile
    const toggleMobileFilters = document.getElementById('toggleMobileFilters');
    const priceFilterSidebar = document.getElementById('priceFilterSidebar');
    const productsContent = document.querySelector('.products-content');
    let filtersVisible = true;

    function toggleFilters() {
        filtersVisible = !filtersVisible;

        if (filtersVisible) {
            priceFilterSidebar.classList.remove('hidden');
            productsContent.classList.remove('filters-hidden');
            toggleMobileFilters.classList.remove('active');
        } else {
            priceFilterSidebar.classList.add('hidden');
            productsContent.classList.add('filters-hidden');
            toggleMobileFilters.classList.add('active');
        }
    }

    if (toggleMobileFilters) {
        toggleMobileFilters.addEventListener('click', toggleFilters);
    }

    // Initialize slider on page load
    updateSlider();
