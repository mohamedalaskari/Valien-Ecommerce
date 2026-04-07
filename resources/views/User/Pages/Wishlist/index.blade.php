@extends('user.layouts.app')

@section('content')
    @vite('resources/css/userlayout/wishlist.css')

    <div class="wishlist-page" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        {{-- Header --}}
        <div class="wishlist-header">
            <div class="wishlist-header-left">
                <h1 class="wishlist-title">{{ __('Wishlist') }}</h1>
                <span class="wishlist-count">
                    @if (app()->getLocale() === 'ar')
                        {{ $products->count() }}
                        {{ $products->count() == 1 ? 'عنصر' : 'عناصر' }}
                    @else
                        {{ $products->count() }}
                        {{ Str::plural('item', $products->count()) }}
                    @endif
                </span>
            </div>

            <div class="wishlist-actions">
                <button class="wishlist-btn-outline" id="shareBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="18" cy="5" r="3"></circle>
                        <circle cx="6" cy="12" r="3"></circle>
                        <circle cx="18" cy="19" r="3"></circle>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                    </svg>
                    {{ __('Share') }}
                </button>

            </div>
        </div>

        {{-- Content --}}
        <div class="wishlist-content">
            <x-products-component :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$products" />
        </div>

    </div>

    {{-- Weekly Popular Products Section --}}
    <section class="Top Products Today" style="margin: 24px auto">
        <x-products-component title="Top Products Today" :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$topProductsToday" />
    </section>

    {{-- Share Modal --}}
    <div id="shareModal" class="share-modal">
        <div class="share-modal-content">
            <div class="share-modal-header">
                <h3>{{ __('Share Wishlist') }}</h3>
                <button class="share-modal-close" id="closeModal">&times;</button>
            </div>

            <div class="share-modal-body">
                <div class="share-link-container">
                    <input type="text" id="shareLink" class="share-link-input" value="{{ route('wishlist.index') }}"
                        readonly>
                    <button class="share-copy-btn" id="copyBtn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        {{ __('Copy') }}
                    </button>
                </div>

                <div class="share-divider">
                    <span>{{ __('Or share via') }}</span>
                </div>

                <div class="share-options">
                    <a href="#" class="share-option whatsapp" data-platform="whatsapp">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                        </svg>
                        <span>WhatsApp</span>
                    </a>

                    <a href="#" class="share-option facebook" data-platform="facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                        <span>Facebook</span>
                    </a>

                    <a href="#" class="share-option twitter" data-platform="twitter">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                        <span>Twitter</span>
                    </a>

                    <a href="#" class="share-option telegram" data-platform="telegram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                        </svg>
                        <span>Telegram</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .share-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .share-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .share-modal-content {
            background-color: white;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }

        .share-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .share-modal-header h3 {
            font-size: 20px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        .share-modal-close {
            background: none;
            border: none;
            font-size: 28px;
            color: #6b7280;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .share-modal-close:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .share-modal-body {
            padding: 24px;
        }

        .share-link-container {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
        }

        .share-link-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            color: #6b7280;
            background-color: #f9fafb;
        }

        .share-link-input:focus {
            outline: none;
            border-color: #3b82f6;
            background-color: white;
        }

        .share-copy-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .share-copy-btn:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }

        .share-copy-btn.copied {
            background-color: #10b981;
        }

        .share-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 24px 0;
            color: #6b7280;
            font-size: 13px;
        }

        .share-divider::before,
        .share-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e5e7eb;
        }

        .share-divider span {
            padding: 0 16px;
        }

        .share-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .share-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            border: 2px solid #e5e7eb;
        }

        .share-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .share-option.whatsapp {
            color: #25D366;
            border-color: #25D366;
        }

        .share-option.whatsapp:hover {
            background-color: #25D366;
            color: white;
        }

        .share-option.facebook {
            color: #1877F2;
            border-color: #1877F2;
        }

        .share-option.facebook:hover {
            background-color: #1877F2;
            color: white;
        }

        .share-option.twitter {
            color: #000000;
            border-color: #000000;
        }

        .share-option.twitter:hover {
            background-color: #000000;
            color: white;
        }

        .share-option.telegram {
            color: #0088cc;
            border-color: #0088cc;
        }

        .share-option.telegram:hover {
            background-color: #0088cc;
            color: white;
        }

        /* RTL Support */
        [dir="rtl"] .share-modal-header {
            direction: rtl;
        }

        [dir="rtl"] .share-link-container {
            direction: rtl;
        }

        @media (max-width: 640px) {
            .share-modal-content {
                width: 95%;
                margin: 0 10px;
            }

            .share-options {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const shareBtn = document.getElementById('shareBtn');
            const shareModal = document.getElementById('shareModal');
            const closeModal = document.getElementById('closeModal');
            const copyBtn = document.getElementById('copyBtn');
            const shareLink = document.getElementById('shareLink');
            const shareOptions = document.querySelectorAll('.share-option');

            // فتح الـ Modal وتوليد رابط المشاركة
            shareBtn.addEventListener('click', async function() {
                try {
                    // طلب توليد رابط المشاركة من الـ Backend
                    const response = await fetch('{{ route('wishlist.generate-share-link') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        // تحديث رابط المشاركة في الـ input
                        shareLink.value = data.share_url;
                        shareModal.classList.add('active');
                    } else {
                        alert(data.message || '{{ __('Error generating share link') }}');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('{{ __('An error occurred') }}');
                }
            });

            // إغلاق الـ Modal
            closeModal.addEventListener('click', function() {
                shareModal.classList.remove('active');
            });

            // إغلاق عند الضغط خارج الـ Modal
            shareModal.addEventListener('click', function(e) {
                if (e.target === shareModal) {
                    shareModal.classList.remove('active');
                }
            });

            // نسخ الرابط
            copyBtn.addEventListener('click', async function() {
                try {
                    // استخدام Clipboard API الحديث
                    await navigator.clipboard.writeText(shareLink.value);

                    const originalText = copyBtn.innerHTML;
                    copyBtn.classList.add('copied');
                    copyBtn.innerHTML = `
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    {{ __('Copied!') }}
                `;

                    setTimeout(() => {
                        copyBtn.classList.remove('copied');
                        copyBtn.innerHTML = originalText;
                    }, 2000);
                } catch (err) {
                    // Fallback للمتصفحات القديمة
                    shareLink.select();
                    shareLink.setSelectionRange(0, 99999);
                    document.execCommand('copy');

                    const originalText = copyBtn.innerHTML;
                    copyBtn.classList.add('copied');
                    copyBtn.innerHTML = `
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    {{ __('Copied!') }}
                `;

                    setTimeout(() => {
                        copyBtn.classList.remove('copied');
                        copyBtn.innerHTML = originalText;
                    }, 2000);
                }
            });

            // المشاركة عبر المنصات
            shareOptions.forEach(option => {
                option.addEventListener('click', function(e) {
                    e.preventDefault();
                    const platform = this.dataset.platform;
                    const url = encodeURIComponent(shareLink.value);
                    const text = encodeURIComponent('{{ __('Check out my wishlist!') }}');

                    let shareUrl = '';

                    switch (platform) {
                        case 'whatsapp':
                            shareUrl = `https://wa.me/?text=${text}%20${url}`;
                            break;
                        case 'facebook':
                            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                            break;
                        case 'twitter':
                            shareUrl = `https://twitter.com/intent/tweet?text=${text}&url=${url}`;
                            break;
                        case 'telegram':
                            shareUrl = `https://t.me/share/url?url=${url}&text=${text}`;
                            break;
                    }

                    window.open(shareUrl, '_blank', 'width=600,height=400');
                });
            });
        });
    </script>
@endsection
