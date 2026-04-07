<div class="mini-countdown">
    @if($counter)
    <div class="countdown-container">
        @if($counter->discount_price)
        <div class="discount-badge">
            <i class="fas fa-tag"></i>
            وفر {{ number_format($counter->discount_price, 0) }} ج.م
        </div>
        @endif

        <div class="countdown-wrapper" data-end-date="{{ $counter->end_at }}">
            <div class="countdown-grid">
                <div class="time-unit">
                    <span class="time-value days">00</span>
                    <span class="time-label">يوم</span>
                </div>
                <span class="divider">:</span>
                <div class="time-unit">
                    <span class="time-value hours">00</span>
                    <span class="time-label">ساعة</span>
                </div>
                <span class="divider">:</span>
                <div class="time-unit">
                    <span class="time-value minutes">00</span>
                    <span class="time-label">دقيقة</span>
                </div>
                <span class="divider">:</span>
                <div class="time-unit">
                    <span class="time-value seconds">00</span>
                    <span class="time-label">ثانية</span>
                </div>
            </div>
        </div>
    </div>

    <div class="expired-msg" style="display: none;">
        انتهى العرض
    </div>
    @else
    <p class="no-deal">لا توجد عروض</p>
    @endif
</div>

<style>
    .mini-countdown {
        display: inline-block;
        font-family: 'Cairo', sans-serif;
    }

    .countdown-container {
        position: relative;
        display: inline-block;
    }

    /* Badge الخصم */
    .discount-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 3px 12px rgba(40, 167, 69, 0.4);
        z-index: 10;
        white-space: nowrap;
        animation: badgePulse 2s infinite;
    }

    .discount-badge i {
        font-size: 0.7rem;
        margin-left: 4px;
    }

    @keyframes badgePulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    .countdown-wrapper {
        background: #f8f9fa;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        display: inline-block;
    }

    .countdown-grid {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .time-unit {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .time-value {
        font-size: 1.4rem;
        font-weight: 700;
        color: #495057;
        min-width: 32px;
        text-align: center;
        background: white;
        padding: 4px 8px;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .time-label {
        font-size: 0.7rem;
        color: #6c757d;
        font-weight: 500;
    }

    .divider {
        font-size: 1.4rem;
        color: #adb5bd;
        font-weight: 600;
        margin: 0 2px;
    }

    .expired-msg,
    .no-deal {
        color: #6c757d;
        font-size: 0.9rem;
        text-align: center;
        margin: 0;
        padding: 8px;
    }

    /* Compact Version */
    .mini-countdown.compact .countdown-wrapper {
        padding: 8px 12px;
    }

    .mini-countdown.compact .time-value {
        font-size: 1rem;
        min-width: 24px;
        padding: 2px 6px;
    }

    .mini-countdown.compact .time-label {
        font-size: 0.65rem;
    }

    .mini-countdown.compact .divider {
        font-size: 1rem;
    }

    .mini-countdown.compact .discount-badge {
        font-size: 0.7rem;
        padding: 4px 10px;
        top: -8px;
        right: -8px;
    }

    /* Inline Version */
    .mini-countdown.inline .countdown-grid {
        gap: 6px;
    }

    .mini-countdown.inline .time-unit {
        flex-direction: row;
        gap: 4px;
    }

    .mini-countdown.inline .time-label {
        order: -1;
    }
</style>

<script>
    (function() {
        const countdown = document.querySelector('.countdown-wrapper');
        if (!countdown) return;

        const endDate = new Date(countdown.dataset.endDate).getTime();

        function update() {
            const now = new Date().getTime();
            const gap = endDate - now;

            if (gap < 0) {
                countdown.parentElement.style.display = 'none';
                document.querySelector('.expired-msg').style.display = 'block';
                return;
            }

            const days = Math.floor(gap / (1000 * 60 * 60 * 24));
            const hours = Math.floor((gap % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((gap % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((gap % (1000 * 60)) / 1000);

            countdown.querySelector('.days').textContent = String(days).padStart(2, '0');
            countdown.querySelector('.hours').textContent = String(hours).padStart(2, '0');
            countdown.querySelector('.minutes').textContent = String(minutes).padStart(2, '0');
            countdown.querySelector('.seconds').textContent = String(seconds).padStart(2, '0');
        }

        update();
        setInterval(update, 1000);
    })();
</script>
