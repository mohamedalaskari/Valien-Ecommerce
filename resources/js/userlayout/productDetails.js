document.addEventListener('DOMContentLoaded', function() {
    // Image gallery switching
    const mainImg = document.getElementById('mainImage');
    const thumbs = document.querySelectorAll('.thumb-box');
    const images = [
        'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=800',
        'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=800',
        'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=800',
        'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=800'
    ];

    thumbs.forEach((thumb, idx) => {
        thumb.addEventListener('click', function() {
            thumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const index = this.dataset.index;
            if (index && images[index]) {
                mainImg.src = images[index];
            }
        });
    });

    // Color selection
    const colors = document.querySelectorAll('.color-circle');
    colors.forEach(color => {
        color.addEventListener('click', function() {
            colors.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Quantity controls
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const qtyDisplay = document.getElementById('qtyDisplay');
    
    let quantity = 1;

    if (qtyMinus && qtyPlus && qtyDisplay) {
        qtyMinus.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                qtyDisplay.textContent = quantity;
            }
        });

        qtyPlus.addEventListener('click', () => {
            quantity++;
            qtyDisplay.textContent = quantity;
        });
    }

    // Tabs functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Remove active from all buttons and panels
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));
            
            // Add active to clicked button and corresponding panel
            this.classList.add('active');
            const targetPanel = document.getElementById('tab-' + targetTab);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });
});

// Bookmark toggle
document.querySelectorAll('.review-bookmark').forEach(bookmark => {
    bookmark.addEventListener('click', function() {
        this.classList.toggle('highlighted');
    });
});

// Sort dropdown change
const sortDropdown = document.querySelector('.sort-dropdown');
if (sortDropdown) {
    sortDropdown.addEventListener('change', function() {
        console.log('Sort by:', this.value);
        // هنا تقدر تعمل AJAX request للـ backend
    });
}
