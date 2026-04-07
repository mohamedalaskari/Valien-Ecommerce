@extends('user.layouts.app')

@section('content')
@vite(['resources/css/userlayout/home.css'])

<section class="categories-section">
    <div class="categories-container">
        <div class="categories-header">
            <h2 class="section-title">{{ __('user/home.categories') }}</h2>
            <a href="{{ route('home') }}" class="see-more">
                {{ __('user/home.home') }} <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        @if($categories->count() > 0)
            <div class="categories-grid">
                @foreach ($categories as $cat)
                    @php
                        $color1 = trim($cat->color1 ?? '#64748b');
                        $color2 = trim($cat->color2 ?? $color1);
                        $hasGradient = !empty($cat->color1) && !empty($cat->color2);
                        // opacity من 0 إلى 100 في الداتابيز → نحوله لـ 0-1
                        $opacity = max(0, min(100, $cat->opacity ?? 100)) / 100;
                    @endphp

                    <a href="{{ route('category.show', $cat->id) }}"
                       class="category-card category-{{ $cat->slug ?? $cat->id }}"
                       style="
                           @if (!empty($cat->image))
                               background-image: url('{{ asset('storage/' . $cat->image) }}');
                               background-size: cover;
                               background-position: center;
                               background-repeat: no-repeat;
                           @endif
                       ">
                        <!-- Overlay Layer: اللون أو الـ Gradient مع Opacity من الداتابيز -->
                        <div class="category-overlay"
                             style="
                                 @if ($hasGradient)
                                     background: linear-gradient({{ $color1 }}, {{ $color2 }});
                                 @else
                                     background: linear-gradient(135deg, {{ $color1 }} 0%, {{ $color2 }} 100%);
                                 @endif
                                 opacity: {{ $opacity }};
                             "></div>

                        <div class="category-content">
                            <h3>{{ $cat->name }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="pagination-wrapper">
                {{ $categories->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-folder-x"></i>
                <h3>لا توجد فئات حالياً</h3>
                <p>سيتم إضافة المزيد قريباً</p>
            </div>
        @endif
    </div>
</section>

<style>
    .categories-section {
        padding: 60px 24px;
        background: #ffffff;
    }

    .categories-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .categories-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 700;
        color: #dc2626;
        margin: 0;
    }

    .see-more {
        font-size: 16px;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .see-more:hover {
        color: #dc2626;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(212px, 1fr));
        gap: 20px;
    }

    .category-card {
        display: flex;
        width: 212px;
        height: 212px;
        padding: 35.39px 40.446px;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 12.639px;
        flex-shrink: 0;
        border-radius: 12.639px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
        overflow: hidden;
        position: relative;
        text-decoration: none;
        color: inherit;
    }

    .category-card:link,
    .category-card:visited,
    .category-card:hover,
    .category-card:active {
        text-decoration: none;
        color: inherit;
    }

    .category-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
    }

    .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .category-card h3 {
        position: relative;
        z-index: 1;
        color: #ffffff;
        font-size: 20px;
        font-weight: 600;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        text-align: center;
    }
</style>
@endsection
