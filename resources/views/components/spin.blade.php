{{-- resources/views/components/spin-wheel.blade.php --}}

<div class="spin-wheel-container">
    <!-- Confetti Canvas -->
    <canvas id="confetti-canvas"></canvas>

    <div class="spin-header">
        <h2>🎰 عجلة الحظ 🎰</h2>
        <p>اضغط على الزر وجرب حظك!</p>
    </div>

    <div class="spin-section">
        <!-- العجلة مع الإطار -->
        <div class="wheel-frame">
            <!-- السهم الثابت -->
            <div class="pointer-arrow">
                <div class="arrow-shape"></div>
                <div class="arrow-glow"></div>
            </div>

            <div class="wheel-wrapper">
                <canvas id="spinWheel" width="500" height="500"></canvas>

                <!-- زر الدوران -->
                <button id="spinButton" class="spin-button">
                    <div class="button-inner">
                        <i class="fas fa-play"></i>
                        <span>ابدأ</span>
                    </div>
                </button>
            </div>

            <!-- الإطار الخارجي -->
            <div class="outer-ring"></div>
        </div>
    </div>

    <!-- Form مخفي للإرسال -->
    <form id="spinResultForm" action="{{ route('spin.store') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="spin_component_id" id="winner_id">
        <input type="hidden" name="label" id="winner_label">
        <input type="hidden" name="color" id="winner_color">
    </form>
</div>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .spin-wheel-container {
        font-family: 'Cairo', sans-serif;
        padding: 2rem;
        background: radial-gradient(circle at top, #1a1a2e 0%, #0f0f1e 100%);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    /* Confetti Canvas */
    #confetti-canvas {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
    }

    /* Header */
    .spin-header {
        text-align: center;
        margin-bottom: 2rem;
        animation: fadeInDown 1s;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .spin-header h2 {
        font-size: 3rem;
        font-weight: 900;
        background: linear-gradient(135deg, #ffd700, #ffed4e, #ffd700);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
        animation: shimmerText 3s infinite;
    }

    @keyframes shimmerText {
        0%, 100% { filter: brightness(1); }
        50% { filter: brightness(1.3); }
    }

    .spin-header p {
        color: #a0a0a0;
        font-size: 1.2rem;
        margin-top: 0.5rem;
    }

    /* Spin Section */
    .spin-section {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 600px;
    }

    /* Wheel Frame */
    .wheel-frame {
        position: relative;
        width: 550px;
        height: 550px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Outer Ring */
    .outer-ring {
        position: absolute;
        width: 540px;
        height: 540px;
        border-radius: 50%;
        border: 8px solid transparent;
        background: linear-gradient(45deg, #ffd700, #ff6b6b, #4ecdc4, #ffd700) border-box;
        -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: rotateRing 10s linear infinite;
        box-shadow: 0 0 30px rgba(255, 215, 0, 0.5), inset 0 0 30px rgba(255, 215, 0, 0.3);
    }

    @keyframes rotateRing {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* السهم الثابت */
    .pointer-arrow {
        position: absolute;
        top: -40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 100;
        filter: drop-shadow(0 10px 20px rgba(255, 0, 0, 0.5));
    }

    .arrow-shape {
        width: 0;
        height: 0;
        border-left: 30px solid transparent;
        border-right: 30px solid transparent;
        border-top: 60px solid #ff4444;
        position: relative;
        animation: arrowPulse 1.5s ease-in-out infinite;
    }

    .arrow-shape::before {
        content: '';
        position: absolute;
        top: -65px;
        left: -25px;
        width: 50px;
        height: 50px;
        background: #ff4444;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        box-shadow: 0 0 20px rgba(255, 68, 68, 0.8), inset 0 -5px 10px rgba(0, 0, 0, 0.3);
    }

    .arrow-shape::after {
        content: '👇';
        position: absolute;
        top: -55px;
        left: -15px;
        font-size: 30px;
        animation: bounce 1s infinite;
    }

    .arrow-glow {
        position: absolute;
        top: -70px;
        left: -35px;
        width: 70px;
        height: 70px;
        background: radial-gradient(circle, rgba(255, 68, 68, 0.6), transparent);
        border-radius: 50%;
        animation: glowPulse 2s ease-in-out infinite;
    }

    @keyframes arrowPulse {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(10px); }
    }

    @keyframes glowPulse {
        0%, 100% { opacity: 0.5; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    /* Wheel Wrapper */
    .wheel-wrapper {
        position: relative;
        width: 500px;
        height: 500px;
    }

    #spinWheel {
        display: block;
        border-radius: 50%;
        box-shadow: 0 0 0 15px rgba(255, 255, 255, 0.1), 0 0 50px rgba(0, 0, 0, 0.5), inset 0 0 50px rgba(255, 255, 255, 0.1);
        background: #fff;
    }

    /* Spin Button */
    .spin-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: none;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffd700 100%);
        cursor: pointer;
        z-index: 30;
        box-shadow: 0 10px 40px rgba(255, 215, 0, 0.6), inset 0 -5px 20px rgba(0, 0, 0, 0.2), 0 0 0 8px rgba(255, 255, 255, 0.3);
        transition: all 0.3s;
        animation: buttonGlow 2s ease-in-out infinite;
    }

    .spin-button:hover:not(:disabled) {
        transform: translate(-50%, -50%) scale(1.1);
        box-shadow: 0 15px 50px rgba(255, 215, 0, 0.8), inset 0 -5px 20px rgba(0, 0, 0, 0.2), 0 0 0 10px rgba(255, 255, 255, 0.4);
    }

    .spin-button:active:not(:disabled) {
        transform: translate(-50%, -50%) scale(0.95);
    }

    .spin-button:disabled {
        opacity: 0.8;
        cursor: not-allowed;
        animation: none;
    }

    @keyframes buttonGlow {
        0%, 100% {
            box-shadow: 0 10px 40px rgba(255, 215, 0, 0.6), inset 0 -5px 20px rgba(0, 0, 0, 0.2), 0 0 0 8px rgba(255, 255, 255, 0.3);
        }
        50% {
            box-shadow: 0 10px 50px rgba(255, 215, 0, 0.9), inset 0 -5px 20px rgba(0, 0, 0, 0.2), 0 0 0 10px rgba(255, 255, 255, 0.5);
        }
    }

    .button-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #333;
    }

    .button-inner i {
        font-size: 2.5rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .button-inner span {
        font-size: 1.2rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    /* Quick Message */
    .quick-message {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 40px 60px;
        border-radius: 20px;
        font-size: 2.5rem;
        font-weight: 900;
        text-align: center;
        z-index: 10000;
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        animation: quickPop 1.8s;
    }

    @keyframes quickPop {
        0% { transform: translate(-50%, -50%) scale(0); opacity: 0; }
        20% { transform: translate(-50%, -50%) scale(1.2); opacity: 1; }
        80% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        100% { transform: translate(-50%, -50%) scale(0.8); opacity: 0; }
    }

    .quick-message .prize {
        color: #ffd700;
        font-size: 3rem;
        display: block;
        margin-top: 10px;
        text-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .spin-header h2 {
            font-size: 2rem;
        }
        
        .wheel-frame {
            width: 350px;
            height: 350px;
        }
        
        .outer-ring {
            width: 340px;
            height: 340px;
        }
        
        .wheel-wrapper {
            width: 320px;
            height: 320px;
        }
        
        #spinWheel {
            width: 320px !important;
            height: 320px !important;
        }
        
        .spin-button {
            width: 100px;
            height: 100px;
        }
        
        .button-inner i {
            font-size: 2rem;
        }
        
        .button-inner span {
            font-size: 0.9rem;
        }
        
        .quick-message {
            padding: 30px 40px;
            font-size: 1.8rem;
        }
        
        .quick-message .prize {
            font-size: 2rem;
        }
    }
</style>

<script>
(function() {
    // البيانات من Laravel
    const spinData = @json($spin);
    
    // Canvas Setup
    const canvas = document.getElementById('spinWheel');
    const ctx = canvas.getContext('2d');
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = canvas.width / 2 - 20;
    
    const spinButton = document.getElementById('spinButton');
    
    let currentRotation = 0;
    let isSpinning = false;
    
    // رسم العجلة
    function drawWheel() {
        const numSegments = spinData.length;
        const anglePerSegment = (2 * Math.PI) / numSegments;
        
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        spinData.forEach((segment, index) => {
            const startAngle = currentRotation + (index * anglePerSegment);
            const endAngle = startAngle + anglePerSegment;
            
            // رسم القطاع
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.arc(centerX, centerY, radius, startAngle, endAngle);
            ctx.closePath();
            
            // Gradient للون
            const gradient = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, radius);
            const lightColor = lightenColor(segment.color, 40);
            gradient.addColorStop(0, lightColor);
            gradient.addColorStop(1, segment.color);
            ctx.fillStyle = gradient;
            ctx.fill();
            
            // الحدود
            ctx.strokeStyle = 'rgba(255,255,255,0.8)';
            ctx.lineWidth = 4;
            ctx.stroke();
            
            // خطوط فاصلة ذهبية
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.lineTo(
                centerX + Math.cos(startAngle) * radius,
                centerY + Math.sin(startAngle) * radius
            );
            ctx.strokeStyle = '#ffd700';
            ctx.lineWidth = 2;
            ctx.stroke();
            
            // النص
            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(startAngle + anglePerSegment / 2);
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            
            // Shadow للنص
            ctx.shadowColor = 'rgba(0,0,0,0.7)';
            ctx.shadowBlur = 8;
            ctx.shadowOffsetX = 2;
            ctx.shadowOffsetY = 2;
            
            ctx.fillStyle = 'white';
            ctx.font = 'bold 22px Cairo, Arial';
            ctx.fillText(segment.label, radius - 40, 0);
            
            ctx.restore();
        });
        
        // دائرة مركزية
        const centerGradient = ctx.createRadialGradient(centerX, centerY, 0, centerX, centerY, 80);
        centerGradient.addColorStop(0, '#ffd700');
        centerGradient.addColorStop(1, '#ff6b6b');
        
        ctx.beginPath();
        ctx.arc(centerX, centerY, 80, 0, 2 * Math.PI);
        ctx.fillStyle = centerGradient;
        ctx.fill();
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 5;
        ctx.stroke();
        
        // نقاط زخرفية
        for (let i = 0; i < 8; i++) {
            const angle = (i / 8) * Math.PI * 2;
            const x = centerX + Math.cos(angle) * 65;
            const y = centerY + Math.sin(angle) * 65;
            
            ctx.beginPath();
            ctx.arc(x, y, 4, 0, 2 * Math.PI);
            ctx.fillStyle = 'white';
            ctx.fill();
        }
    }
    
    // دوران العجلة
    function spinWheel() {
        if (isSpinning) return;
        
        isSpinning = true;
        spinButton.disabled = true;
        
        const numSegments = spinData.length;
        const anglePerSegment = (2 * Math.PI) / numSegments;
        
        // ✅ اختيار قطاع عشوائي
        const winningSegmentIndex = Math.floor(Math.random() * numSegments);
        
        // ✅ موقع السهم الثابت (في الأعلى)
        const pointerAngle = -Math.PI / 2;
        
        // ✅ دورات إضافية عشوائية
        const extraSpins = 5 + Math.random() * 3;
        const totalSpins = extraSpins * (2 * Math.PI);
        
        // ✅ حساب الزاوية المطلوبة
        const segmentStartAngle = winningSegmentIndex * anglePerSegment;
        const segmentCenterOffset = anglePerSegment / 2;
        const targetAngle = pointerAngle - (segmentStartAngle + segmentCenterOffset);
        const targetRotation = currentRotation + totalSpins + targetAngle;
        
        const duration = 5000;
        const startTime = Date.now();
        const startRotation = currentRotation;
        
        console.log('🎯 Target winning index:', winningSegmentIndex);
        console.log('🎯 Winner will be:', spinData[winningSegmentIndex]);
        
        function animate() {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing: cubic out
            const easeOut = 1 - Math.pow(1 - progress, 4);
            
            currentRotation = startRotation + (targetRotation - startRotation) * easeOut;
            drawWheel();
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                currentRotation = targetRotation;
                drawWheel();
                verifyAndShowResult(winningSegmentIndex);
            }
        }
        
        animate();
    }
    
    // ✅ التحقق من النتيجة
    function verifyAndShowResult(expectedIndex) {
        const numSegments = spinData.length;
        const anglePerSegment = (2 * Math.PI) / numSegments;
        const pointerAngle = -Math.PI / 2;
        
        let normalizedRotation = currentRotation % (2 * Math.PI);
        if (normalizedRotation < 0) normalizedRotation += 2 * Math.PI;
        
        let relativeAngle = pointerAngle - normalizedRotation;
        if (relativeAngle < 0) relativeAngle += 2 * Math.PI;
        
        const actualIndex = Math.floor(relativeAngle / anglePerSegment) % numSegments;
        
        console.log('✅ Expected:', expectedIndex, '| Actual:', actualIndex, '| Match:', expectedIndex === actualIndex);
        
        showResult(actualIndex);
    }
    
    // ✅ عرض النتيجة مع Auto Submit
    function showResult(winningIndex) {
        if (winningIndex < 0 || winningIndex >= spinData.length) {
            console.error('❌ Invalid winning index:', winningIndex);
            return;
        }
        
        const winner = spinData[winningIndex];
        console.log('🎉 الفائز:', winner);
        
        if (!winner) {
            console.error('❌ Winner not found');
            return;
        }
        
        setTimeout(() => {
            try {
                // 1. Confetti
                launchConfetti();
                
                // 2. رسالة سريعة
                showQuickMessage(winner.label);
                
                // 3. تعبئة الفورم
                document.getElementById('winner_id').value = winner.id;
                document.getElementById('winner_label').value = winner.label;
                document.getElementById('winner_color').value = winner.color;
                
                console.log('✅ Form filled with:', winner);
                
                // 4. إرسال الفورم بعد 1.8 ثانية
                setTimeout(() => {
                    const form = document.getElementById('spinResultForm');
                    if (form) {
                        console.log('📤 Submitting form...');
                        form.submit();
                    }
                }, 1800);
                
            } catch (error) {
                console.error('❌ Error:', error);
            }
        }, 500);
    }
    
    // رسالة سريعة
    function showQuickMessage(prize) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'quick-message';
        messageDiv.innerHTML = `
            🎉<br>
            مبروك!<br>
            <span class="prize">${prize}</span>
        `;
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 1800);
    }
    
    // Confetti Effect
    function launchConfetti() {
        const confettiCanvas = document.getElementById('confetti-canvas');
        const confettiCtx = confettiCanvas.getContext('2d');
        confettiCanvas.width = window.innerWidth;
        confettiCanvas.height = window.innerHeight;
        
        const pieces = [];
        const numberOfPieces = 150;
        const colors = ['#ffd700', '#ff6b6b', '#4ecdc4', '#45b7d1', '#f7b731'];
        
        for (let i = 0; i < numberOfPieces; i++) {
            pieces.push({
                x: Math.random() * confettiCanvas.width,
                y: -20,
                w: Math.random() * 15 + 5,
                h: Math.random() * 10 + 5,
                vx: Math.random() * 4 - 2,
                vy: Math.random() * 5 + 2,
                color: colors[Math.floor(Math.random() * colors.length)],
                rotation: Math.random() * 360,
                rotationSpeed: Math.random() * 10 - 5
            });
        }
        
        function animateConfetti() {
            confettiCtx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
            
            pieces.forEach((piece, index) => {
                confettiCtx.save();
                confettiCtx.translate(piece.x + piece.w / 2, piece.y + piece.h / 2);
                confettiCtx.rotate(piece.rotation * Math.PI / 180);
                confettiCtx.fillStyle = piece.color;
                confettiCtx.fillRect(-piece.w / 2, -piece.h / 2, piece.w, piece.h);
                confettiCtx.restore();
                
                piece.y += piece.vy;
                piece.x += piece.vx;
                piece.rotation += piece.rotationSpeed;
                piece.vy += 0.2;
                
                if (piece.y > confettiCanvas.height) {
                    pieces.splice(index, 1);
                }
            });
            
            if (pieces.length > 0) {
                requestAnimationFrame(animateConfetti);
            }
        }
        
        animateConfetti();
    }
    
    // Helper: Lighten Color
    function lightenColor(color, percent) {
        const colorMap = {
            'red': '#ff4444',
            'blue': '#4ecdc4',
            'green': '#22bb33',
            'black': '#333333',
            'yellow': '#ffd700',
            'orange': '#ff8c00',
            'purple': '#9b59b6',
            'pink': '#ff69b4'
        };
        
        let hexColor = colorMap[color.toLowerCase()] || color;
        
        if (!hexColor.startsWith('#')) {
            return `rgba(255, 255, 255, ${1 - percent/100})`;
        }
        
        const num = parseInt(hexColor.replace('#', ''), 16);
        const amt = Math.round(2.55 * percent);
        const R = Math.min(255, Math.max(0, (num >> 16) + amt));
        const G = Math.min(255, Math.max(0, (num >> 8 & 0x00FF) + amt));
        const B = Math.min(255, Math.max(0, (num & 0x0000FF) + amt));
        
        return '#' + ((1 << 24) + (R << 16) + (G << 8) + B).toString(16).slice(1);
    }
    
    // Event Listeners
    spinButton.addEventListener('click', spinWheel);
    
    // رسم العجلة الأولي
    drawWheel();
    
    // Resize handler
    window.addEventListener('resize', () => {
        const confettiCanvas = document.getElementById('confetti-canvas');
        confettiCanvas.width = window.innerWidth;
        confettiCanvas.height = window.innerHeight;
    });
})();
</script>
