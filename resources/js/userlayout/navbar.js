document.addEventListener('DOMContentLoaded', function() {
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationPopup = document.getElementById('notificationPopup');
    const badge = document.querySelector('.badge');
    const markReadBtn = document.querySelector('.mark-read');

    // تأكد إن العناصر موجودة قبل الاستخدام
    if (!notificationBtn || !notificationPopup) {
        console.warn('Notification elements not found');
        return;
    }

    // Toggle popup
    notificationBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationPopup.classList.toggle('show');
    });

    // Close popup when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationPopup.contains(e.target) && !notificationBtn.contains(e.target)) {
            notificationPopup.classList.remove('show');
        }
    });

    // Mark all as read
    if (markReadBtn) {
        markReadBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.notification-item.unread').forEach(item => {
                item.classList.remove('unread');
            });

            if (badge) {
                badge.textContent = '0';
                badge.style.display = 'none'; // إخفاء البادج لو صفر
            }
        });
    }

    // Click notification item
    document.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.remove('unread');

            // Update badge count
            const unreadCount = document.querySelectorAll('.notification-item.unread').length;
            if (badge) {
                if (unreadCount > 0) {
                    badge.textContent = unreadCount;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }
        });
    });

    // Close popup with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && notificationPopup.classList.contains('show')) {
            notificationPopup.classList.remove('show');
        }
    });

    // Animation on popup show
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class' && notificationPopup.classList.contains('show')) {
                // إضافة animation
                notificationPopup.style.animation = 'slideDown 0.2s ease-out';
            }
        });
    });

    observer.observe(notificationPopup, { attributes: true });
});
