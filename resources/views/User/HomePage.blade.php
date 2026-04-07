@extends('user.layouts.app')

@section('content')
    @vite(['resources/css/userlayout/home.css', 'resources/js/userlayout/home.js'])

    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">{{ __('user/home.hero_title') }}</h1>
                <p class="hero-subtitle">{{ __('user/home.hero_subtitle') }}</p>
                <div class="hero-buttons">
                    <a href="{{ route('product.index') }}" class="btn btn-primary">
                        {{ __('user/home.shop_now') }}
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#" class="btn btn-secondary">
                        <i class="bi bi-gift"></i>
                        {{ __('user/home.spin_win') }}
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('img/userHome/firstSection.png') }}" alt="{{ __('user/home.hero_title') }}">
            </div>
        </div>
    </section>
    <section class="categories-section">
        <div class="categories-container">
            <div class="categories-header">
                <h2 class="section-title">{{ __('user/home.top_categories') }}</h2>
                <a href="{{ route('category.showall') }}" class="see-more">{{ __('user/home.see_more') }}</a>
            </div>

            <div class="categories-grid">
                @foreach ($categories as $cat)
                    @php
                        $color1 = trim($cat->color1 ?? '#667eea');
                        $color2 = trim($cat->color2 ?? '#764ba2');
                        $hasGradient = !empty($cat->color1) && !empty($cat->color2);
                        // opacity من 0 إلى 100 في الداتابيز → نحوله لـ 0-1
                        $opacity = max(0, min(100, $cat->opacity ?? 100)) / 100;
                    @endphp

                    <a href="{{ route('category.show', $cat->id) }}" class="category-card category-{{ $cat->slug }}"
                        style="
                       @if (!empty($cat->image)) background-image: url('{{ asset('storage/' . $cat->image) }}');
                           background-size: cover;
                           background-position: center;
                           background-repeat: no-repeat; @endif
                   ">
                        <!-- Overlay Layer: اللون أو الـ Gradient مع Opacity من الداتابيز -->
                        <div class="category-overlay"
                            style="
                             @if ($hasGradient) background: linear-gradient({{ $color1 }}, {{ $color2 }});
                             @else
                                 background-color: {{ $color1 }}; @endif
                             opacity: {{ $opacity }};
                         ">
                        </div>

                        <h3>{{ $cat->name }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Best Offers Section --}}
    <section class="offers-section">
        <x-products-component title="Best offers Today" :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$bestOffers" />
    </section>

    {{-- Brands Section --}}
    <section class="brands-section">
        <div class="brands-container">
            <div class="brands-header">
                <h2 class="brands-title">{{ __('user/home.choose_by_brand') }}</h2>
                <a href="{{ route('brand.index') }}" class="view-all">
                    {{ __('user/home.view_all') }} <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="brands-grid">
                @foreach ($brands as $brand)
                    <a href="{{ route('brand.show', $brand->id) }}" class="brand-card">
                        <div class="brand-logo">
                            @if ($brand->logo)
                                <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                            @else
                                <span>{{ strtoupper(substr($brand->name, 0, 1)) }}</span>
                            @endif
                        </div>

                        <div class="brand-info">
                            <h3 class="brand-name">{{ $brand->name }}</h3>
                            <p class="brand-items">
                                {{ __('user/home.include_items', ['count' => $brand->products()->count()]) }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AI Chatbot Button --}}
    <div class="chatbot-wrapper">
        <button class="chatbot-toggle" id="chatbotToggle">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <g clip-path="url(#clip0_53_590)">
                    <path
                        d="M7.58238 10.5104L6.98931 11.8688C6.76158 12.391 6.03891 12.391 5.81065 11.8688L5.21758 10.5104C4.68958 9.30135 3.73971 8.33922 2.55465 7.81335L0.922647 7.08909C0.403714 6.85869 0.403714 6.10349 0.922647 5.87309L2.50398 5.17122C3.71945 4.63149 4.68638 3.63362 5.20531 2.38402L5.80585 0.936552C6.02878 0.399486 6.77118 0.399486 6.99411 0.936552L7.59465 2.38402C8.11358 3.63415 9.08051 4.63202 10.296 5.17122L11.8773 5.87309C12.3962 6.10349 12.3962 6.85869 11.8773 7.08909L10.2448 7.81389C9.06025 8.33975 8.10985 9.30189 7.58238 10.5104Z"
                        fill="white" />
                    <path
                        d="M13.0565 14.8245L12.8757 15.2389C12.7434 15.5424 12.3232 15.5424 12.1909 15.2389L12.0101 14.8245C11.688 14.0859 11.1072 13.4976 10.3829 13.1755L9.8261 12.928C9.52476 12.7941 9.52476 12.3562 9.8261 12.2224L10.352 11.9888C11.0949 11.6586 11.6858 11.0485 12.0026 10.2848L12.1882 9.83678C12.3178 9.52478 12.7493 9.52478 12.8784 9.83678L13.064 10.2848C13.3808 11.0485 13.9717 11.6586 14.7146 11.9888L15.2405 12.2224C15.5418 12.3562 15.5418 12.7941 15.2405 12.928L14.6837 13.1755C13.9594 13.4976 13.3786 14.0859 13.0565 14.8245Z"
                        fill="white" />
                </g>
                <defs>
                    <clipPath id="clip0_53_590">
                        <rect width="16" height="16" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <span class="chatbot-text">Ai</span>
        </button>

        {{-- Chatbot Window --}}
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <div class="chatbot-status">
                    <div class="status-indicator online"></div>
                    <div>
                        <h4>{{ __('user/chatbot.title') }}</h4>
                        <span class="status-text">{{ __('user/chatbot.online') }}</span>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbotClose">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="chatbot-body">
                <div class="chatbot-welcome">
                    <div class="welcome-icon">
                        <i class="bi bi-robot"></i>
                    </div>
                    <p class="welcome-message">{{ __('user/chatbot.welcome_message') }}</p>
                </div>

                <div class="quick-questions">
                    <p class="quick-label">{{ __('user/chatbot.quick_questions') }}:</p>
                    <button class="quick-btn" data-question="{{ __('user/chatbot.q1') }}">
                        {{ __('user/chatbot.q1') }}
                    </button>
                    <button class="quick-btn" data-question="{{ __('user/chatbot.q2') }}">
                        {{ __('user/chatbot.q2') }}
                    </button>
                    <button class="quick-btn manager-btn" data-question="{{ __('user/chatbot.q3') }}">
                        <i class="bi bi-person"></i>
                        {{ __('user/chatbot.q3') }}
                    </button>
                    <button class="quick-btn" data-question="{{ __('user/chatbot.q4') }}">
                        {{ __('user/chatbot.q4') }}
                    </button>
                </div>

                <div class="chatbot-messages" id="chatbotMessages">
                    {{-- Messages will be appended here --}}
                </div>
            </div>

            <div class="chatbot-footer">
                <div class="input-actions">
                    <button class="action-btn" title="{{ __('user/chatbot.attach') }}">
                        <i class="bi bi-paperclip"></i>
                    </button>
                    <button class="action-btn" title="{{ __('user/chatbot.voice') }}">
                        <i class="bi bi-mic"></i>
                    </button>
                </div>
                <input type="text" class="chatbot-input" id="chatbotInput"
                    placeholder="{{ __('user/chatbot.input_placeholder') }}">
                <button class="send-btn" id="sendMessage">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Promo Banners Section --}}
    <section class="promo-banners-section">
        <div class="promo-container">
            <div class="promo-grid">
                {{-- Banner 1 - Green (Apple Watch) --}}
                <div class="promo-banner green">
                    <div class="promo-content">
                        <h3 class="promo-title">{{ __('user/home.promo_watch_title') }}</h3>
                        <p class="promo-subtitle">{{ __('user/home.promo_watch_subtitle') }}</p>
                        <button class="promo-btn" style="color: #00A63E">
                            {{ __('user/home.shop_now') }}
                        </button>
                    </div>
                    <div class="promo-image">
                        <img src="{{ asset('img/userHome/apple-watch.png') }}" alt="Apple Watch Ultra">
                    </div>
                </div>

                {{-- Banner 2 - Orange (Headphones) --}}
                <div class="promo-banner orange">
                    <div class="promo-content">
                        <h3 class="promo-title">{{ __('user/home.promo_headphones_title') }}</h3>
                        <p class="promo-subtitle">{{ __('user/home.promo_headphones_subtitle') }}</p>
                        <button class="promo-btn">{{ __('user/home.shop_now') }}</button>
                    </div>
                    <div class="promo-image">
                        <img src="{{ asset('img/userHome/headphones.png') }}" alt="Premium Headphones">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Best Goods Section --}}
    <section class="best-goods-section">
        <x-products-component title="Best Goods For You" :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$bestOffers" />
    </section>

    {{-- Cash Back Banner Section --}}
    <section class="cashback-section">
        <div class="cashback-container">
            <div class="cashback-card">
                <div class="cashback-image">
                    <img src="{{ asset('img/userHome/cashback-livingroom.png') }}" alt="Cashback Banner">
                </div>
                <div class="cashback-content">
                    <h2 class="cashback-title">{{ __('user/home.get_10_cash_back_on_300') }}</h2>
                    <p class="cashback-text">
                        {{ __('user/home.cashback_text') }}
                    </p>
                    <button class="cashback-btn">{{ __('user/home.shop_now') }}</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Deals Section --}}
    <section class="deals-section">
        <div class="deals-container">
            <div class="deals-header">
                <h2 class="deals-title">{{ __('user/home.best_deals_for_you') }}</h2>

                <div class="deals-tabs">
                    {{-- All Products Tab --}}
                    <button class="deals-tab {{ is_null($filterType) && is_null($filterId) ? 'active' : '' }}"
                        onclick="window.location='{{ route('home') }}'">
                        {{ __('user/home.all_product') }}
                    </button>

                    {{-- Categories Tabs --}}
                    @foreach ($categories as $category)
                        <button
                            class="deals-tab {{ $filterType === 'category' && $filterId == $category->id ? 'active' : '' }}"
                            onclick="window.location='{{ route('home') }}?filter=cat-{{ $category->id }}'">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <a href="{{ route('Deal.index') }}" class="deals-view-all">
                    {{ __('user/home.view_all') }}
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <x-products-component :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$deals" />
        </div>
    </section>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWindow = document.getElementById('chatbotWindow');
        const chatbotClose = document.getElementById('chatbotClose');
        const chatbotInput = document.getElementById('chatbotInput');
        const sendMessage = document.getElementById('sendMessage');
        const chatbotMessages = document.getElementById('chatbotMessages');

        // Function للـ Smooth Scroll (مصلحة)
        function scrollToBottom() {
            $(chatbotMessages).stop().animate({
                scrollTop: chatbotMessages.scrollHeight
            }, 500);
        }

        // Function لعرض الـ Categories
        function renderCategories(categories) {
            if (!categories || categories.length === 0) return null;

            const container = document.createElement('div');
            container.className = 'message bot categories-message';

            let html = '<div class="message-bubble">';
            html += '<strong style="display: block; margin-bottom: 10px;">الفئات المقترحة:</strong>';
            html += '<div style="display: flex; flex-wrap: wrap; gap: 8px;">';

            categories.forEach(category => {
                html += `
                    <a href="/category/${category.slug || category.id}"
                       style="background: #f0f0f0; padding: 8px 14px; border-radius: 20px;
                              text-decoration: none; color: #333; font-size: 14px;
                              transition: background 0.3s;"
                       onmouseover="this.style.background='#e0e0e0'"
                       onmouseout="this.style.background='#f0f0f0'">
                        ${category.name}
                    </a>
                `;
            });

            html += '</div></div>';
            container.innerHTML = html;

            return container;
        }

        // Function لعرض الـ Products
        function renderProducts(products) {
            if (!products || products.length === 0) return null;

            const container = document.createElement('div');
            container.className = 'message bot products-message';

            let html = '<div class="message-bubble">';
            html += '<strong style="display: block; margin-bottom: 12px;">المنتجات المقترحة:</strong>';
            html +=
                '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px;">';

            products.forEach(product => {
                const price = parseFloat(product.price || 0).toFixed(2);
                const description = product.description ?
                    (product.description.length > 60 ? product.description.substring(0, 60) + '...' :
                        product.description) :
                    '';

                html += `
                    <div style="border: 1px solid #e0e0e0; border-radius: 12px; padding: 12px;
                                background: #fff; transition: box-shadow 0.3s;"
                         onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'"
                         onmouseout="this.style.boxShadow='none'">
                        <h4 style="margin: 0 0 6px 0; font-size: 15px; color: #333;
                                   font-weight: 600; line-height: 1.3;">
                            ${product.name}
                        </h4>
                        ${description ? `<p style="margin: 0 0 8px 0; font-size: 12px; color: #666; line-height: 1.4;">${description}</p>` : ''}
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                            <span style="color: #e74c3c; font-weight: bold; font-size: 16px;">
                                $${price}
                            </span>
                            <a href="/product/${product.id}"
                               style="background: #3498db; color: white; padding: 6px 12px;
                                      border-radius: 6px; text-decoration: none; font-size: 12px;
                                      transition: background 0.3s;"
                               onmouseover="this.style.background='#2980b9'"
                               onmouseout="this.style.background='#3498db'">
                                عرض
                            </a>
                        </div>
                    </div>
                `;
            });

            html += '</div></div>';
            container.innerHTML = html;

            return container;
        }

        // Toggle chatbot
        chatbotToggle.addEventListener('click', function() {
            chatbotWindow.classList.toggle('show');
        });

        chatbotClose.addEventListener('click', function() {
            chatbotWindow.classList.remove('show');
        });

        // Quick questions
        document.querySelectorAll('.quick-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const question = this.getAttribute('data-question');
                sendUserMessage(question);
            });
        });

        // Send message
        sendMessage.addEventListener('click', function() {
            const message = chatbotInput.value.trim();
            if (message) {
                sendUserMessage(message);
                chatbotInput.value = '';
            }
        });

        chatbotInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage.click();
            }
        });

        function sendUserMessage(message) {
            // Add user message
            const userMsg = document.createElement('div');
            userMsg.className = 'message user';
            userMsg.innerHTML = `<div class="message-bubble">${message}</div>`;
            chatbotMessages.appendChild(userMsg);

            scrollToBottom();

            // Add loading indicator
            const loadingMsg = document.createElement('div');
            loadingMsg.className = 'message bot loading';
            loadingMsg.innerHTML = `<div class="message-bubble">جاري الرد...</div>`;
            chatbotMessages.appendChild(loadingMsg);

            scrollToBottom();

            $.ajax({
                url: "{{ route('category.ai.chat.handle') }}",
                type: "POST",
                data: {
                    message: message,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Response:', response);

                    loadingMsg.remove();

                    // Add AI message
                    const botMsg = document.createElement('div');
                    botMsg.className = 'message bot';
                    botMsg.innerHTML = `<div class="message-bubble">${response.aiMessage}</div>`;
                    chatbotMessages.appendChild(botMsg);

                    scrollToBottom();

                    // Display categories if exist
                    if (response.categories && response.categories.length > 0) {
                        const categoriesHtml = renderCategories(response.categories);
                        if (categoriesHtml) {
                            chatbotMessages.appendChild(categoriesHtml);
                            scrollToBottom();
                        }
                    }

                    // Display products if exist
                    if (response.products && response.products.length > 0) {
                        const productsHtml = renderProducts(response.products);
                        if (productsHtml) {
                            chatbotMessages.appendChild(productsHtml);
                            scrollToBottom();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    loadingMsg.remove();

                    const errorMsg = document.createElement('div');
                    errorMsg.className = 'message bot error';
                    errorMsg.innerHTML =
                        `<div class="message-bubble">عذراً، حدث خطأ. حاول مرة أخرى.</div>`;
                    chatbotMessages.appendChild(errorMsg);

                    scrollToBottom();

                    console.error('Error:', error);
                    console.error('Response:', xhr.responseText);
                }
            });
        }
    });
</script>
