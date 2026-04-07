<style>
    /* ========== Enhanced Sidebar ========== */
    .sidebar {
        display: flex;
        width: 320px;
        padding: 30px 29px 294px 30px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        flex-shrink: 0;
        border-right: 1px solid #E5E7EB;
        background: #F9FAFB;
    }

    [dir="rtl"] .sidebar {
        border-right: none;
        border-left: 1px solid #E5E7EB;
    }

    .user-profile-section {
        display: flex;
        min-height: 154px;
        padding: 16px;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid #E5E7EB;
        background: #FFF;
    }

    .welcome-label {
        color: #0A0A0A;
        font-family: Arial;
        font-size: 22px;
        font-style: normal;
        font-weight: 400;
        line-height: 35px;
    }

    [dir="rtl"] .welcome-label {
        font-family: 'Cairo', Arial;
    }

    .user-email-display {
        color: #4A5565;
        font-family: Arial;
        font-size: 17px;
        font-style: normal;
        font-weight: 400;
        line-height: 25px;
        word-break: break-all;
    }

    [dir="rtl"] .user-email-display {
        font-family: 'Cairo', Arial;
    }

    .profile-progress {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
        margin-top: 8px;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        align-self: stretch;
    }

    .progress-label {
        color: #364153;
        font-family: Arial;
        font-size: 17px;
        font-style: normal;
        font-weight: 400;
        line-height: 25px;
    }

    [dir="rtl"] .progress-label {
        font-family: 'Cairo', Arial;
    }

    .progress-percent {
        display: flex;
        padding: 4px 12px;
        justify-content: center;
        align-items: center;
        border-radius: 6px;
        background: #E8F1FE;
        color: #4A5565;
        font-family: Arial;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        line-height: 20px;
    }

    .progress-bar-container {
        display: flex;
        height: 8px;
        align-self: stretch;
        border-radius: 999px;
        background: #E5E7EB;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #4F46E5 0%, #6366F1 100%);
        width: 40%;
        border-radius: 999px;
        transition: width 0.3s ease;
    }

    /* Nav Section Container */
    .nav-section {
        display: flex;
        padding: 12px;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        align-self: stretch;
        border-radius: 10px;
        border: 1px solid #E5E7EB;
        background: #FFF;
    }

    .nav-section-label {
        color: #6B7280;
        font-family: Arial;
        font-size: 13px;
        font-style: normal;
        font-weight: 600;
        line-height: 18px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 4px 8px;
    }

    [dir="rtl"] .nav-section-label {
        font-family: 'Cairo', Arial;
    }

    .nav-link {
        display: flex;
        width: 100%;
        padding: 12px 16px;
        align-items: center;
        gap: 12px;
        border-radius: 8px;
        background: transparent;
        text-decoration: none;
        color: #374151;
        font-family: Arial;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: 24px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    [dir="rtl"] .nav-link {
        font-family: 'Cairo', Arial;
    }

    .nav-link:hover {
        background: #F3F4F6;
        color: #111827;
    }

    .nav-link.active {
        background: #EEF2FF;
        color: #4F46E5;
        font-weight: 500;
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 8px;
        bottom: 8px;
        width: 3px;
        border-radius: 0 999px 999px 0;
        background: #4F46E5;
    }

    [dir="rtl"] .nav-link.active::before {
        left: auto;
        right: 0;
        border-radius: 999px 0 0 999px;
    }

    .nav-link svg {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
    }

    .nav-link-text {
        flex: 1;
    }

    .nav-badge {
        display: flex;
        padding: 3px 10px;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
        background: #F3F4F6;
        color: #6B7280;
        font-family: Arial;
        font-size: 12px;
        font-style: normal;
        font-weight: 500;
        line-height: 16px;
    }

    .nav-link.logout-link {
        margin-top: 8px;
    }

    .nav-link.logout-link:hover {
        background: #FEF2F2;
        color: #DC2626;
    }

    /* Language Toggle */
    .language-toggle {
        display: flex;
        padding: 8px;
        gap: 4px;
        align-self: stretch;
        border-radius: 8px;
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
    }

    .lang-btn {
        flex: 1;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #6B7280;
        font-family: Arial;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .lang-btn.active {
        background: #FFFFFF;
        color: #4F46E5;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .lang-btn:hover:not(.active) {
        background: #F3F4F6;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .sidebar {
            width: 100%;
            height: auto;
            border-right: none;
            border-bottom: 1px solid #E5E7EB;
            padding: 20px;
            gap: 16px;
        }

        [dir="rtl"] .sidebar {
            border-left: none;
        }
    }
</style>

<aside class="sidebar">
    <div class="user-profile-section">
        <div class="welcome-label">Welcome</div>
        <div class="user-email-display">{{ Auth::user()->email ?? 'user@example.com' }}</div>
        <div class="profile-progress">
            <div class="progress-header">
                <span class="progress-label">Profile Completion</span>
                <span class="progress-percent">{{ $profileCompletion ?? 0 }}%</span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" style="width: {{ $profileCompletion ?? 0 }}%;"></div>
            </div>
        </div>
    </div>

    <nav class="nav-section">
        <a href="{{ route('setting.order') }}" class="nav-link {{ request()->routeIs('user.orders') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                <path
                    d="M11.4444 22.7186C11.7654 22.9029 12.1294 23 12.5 23C12.8706 23 13.2346 22.9029 13.5556 22.7186L20.9444 18.5177C21.2651 18.3336 21.5314 18.0688 21.7166 17.7499C21.9019 17.431 21.9996 17.0692 22 16.7009V8.29914C21.9996 7.9308 21.9019 7.56904 21.7166 7.25014C21.5314 6.93125 21.2651 6.66643 20.9444 6.48227L13.5556 2.2814C13.2346 2.09705 12.8706 2 12.5 2C12.1294 2 11.7654 2.09705 11.4444 2.2814L4.05556 6.48227C3.73494 6.66643 3.46865 6.93125 3.28338 7.25014C3.09811 7.56904 3.00038 7.9308 3 8.29914V16.7009C3.00038 17.0692 3.09811 17.431 3.28338 17.7499C3.46865 18.0688 3.73494 18.3336 4.05556 18.5177L11.4444 22.7186Z"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M13 23V13" stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M3 7L12 12L21 7" stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M8 4L17 9" stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span class="nav-link-text">Orders</span>
        </a>
        <a href="#}}" class="nav-link {{ request()->routeIs('user.returns') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                <path
                    d="M3 12.5C3 14.3789 3.55717 16.2156 4.60104 17.7779C5.64491 19.3402 7.12861 20.5578 8.86451 21.2769C10.6004 21.9959 12.5105 22.184 14.3534 21.8175C16.1962 21.4509 17.8889 20.5461 19.2175 19.2175C20.5461 17.8889 21.4509 16.1962 21.8175 14.3534C22.184 12.5105 21.9959 10.6004 21.2769 8.86451C20.5578 7.12861 19.3402 5.64491 17.7779 4.60104C16.2156 3.55717 14.3789 3 12.5 3C9.84417 3.00999 7.29502 4.04629 5.38556 5.89222L3 8.27778"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M3 3V8H8" stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span class="nav-link-text">Returns</span>
        </a>
        <a href="{{ route('wishlist.index') }}"
            class="nav-link {{ request()->routeIs('user.wishlist') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                <path
                    d="M2 9.8352C2.00002 8.65804 2.35447 7.50857 3.01654 6.53862C3.6786 5.56867 4.61713 4.82386 5.70818 4.40256C6.79922 3.98127 7.99145 3.90331 9.12739 4.17898C10.2633 4.45466 11.2896 5.07099 12.0705 5.94658C12.1255 6.00584 12.192 6.05308 12.2659 6.08537C12.3398 6.11767 12.4194 6.13433 12.5 6.13433C12.5805 6.13433 12.6602 6.11767 12.734 6.08537C12.8079 6.05308 12.8744 6.00584 12.9294 5.94658C13.7079 5.0653 14.7344 4.44379 15.8722 4.16476C17.01 3.88574 18.2051 3.96245 19.2986 4.38467C20.392 4.80689 21.3319 5.5546 21.9931 6.52829C22.6543 7.50198 23.0055 8.65545 22.9999 9.8352C22.9999 12.2576 21.4249 14.0665 19.8499 15.6533L14.0834 21.2736C13.8877 21.5 13.6465 21.6818 13.3757 21.8071C13.1049 21.9323 12.8108 21.9981 12.5129 22C12.2149 22.0019 11.92 21.9399 11.6477 21.8181C11.3753 21.6963 11.1319 21.5176 10.9334 21.2937L5.14999 15.6533C3.575 14.0665 2 12.2682 2 9.8352Z"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span class="nav-link-text">Wishlist</span>
            <span class="nav-badge">
                {{ $wishlistCount }} {{ $wishlistCount == 1 ? 'item' : 'items' }}
            </span>
        </a>

    </nav>

    <div class="nav-section">
        <div class="nav-section-label">MY ACCOUNT</div>
        <a href="{{ route('setting.viewprofile') }}"
            class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                <path
                    d="M20 22V20C20 18.9391 19.5485 17.9217 18.7447 17.1716C17.941 16.4214 16.8509 16 15.7143 16H9.28571C8.14907 16 7.05898 16.4214 6.25526 17.1716C5.45153 17.9217 5 18.9391 5 20V22"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                <path
                    d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span class="nav-link-text">Profile</span>
        </a>
        <a href="{{ route('addresses.index') }}"
            class="nav-link {{ request()->routeIs('user.addresses') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                <g clip-path="url(#clip0_384_87)">
                    <path
                        d="M21 10.4001C21 15.6428 15.1148 21.1029 13.1386 22.7892C12.9545 22.926 12.7303 23 12.5 23C12.2697 23 12.0455 22.926 11.8614 22.7892C9.88519 21.1029 4 15.6428 4 10.4001C4 8.17226 4.89553 6.03566 6.48959 4.46033C8.08365 2.88501 10.2457 2 12.5 2C14.7543 2 16.9163 2.88501 18.5104 4.46033C20.1045 6.03566 21 8.17226 21 10.4001Z"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </svg>
            <span class="nav-link-text">Addresses</span>
        </a>
        <a href="#}}" class="nav-link {{ request()->routeIs('user.payments') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25"
                fill="none">
                <path
                    d="M20.9 5H4.1C2.9402 5 2 5.95939 2 7.14286V17.8571C2 19.0406 2.9402 20 4.1 20H20.9C22.0598 20 23 19.0406 23 17.8571V7.14286C23 5.95939 22.0598 5 20.9 5Z"
                    stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M2 10H23" stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span class="nav-link-text">Payments</span>
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-section-label">OTHERS</div>
        <a href="{{ route('setting.notifications') }}"
            class="nav-link {{ request()->routeIs('user.notifications') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25"
                fill="none">
                <g clip-path="url(#clip0_384_117)">
                    <path
                        d="M11 22C11.2027 22.304 11.4942 22.5565 11.8453 22.7321C12.1964 22.9076 12.5946 23 13 23C13.4054 23 13.8036 22.9076 14.1547 22.7321C14.5058 22.5565 14.7973 22.304 15 22"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M3.27579 16.2144C3.13789 16.3671 3.04689 16.5571 3.01385 16.7611C2.98082 16.9651 3.00717 17.1745 3.0897 17.3636C3.17223 17.5528 3.30739 17.7137 3.47873 17.8266C3.65007 17.9396 3.85021 17.9998 4.05481 18H20.944C21.1486 18.0001 21.3488 17.9401 21.5202 17.8273C21.6917 17.7145 21.827 17.5539 21.9098 17.3648C21.9925 17.1758 22.0191 16.9665 21.9864 16.7624C21.9536 16.5584 21.8628 16.3684 21.7252 16.2155C20.3213 14.7531 18.8329 13.1989 18.8329 8.4C18.8329 6.70261 18.1656 5.07475 16.9779 3.87452C15.7901 2.67428 14.1792 2 12.4994 2C10.8197 2 9.20875 2.67428 8.02099 3.87452C6.83324 5.07475 6.16596 6.70261 6.16596 8.4C6.16596 13.1989 4.67654 14.7531 3.27579 16.2144Z"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </svg>
            <span class="nav-link-text">Notifications</span>
        </a>
        <a href="{{ route('setting.security') }}"
            class="nav-link {{ request()->routeIs('user.security') ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25"
                fill="none">
                <g clip-path="url(#clip0_384_123)">
                    <path
                        d="M19.8889 11H5.11111C3.94518 11 3 11.8954 3 13V20C3 21.1046 3.94518 22 5.11111 22H19.8889C21.0548 22 22 21.1046 22 20V13C22 11.8954 21.0548 11 19.8889 11Z"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M7 11V7C7 5.67392 7.52678 4.40215 8.46447 3.46447C9.40215 2.52678 10.6739 2 12 2C13.3261 2 14.5979 2.52678 15.5355 3.46447C16.4732 4.40215 17 5.67392 17 7V11"
                        stroke="#4F39F6" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </svg>
            <span class="nav-link-text">Security Settings</span>
        </a>
    </div>

    <a href="{{ route('logout') }}" class="nav-link logout-link"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
            <path d="M17 17L22 12L17 7" stroke="#364153" stroke-width="2.0837" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M22 13H9" stroke="#364153" stroke-width="2.0837" stroke-linecap="round"
                stroke-linejoin="round" />
            <path
                d="M9 22H5C4.46957 22 3.96086 21.7776 3.58579 21.3817C3.21071 20.9858 3 20.4488 3 19.8889V5.11111C3 4.55121 3.21071 4.01424 3.58579 3.61833C3.96086 3.22242 4.46957 3 5 3H9"
                stroke="#364153" stroke-width="2.0837" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <span class="nav-link-text">Sign out</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <form id="logout-form" action="#" method="POST" style="display: none;">
        @csrf
    </form>
</aside>
