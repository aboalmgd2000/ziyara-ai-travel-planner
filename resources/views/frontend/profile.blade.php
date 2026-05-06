@extends('layouts.frontend')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:wght@300;400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
    :root {
        --gold:        #b8932a;
        --gold-light:  #e8c96a;
        --gold-dim:    rgba(180,140,40,0.4);
        --cream:       #fdf8f0;
        --cream-2:     #f7f0e3;
        --cream-3:     #f0e8d5;
        --hero-bg:     #f5ead0;
        --line:        rgba(180,140,40,0.18);
        --text-hi:     #2c1f06;
        --text-mid:    #6b5530;
        --text-lo:     #a89060;
        --teal:        #2a9d8f;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    .zp-page {
        min-height: 100vh;
        background: var(--cream);
        padding: 100px 0 80px;
        font-family: 'DM Sans', sans-serif;
        position: relative;
        overflow: hidden;
    }

    /* Ambient blobs */
    .zp-page::before {
        content: '';
        position: fixed;
        top: -15%;
        right: -8%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(200,160,40,0.07) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }
    .zp-page::after {
        content: '';
        position: fixed;
        bottom: -15%;
        left: -8%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(42,157,143,0.05) 0%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .zp-container {
        max-width: 940px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }

    /* ── CARD ── */
    .zp-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 4px 40px rgba(180,140,40,0.08);
        animation: fadeUp 0.7s cubic-bezier(0.16,1,0.3,1) both;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── HERO BAND ── */
    .zp-hero {
        position: relative;
        height: 180px;
        background:
            repeating-linear-gradient(
                -45deg,
                transparent,
                transparent 40px,
                rgba(180,140,40,0.04) 40px,
                rgba(180,140,40,0.04) 41px
            ),
            linear-gradient(135deg, #f5ead0 0%, #eedeb8 50%, #e8d5a0 100%);
        display: flex;
        align-items: flex-start;
        padding: 32px 48px 0;
        border-bottom: 1px solid var(--line);
    }

    .zp-hero-ornament {
        position: absolute;
        top: 32px;
        right: 48px;
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0.55;
    }
    .zp-hero-ornament span {
        display: block;
        width: 38px;
        height: 1px;
        background: var(--gold);
    }
    .zp-hero-diamond {
        width: 9px;
        height: 9px;
        background: var(--gold);
        transform: rotate(45deg);
        border-radius: 1px;
        display: inline-block;
    }

    .zp-wordmark {
        font-family: 'Cinzel', serif;
        font-size: 11px;
        letter-spacing: 0.35em;
        text-transform: uppercase;
        color: var(--gold);
        position: relative;
        z-index: 1;
    }

    /* ── IDENTITY ROW ── */
    .zp-identity {
        display: flex;
        align-items: flex-end;
        gap: 28px;
        padding: 0 48px 36px;
        border-bottom: 1px solid var(--line);
    }

    .zp-avatar-wrap {
        margin-top: -70px;
        position: relative;
        flex-shrink: 0;
    }

    .zp-avatar-ring {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        padding: 4px;
        background: linear-gradient(135deg, var(--gold), #e8c96a);
        box-shadow: 0 0 0 6px #fff, 0 12px 40px rgba(180,140,40,0.2);
        animation: fadeUp 0.9s 0.1s cubic-bezier(0.16,1,0.3,1) both;
    }

    .zp-avatar-ring img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }

    .zp-cam-btn {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--gold);
        color: #fff;
        border: 3px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.25s, background 0.25s;
    }
    .zp-cam-btn:hover { background: var(--gold-light); transform: scale(1.1); }
    .zp-cam-btn i { font-size: 15px; }

    .zp-identity-text {
        padding-bottom: 6px;
        animation: fadeUp 0.9s 0.2s cubic-bezier(0.16,1,0.3,1) both;
    }

    .zp-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.6rem;
        font-weight: 600;
        color: var(--text-hi);
        letter-spacing: 0.01em;
        line-height: 1;
        margin-bottom: 12px;
    }

    .zp-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: transparent;
        border: 1px solid var(--gold-dim);
        border-radius: 4px;
        padding: 4px 14px;
        font-size: 0.7rem;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 500;
    }
    .zp-badge::before {
        content: '';
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--gold);
        display: block;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.3; }
    }

    /* ── FORM BODY ── */
    .zp-form-body {
        padding: 44px 48px 52px;
        animation: fadeUp 0.9s 0.3s cubic-bezier(0.16,1,0.3,1) both;
    }

    .zp-section-label {
        font-family: 'Cinzel', serif;
        font-size: 9px;
        letter-spacing: 0.3em;
        text-transform: uppercase;
        color: var(--text-lo);
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .zp-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
        display: block;
    }

    .zp-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px 32px;
        margin-bottom: 20px;
    }

    @media (max-width: 640px) {
        .zp-grid { grid-template-columns: 1fr; }
        .zp-hero, .zp-identity, .zp-form-body { padding-left: 24px; padding-right: 24px; }
        .zp-hero-ornament { right: 24px; }
        .zp-name { font-size: 2rem; }
        .zp-grid .span-2 { grid-column: span 1; }
    }

    .zp-field {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .zp-field.span-2 { grid-column: span 2; }

    .zp-field label {
        font-size: 9.5px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--text-lo);
        font-weight: 500;
    }

    .zp-field input,
    .zp-field select {
        width: 100%;
        background: var(--cream);
        border: 1px solid rgba(180,140,40,0.2);
        border-radius: 10px;
        padding: 14px 18px;
        color: var(--text-hi);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
        -webkit-appearance: none;
    }

    .zp-field input::placeholder { color: var(--text-lo); }

    .zp-field input:hover,
    .zp-field select:hover {
        border-color: rgba(180,140,40,0.35);
    }

    .zp-field input:focus,
    .zp-field select:focus {
        border-color: var(--gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(180,140,40,0.08);
    }

    .zp-field select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23b8932a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 18px center;
        padding-right: 44px;
        cursor: pointer;
    }

    .zp-field select option {
        background: #fff;
        color: var(--text-hi);
    }

    /* ── DIVIDER ── */
    .zp-divider {
        height: 1px;
        background: var(--line);
        margin: 36px 0;
    }

    /* ── FOOTER ACTIONS ── */
    .zp-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 44px;
    }

    .zp-btn-ghost {
        background: transparent;
        border: 1px solid rgba(180,140,40,0.22);
        border-radius: 10px;
        color: var(--text-lo);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        letter-spacing: 0.08em;
        padding: 13px 28px;
        cursor: pointer;
        transition: border-color 0.2s, color 0.2s;
    }
    .zp-btn-ghost:hover { border-color: var(--gold); color: var(--text-mid); }

    .zp-btn-save {
        position: relative;
        background: linear-gradient(135deg, #b8932a 0%, #9a7820 100%);
        border: none;
        border-radius: 10px;
        color: #fff;
        font-family: 'Cinzel', serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        padding: 14px 48px;
        cursor: pointer;
        overflow: hidden;
        transition: transform 0.25s, box-shadow 0.25s;
        box-shadow: 0 4px 16px rgba(180,140,40,0.2);
    }
    .zp-btn-save::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
        pointer-events: none;
    }
    .zp-btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(180,140,40,0.3);
    }
    .zp-btn-save:active { transform: translateY(0); }

    /* ── TOAST ── */
    .zp-toast {
        position: fixed;
        top: 100px;
        right: 32px;
        background: #fff;
        border: 1px solid var(--gold-dim);
        border-radius: 12px;
        padding: 14px 22px;
        color: var(--gold);
        font-size: 0.875rem;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 9999;
        box-shadow: 0 8px 32px rgba(180,140,40,0.15);
        animation: slideIn 0.4s ease, fadeAway 0.4s 3s ease forwards;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(24px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeAway {
        to { opacity: 0; transform: translateY(-8px); }
    }
</style>

{{-- Toast --}}
@if(session('success'))
<div class="zp-toast">
    <i class='bx bx-check-circle'></i>
    {{ session('success') }}
</div>
@endif

<div class="zp-page">
    <div class="zp-container">
        <div class="zp-card">

            {{-- Hero Band --}}
            <div class="zp-hero">
                <span class="zp-wordmark">Ziyara — Member Profile</span>
                <div class="zp-hero-ornament">
                    <span></span>
                    <span class="zp-hero-diamond"></span>
                    <span></span>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Identity Row --}}
                <div class="zp-identity">
                    <div class="zp-avatar-wrap">
                        <div class="zp-avatar-ring">
                            <img src="{{ auth()->user()->avatar
                                ? asset('storage/'.auth()->user()->avatar)
                                : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=f5ead0&color=b8932a&size=280' }}"
                                id="profileImage" alt="Profile photo">
                        </div>
                        <label for="imageUpload" class="zp-cam-btn" title="Change photo">
                            <i class='bx bxs-camera'></i>
                        </label>
                        <input type="file" id="imageUpload" name="avatar" hidden accept="image/*" onchange="loadFile(event)">
                    </div>

                    <div class="zp-identity-text">
                        <h1 class="zp-name">{{ auth()->user()->name }}</h1>
                        <div class="zp-badge">{{ auth()->user()->role }}</div>
                    </div>
                </div>

                {{-- Form Fields --}}
                <div class="zp-form-body">

                    <div class="zp-section-label">Personal Information</div>

                    <div class="zp-grid">
                        <div class="zp-field">
                            <label>Full Name</label>
                            <input type="text" name="name"
                                value="{{ old('name', auth()->user()->name) }}"
                                required placeholder="Your full name">
                        </div>

                        <div class="zp-field">
                            <label>Email Address</label>
                            <input type="email" name="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                required placeholder="you@example.com">
                        </div>

                        <div class="zp-field">
                            <label>Phone Number</label>
                            <input type="text" name="phone"
                                value="{{ old('phone', auth()->user()->phone) }}"
                                placeholder="+20 1xx xxxx xxx">
                        </div>

                        <div class="zp-field">
                            <label>Nationality</label>
                            <input type="text" name="nationality"
                                value="{{ old('nationality', auth()->user()->nationality) }}"
                                placeholder="e.g. Egyptian, Italian">
                        </div>
                    </div>

                    <div class="zp-divider"></div>
                    <div class="zp-section-label">Location &amp; Preferences</div>

                    <div class="zp-grid">
                        <div class="zp-field">
                            <label>Current Location</label>
                            <input type="text" name="address"
                                value="{{ old('address', auth()->user()->address) }}"
                                placeholder="City, Country">
                        </div>

                        <div class="zp-field">
                            <label>Date of Birth</label>
                            <input type="date" name="birth_date"
                                value="{{ old('birth_date', auth()->user()->birth_date) }}">
                        </div>

                        <div class="zp-field span-2">
                            <label>Preferred Language</label>
                            <select name="language">
                                @foreach(['English','Arabic','French','German','Spanish'] as $lang)
                                    <option value="{{ $lang }}" {{ auth()->user()->language == $lang ? 'selected' : '' }}>
                                        {{ $lang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="zp-actions">
                        <button type="button" class="zp-btn-ghost" onclick="history.back()">Discard</button>
                        <button type="submit" class="zp-btn-save">Save Changes</button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

<script>
    var loadFile = function(event) {
        var img = document.getElementById('profileImage');
        var src = URL.createObjectURL(event.target.files[0]);
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s';
        setTimeout(function() {
            img.src = src;
            img.style.opacity = '1';
        }, 150);
        img.onload = function() { URL.revokeObjectURL(src); };
    };
</script>

@endsection