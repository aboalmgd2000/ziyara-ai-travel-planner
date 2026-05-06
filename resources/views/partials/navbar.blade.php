<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500&display=swap');

/* ===== Base ===== */
#navbar {
    font-family: 'Inter', sans-serif;
    background: #fdf8f0;
    padding: 0 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid rgba(180,140,40,0.18);
    overflow: hidden;
}

/* شريط ذهبي-فيروزي علوي */
#navbar::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg,
        transparent 0%,
        #b8932a 20%,
        #e8c96a 50%,
        #2a9d8f 75%,
        transparent 100%
    );
}

/* خط سفلي خفيف */
#navbar::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(180,140,40,0.15), transparent);
}

/* ===== Logo ===== */
.nav-logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    line-height: 1;
    flex-shrink: 0;
}
.nav-logo-top {
    font-family: 'Cinzel', serif;
    font-size: 20px;
    font-weight: 700;
    color: #8b6914;
    letter-spacing: 2px;
}
.nav-logo-bar {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 3px;
}
.nav-logo-line {
    height: 1px;
    width: 20px;
    background: rgba(180,140,40,0.4);
    display: inline-block;
}
.nav-logo-sub {
    font-size: 7.5px;
    color: #2a9d8f;
    letter-spacing: 5px;
    text-transform: uppercase;
    font-family: 'Inter', sans-serif;
}

/* ===== Nav links ===== */
.nav-links {
    display: flex;
    align-items: center;
    gap: 2px;
    list-style: none;
    margin: 0;
    padding: 0;
}
.nav-links a {
    display: block;
    padding: 5px 10px;
    font-size: 13px;
    color: rgba(100,75,20,0.5);
    text-decoration: none;
    border-radius: 7px;
    transition: all 0.15s;
    white-space: nowrap;
    letter-spacing: 0.2px;
}
.nav-links a:hover {
    color: #8b6914;
    background: rgba(180,140,40,0.08);
}
.nav-links a.active {
    color: #8b6914;
    background: rgba(180,140,40,0.1);
    border: 0.5px solid rgba(180,140,40,0.22);
}
.nav-links a.ai-planner-link {
    color: #2a9d8f;
    font-weight: 500;
}
.nav-links a.ai-planner-link:hover {
    background: rgba(42,157,143,0.08);
    color: #0f6e56;
}

/* ===== Selects ===== */
.zn-selects {
    display: flex;
    gap: 5px;
    align-items: center;
}
.zn-select {
    background: rgba(180,140,40,0.06);
    border: 1px solid rgba(180,140,40,0.2);
    border-radius: 7px;
    color: rgba(100,75,20,0.65);
    font-family: 'Inter', sans-serif;
    font-size: 11.5px;
    padding: 5px 8px;
    cursor: pointer;
    outline: none;
    -webkit-appearance: none;
    appearance: none;
    transition: all 0.15s;
}
.zn-select:hover {
    background: rgba(180,140,40,0.12);
    color: #8b6914;
}

/* ===== Actions ===== */
.nav-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ===== User profile ===== */
.nav-profile-link {
    display: flex;
    align-items: center;
    gap: 9px;
    text-decoration: none;
}
.nav-profile-link img {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1.5px solid rgba(180,140,40,0.4);
    object-fit: cover;
}
.nav-username {
    font-size: 13px;
    color: rgba(100,75,20,0.75);
    font-weight: 400;
}
.nav-divider {
    width: 1px;
    height: 18px;
    background: rgba(180,140,40,0.2);
}

/* ===== Buttons ===== */
.btn-nav {
    font-family: 'Inter', sans-serif;
    font-size: 12.5px;
    font-weight: 500;
    padding: 7px 15px;
    border-radius: 7px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    letter-spacing: 0.2px;
    white-space: nowrap;
}
.btn-nav-login {
    background: rgba(180,140,40,0.07);
    color: rgba(100,75,20,0.7);
    border: 1px solid rgba(180,140,40,0.22);
}
.btn-nav-login:hover {
    background: rgba(180,140,40,0.13);
    color: #8b6914;
    border-color: rgba(180,140,40,0.38);
}
.btn-nav-cta {
    background: #b8932a;
    color: #fff;
    font-family: 'Cinzel', serif;
    font-size: 11.5px;
    letter-spacing: 0.6px;
}
.btn-nav-cta:hover { background: #8b6914; color: #fff; }

.btn-nav-admin {
    background: rgba(42,157,143,0.1);
    color: #0f6e56;
    border: 1px solid rgba(42,157,143,0.22);
}
.btn-nav-admin:hover { background: rgba(42,157,143,0.18); }

.btn-nav-partner {
    background: rgba(180,140,40,0.1);
    color: #8b6914;
    border: 1px solid rgba(180,140,40,0.25);
}
.btn-nav-partner:hover { background: rgba(180,140,40,0.18); }

/* ===== Logout ===== */
.btn-nav-logout {
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    color: rgba(185,28,28,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s;
    font-size: 18px;
    line-height: 1;
}
.btn-nav-logout:hover {
    background: rgba(185,28,28,0.07);
    color: #b91c1c;
}
</style>

<nav class="navbar" id="navbar">

    {{-- ===== Logo ===== --}}
    <a href="{{ route('home') }}" class="nav-logo">
        <span class="nav-logo-top">ZIYARA</span>
        <div class="nav-logo-bar">
            <span class="nav-logo-line"></span>
            <span class="nav-logo-sub">AI Travel</span>
            <span class="nav-logo-line"></span>
        </div>
    </a>

    {{-- ===== Links ===== --}}
    <ul class="nav-links">
        <li>
            <a href="{{ route('destinations.index') }}"
               class="{{ request()->routeIs('destinations.index') ? 'active' : '' }}">
                {{ __('msg.destinations') ?? 'Destinations' }}
            </a>
        </li>
        <li>
            <a href="{{ route('wishlist.index') }}">
                {{ __('msg.wishlist') ?? 'My Wishlist' }}
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#how-it-works">
                {{ __('msg.how_it_works') ?? 'How It Works' }}
            </a>
        </li>
        <li>
            <a href="{{ route('trips.index') }}"
               class="{{ request()->routeIs('trips.index') ? 'active' : '' }}">
                {{ __('msg.packages') ?? 'Packages' }}
            </a>
        </li>
        <li>
            <a href="{{ route('ai.planner') }}"
               class="ai-planner-link {{ request()->routeIs('ai.planner') ? 'active' : '' }}">
                {{ __('msg.planner') ?? 'AI Planner' }}
            </a>
        </li>

        {{-- Language & Currency --}}
        <li>
            <div class="zn-selects">
                <select class="zn-select" onchange="location.href='/lang/'+this.value">
                    <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>🇺🇸 EN</option>
                    <option value="it" {{ app()->getLocale() == 'it' ? 'selected' : '' }}>🇮🇹 IT</option>
                    <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>🇫🇷 FR</option>
                    <option value="es" {{ app()->getLocale() == 'es' ? 'selected' : '' }}>🇪🇸 ES</option>
                    <option value="ru" {{ app()->getLocale() == 'ru' ? 'selected' : '' }}>🇷🇺 RU</option>
                </select>
                <select class="zn-select" onchange="location.href='/set-currency/'+this.value">
                    <option value="USD" {{ session('currency') == 'USD' ? 'selected' : '' }}>USD $</option>
                    <option value="EUR" {{ session('currency') == 'EUR' ? 'selected' : '' }}>EUR €</option>
                    <option value="EGP" {{ session('currency') == 'EGP' ? 'selected' : '' }}>EGP ج.م</option>
                    <option value="SAR" {{ session('currency') == 'SAR' ? 'selected' : '' }}>SAR ر.س</option>
                </select>
            </div>
        </li>
    </ul>

    {{-- ===== Actions ===== --}}
    <div class="nav-actions">
        @auth
            <a href="{{ route('profile.index') }}" class="nav-profile-link">
                <img src="{{ auth()->user()->avatar
                    ? asset('storage/' . auth()->user()->avatar)
                    : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=b8932a&color=fff' }}"
                     alt="Profile">
                <span class="nav-username">{{ explode(' ', auth()->user()->name)[0] }}</span>
            </a>

            <div class="nav-divider"></div>

            @if(auth()->user()->role == 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-nav btn-nav-admin">
                    Admin Panel
                </a>

            @elseif(auth()->user()->role == 'partner')
                <a href="{{ route('partner.dashboard') }}" class="btn-nav btn-nav-partner">
                    {{ auth()->user()->partner_type == 'guide' ? 'My Trips' : 'Manage Hotel' }}
                </a>

            @else
                <a href="{{ route('customer.dashboard') }}" class="btn-nav btn-nav-login">
                    {{ __('msg.my_trips') ?? 'My Trips' }}
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn-nav-logout" title="Logout">
                    <i class='bx bx-log-out'></i>
                </button>
            </form>

        @else
            <a href="{{ route('login') }}" class="btn-nav btn-nav-login">
                {{ __('msg.login') ?? 'Log In' }}
            </a>
            <a href="{{ route('register') }}" class="btn-nav btn-nav-cta">
                {{ __('msg.get_started') ?? 'Get Started' }}
            </a>
        @endauth
    </div>

</nav>