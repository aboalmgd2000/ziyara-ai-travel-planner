@extends('layouts.frontend')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Outfit:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --gold:     #B8920A;
    --gold-2:   #D4AC45;
    --gold-3:   #E8CB6A;
    --gold-4:   #F5E4A8;
    --gold-5:   #FBF3D5;
    --ink:      #1A1810;
    --ink-2:    #3A3520;
    --ink-3:    #7A7560;
    --ink-4:    #C5C0A8;
    --cream:    #F9F5EC;
    --white:    #FFFEFB;
    --green:    #1A6B45;
    --green-bg: #E8F5EE;
    --amber:    #B85309;
    --amber-bg: #FEF3E2;
    --sidebar-w: 240px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.zp-root {
    font-family: 'Outfit', sans-serif;
    background: var(--cream);
    color: var(--ink);
    min-height: 100vh;
    display: grid;
    grid-template-columns: var(--sidebar-w) 1fr;
}

/* ═══════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════ */
.zp-sidebar {
    background: var(--ink);
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow: hidden;
}

.zp-sb-top {
    padding: 28px 22px 24px;
    border-bottom: 1px solid rgba(255,255,255,0.07);
}

.zp-sb-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--gold-3);
    letter-spacing: 0.03em;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.zp-logo-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,146,10,0.2);
}

.zp-sb-profile {
    display: flex;
    align-items: center;
    gap: 12px;
}

.zp-sb-avatar {
    width: 46px; height: 46px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--gold), var(--gold-2));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--ink);
    flex-shrink: 0;
    border: 1.5px solid rgba(184,146,10,0.4);
}

.zp-sb-name {
    font-size: 0.88rem;
    font-weight: 600;
    color: #fff;
    line-height: 1.2;
}

.zp-sb-role {
    font-size: 0.65rem;
    color: rgba(255,255,255,0.4);
    font-family: 'JetBrains Mono', monospace;
    letter-spacing: 0.1em;
    margin-top: 2px;
}

/* Rating strip — guide only */
.zp-sb-rating {
    margin: 18px 22px 0;
    background: rgba(184,146,10,0.1);
    border: 1px solid rgba(184,146,10,0.2);
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.zp-rating-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gold-3);
    line-height: 1;
}

.zp-rating-sub {
    font-size: 0.6rem;
    color: rgba(255,255,255,0.35);
    font-family: 'JetBrains Mono', monospace;
    letter-spacing: 0.1em;
    margin-top: 3px;
}

.zp-rating-bar-wrap {
    flex: 1;
    background: rgba(184,146,10,0.15);
    border-radius: 6px;
    height: 4px;
    margin-left: 6px;
    position: relative;
}

.zp-rating-bar-fill {
    position: absolute;
    left: 0; top: 0; bottom: 0;
    background: var(--gold);
    border-radius: 6px;
}

/* Nav */
.zp-sb-nav {
    padding: 20px 14px;
    flex: 1;
    overflow-y: auto;
}

.zp-nav-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.2);
    padding: 0 10px;
    margin-bottom: 8px;
    margin-top: 18px;
    display: block;
}

.zp-nav-label:first-child { margin-top: 0; }

.zp-nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 0.84rem;
    font-weight: 500;
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    transition: all 0.18s;
    margin-bottom: 2px;
    cursor: pointer;
    border: 1px solid transparent;
}

.zp-nav-item:hover {
    background: rgba(255,255,255,0.05);
    color: rgba(255,255,255,0.8);
}

.zp-nav-item.active {
    background: rgba(184,146,10,0.15);
    color: var(--gold-3);
    border-color: rgba(184,146,10,0.2);
}

.zp-nav-icon {
    width: 28px; height: 28px;
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.78rem;
    background: rgba(255,255,255,0.05);
    flex-shrink: 0;
}

.zp-nav-item.active .zp-nav-icon { background: rgba(184,146,10,0.2); }

.zp-nav-badge {
    margin-left: auto;
    background: var(--gold);
    color: var(--ink);
    font-size: 0.6rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 50px;
    font-family: 'JetBrains Mono', monospace;
}

/* ═══════════════════════════════════════
   MAIN
═══════════════════════════════════════ */
.zp-main {
    padding: 32px 32px 56px;
    overflow-x: hidden;
}

/* Topbar */
.zp-topbar {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 32px;
}

.zp-tb-eyebrow {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.6rem;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.zp-tb-eyebrow::before {
    content: '';
    display: inline-block;
    width: 20px; height: 1px;
    background: var(--gold);
    opacity: 0.5;
}

.zp-tb-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.02em;
    line-height: 1.1;
}

.zp-tb-title em { font-style: italic; color: var(--gold); }

.zp-tb-sub {
    font-size: 0.85rem;
    color: var(--ink-3);
    margin-top: 6px;
}

.zp-tb-sub strong { color: var(--ink-2); font-weight: 600; }

.zp-tb-date {
    text-align: right;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.7rem;
    color: var(--ink-3);
    letter-spacing: 0.06em;
    line-height: 1.7;
}

/* ═══════════════════════════════════════
   BENTO STATS
═══════════════════════════════════════ */
.zp-bento {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 28px;
}

.zp-bcard {
    background: var(--white);
    border: 1px solid rgba(26,24,16,0.08);
    border-radius: 18px;
    padding: 22px;
    position: relative;
    overflow: hidden;
    transition: transform 0.22s, box-shadow 0.22s;
}

.zp-bcard:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(26,24,16,0.08);
}

.zp-bcard::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 0 0 18px 18px;
}

.bc-total::after     { background: linear-gradient(90deg, var(--gold-3), var(--gold)); }
.bc-confirmed::after { background: linear-gradient(90deg, #4ECBA0, #1A6B45); }
.bc-pending::after   { background: linear-gradient(90deg, #F5C875, var(--amber)); }

.zp-bcard-icon {
    width: 38px; height: 38px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem;
    margin-bottom: 14px;
}

.bc-total .zp-bcard-icon     { background: var(--gold-5); color: var(--gold); }
.bc-confirmed .zp-bcard-icon { background: var(--green-bg); color: var(--green); }
.bc-pending .zp-bcard-icon   { background: var(--amber-bg); color: var(--amber); }

.zp-bcard-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.1rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1;
    letter-spacing: -0.03em;
}

.zp-bcard-lbl {
    font-size: 0.7rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 600;
    color: var(--ink-3);
    margin-top: 4px;
}

.zp-bcard-badge {
    position: absolute;
    top: 18px; right: 18px;
    font-size: 0.62rem;
    font-family: 'JetBrains Mono', monospace;
    padding: 3px 8px;
    border-radius: 50px;
}

.bc-total .zp-bcard-badge     { background: var(--gold-5); color: var(--gold); }
.bc-confirmed .zp-bcard-badge { background: var(--green-bg); color: var(--green); }
.bc-pending .zp-bcard-badge   { background: var(--amber-bg); color: var(--amber); }

/* ═══════════════════════════════════════
   TABLE CARD
═══════════════════════════════════════ */
.zp-table-card {
    background: var(--white);
    border: 1px solid rgba(26,24,16,0.07);
    border-radius: 20px;
    overflow: hidden;
}

.zp-tc-goldbar {
    height: 3px;
    background: linear-gradient(90deg, var(--gold-4), var(--gold-3), var(--gold), var(--gold-3), var(--gold-4));
}

.zp-tc-header {
    padding: 20px 26px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(26,24,16,0.06);
}

.zp-tc-hd-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.zp-tc-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: var(--gold-5);
    border: 1px solid rgba(184,146,10,0.2);
    display: flex; align-items: center; justify-content: center;
    color: var(--gold);
    font-size: 0.9rem;
}

.zp-tc-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--ink);
}

.zp-tc-sub {
    font-size: 0.75rem;
    color: var(--ink-3);
    margin-top: 2px;
}

.zp-tc-pill {
    background: var(--gold-5);
    border: 1px solid rgba(184,146,10,0.25);
    color: var(--gold);
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    font-weight: 500;
    letter-spacing: 0.1em;
    padding: 5px 14px;
    border-radius: 50px;
}

/* ═══════════════════════════════════════
   TABLE
═══════════════════════════════════════ */
.zp-table {
    width: 100%;
    border-collapse: collapse;
}

.zp-table thead th {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.57rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 500;
    padding: 13px 18px;
    background: rgba(249,245,236,0.7);
    border-bottom: 1px solid rgba(26,24,16,0.06);
    white-space: nowrap;
}

.zp-table thead th:first-child { padding-left: 26px; }
.zp-table thead th:last-child  { padding-right: 26px; text-align: center; }

.zp-table tbody tr {
    border-bottom: 1px solid rgba(26,24,16,0.04);
    transition: background 0.18s;
}

.zp-table tbody tr:last-child { border-bottom: none; }
.zp-table tbody tr:hover { background: rgba(249,245,236,0.6); }

.zp-table tbody td {
    padding: 16px 18px;
    vertical-align: middle;
}

.zp-table tbody td:first-child { padding-left: 26px; }
.zp-table tbody td:last-child  { padding-right: 26px; }

/* Tourist */
.zp-tourist {
    display: flex; align-items: center; gap: 11px;
}

.zp-tourist-av {
    width: 38px; height: 38px;
    border-radius: 11px;
    background: var(--ink);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 600;
    flex-shrink: 0;
    border: 1.5px solid rgba(26,24,16,0.12);
    transition: border-color 0.2s;
}

.zp-table tbody tr:hover .zp-tourist-av { border-color: var(--gold-2); }

.zp-tourist-name  { font-size: 0.85rem; font-weight: 600; color: var(--ink); }
.zp-tourist-email { font-size: 0.73rem; color: var(--ink-3); margin-top: 1px; }

/* Destination */
.zp-dest-tag {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--cream);
    border: 1px solid rgba(26,24,16,0.1);
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--ink-2);
    white-space: nowrap;
}

.zp-dest-tag i { color: #E05C6A; font-size: 0.65rem; }

/* Timing */
.zp-date {
    font-size: 0.83rem;
    font-weight: 600;
    color: var(--ink);
    display: flex; align-items: center; gap: 5px;
}

.zp-date i { color: var(--gold); font-size: 0.7rem; }

.zp-guests {
    font-size: 0.73rem;
    color: var(--ink-3);
    margin-top: 3px;
    display: flex; align-items: center; gap: 4px;
}

/* Notes */
.zp-notes {
    max-width: 230px;
    background: var(--cream);
    border-left: 3px solid var(--gold-3);
    border-radius: 0 8px 8px 0;
    padding: 9px 12px;
    font-size: 0.76rem;
    color: var(--ink-2);
    line-height: 1.55;
    max-height: 72px;
    overflow-y: auto;
}

.zp-notes::-webkit-scrollbar { width: 3px; }
.zp-notes::-webkit-scrollbar-thumb { background: var(--gold-4); border-radius: 3px; }

.zp-notes-lbl {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 3px;
    display: block;
}

/* Status */
.zp-status {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 0.67rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    white-space: nowrap;
}

.zp-s-confirmed { background: var(--green-bg); color: var(--green); border: 1px solid rgba(26,107,69,0.18); }
.zp-s-pending   { background: var(--amber-bg); color: var(--amber); border: 1px solid rgba(184,83,9,0.18); }

.zp-s-dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: currentColor;
    animation: sdot 2s infinite;
}

@keyframes sdot {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.4; transform:scale(.6); }
}

/* Actions */
.zp-acts {
    display: flex; align-items: center; justify-content: center; gap: 6px;
}

.zp-act-btn {
    width: 32px; height: 32px;
    border-radius: 9px;
    border: 1px solid rgba(26,24,16,0.1);
    background: var(--cream);
    color: var(--ink-2);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.18s;
}

.zp-act-btn:hover {
    background: var(--gold-5);
    border-color: rgba(184,146,10,0.3);
    color: var(--gold);
    transform: translateY(-2px);
}

/* Empty state */
.zp-empty {
    padding: 72px 0;
    text-align: center;
}

.zp-empty-icon {
    width: 60px; height: 60px;
    border-radius: 16px;
    background: var(--gold-5);
    border: 1px solid rgba(184,146,10,0.2);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    font-size: 1.5rem;
    color: var(--gold);
}

.zp-empty h4 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 8px;
}

.zp-empty p { font-size: 0.86rem; color: var(--ink-3); }

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 900px) {
    .zp-root { grid-template-columns: 1fr; }
    .zp-sidebar { display: none; }
    .zp-bento { grid-template-columns: 1fr 1fr; }
    .zp-bento .zp-bcard:last-child { grid-column: span 2; }
}

@media (max-width: 600px) {
    .zp-main { padding: 20px 16px 40px; }
    .zp-bento { grid-template-columns: 1fr; }
    .zp-bento .zp-bcard:last-child { grid-column: span 1; }
    .zp-topbar { flex-direction: column; gap: 10px; }
}
</style>

<div class="zp-root">

    {{-- ══════════════════════
         SIDEBAR
    ══════════════════════ --}}
    <aside class="zp-sidebar">

        <div class="zp-sb-top">
            {{-- Logo --}}
            <div class="zp-sb-logo">
                <div class="zp-logo-dot"></div>
                ZiyaraPath
            </div>

            {{-- Profile --}}
            <div class="zp-sb-profile">
                @if(isset($guide))
                    <div class="zp-sb-avatar">
                        {{ strtoupper(substr($guide->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="zp-sb-name">Capt. {{ $guide->name }}</div>
                        <div class="zp-sb-role">GUIDE · {{ strtoupper($guide->destination->name) }}</div>
                    </div>
                @elseif(isset($hotel))
                    <div class="zp-sb-avatar">
                        {{ strtoupper(substr($hotel->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="zp-sb-name">{{ $hotel->name }}</div>
                        <div class="zp-sb-role">HOTEL · {{ strtoupper($hotel->destination->name) }}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Rating — guide only --}}
        @if(isset($guide))
        <div class="zp-sb-rating">
            <div>
                <div class="zp-rating-num">{{ $guide->rating }} ★</div>
                <div class="zp-rating-sub">{{ $guide->reviews_count }} REVIEWS</div>
            </div>
            <div class="zp-rating-bar-wrap">
                <div class="zp-rating-bar-fill"
                     style="width: {{ ($guide->rating / 5) * 100 }}%">
                </div>
            </div>
        </div>
        @endif

      

    </aside>

    {{-- ══════════════════════
         MAIN
    ══════════════════════ --}}
    <main class="zp-main">

        {{-- Topbar --}}
        <div class="zp-topbar">
            <div>
                <div class="zp-tb-eyebrow">
                    @if(isset($guide)) Guide Portal @elseif(isset($hotel)) Hotel Portal @endif
                </div>

                @if(isset($guide))
                    <h1 class="zp-tb-title">
                        Welcome back, <em>Capt. {{ $guide->name }}</em>
                    </h1>
                    <p class="zp-tb-sub">
                        Managing your tours in
                        <strong>{{ $guide->destination->name }}</strong>
                    </p>
                @elseif(isset($hotel))
                    <h1 class="zp-tb-title">
                        <em>{{ $hotel->name }}</em>
                    </h1>
                    <p class="zp-tb-sub">
                        Managing reservations for the
                        <strong>{{ $hotel->destination->name }}</strong> branch.
                    </p>
                @endif
            </div>

            <div class="zp-tb-date">
                <div style="font-size:0.82rem;color:var(--ink-2);font-weight:600;">
                    {{ now()->format('l') }}
                </div>
                {{ now()->format('d M, Y') }}
            </div>
        </div>

        {{-- Bento stats --}}
        <div class="zp-bento">
            <div class="zp-bcard bc-total">
                <span class="zp-bcard-badge">All</span>
                <div class="zp-bcard-icon"><i class="fas fa-inbox"></i></div>
                <div class="zp-bcard-num">{{ $bookings->count() }}</div>
                <div class="zp-bcard-lbl">Total Requests</div>
            </div>
            <div class="zp-bcard bc-confirmed">
                <span class="zp-bcard-badge">Active</span>
                <div class="zp-bcard-icon"><i class="fas fa-circle-check"></i></div>
                <div class="zp-bcard-num">{{ $bookings->where('status','Confirmed')->count() }}</div>
                <div class="zp-bcard-lbl">Confirmed</div>
            </div>
            <div class="zp-bcard bc-pending">
                <span class="zp-bcard-badge">Review</span>
                <div class="zp-bcard-icon"><i class="fas fa-clock"></i></div>
                <div class="zp-bcard-num">{{ $bookings->where('status','Pending')->count() }}</div>
                <div class="zp-bcard-lbl">Pending</div>
            </div>
        </div>

        {{-- Table card --}}
        <div class="zp-table-card">

            <div class="zp-tc-goldbar"></div>

            <div class="zp-tc-header">
                <div class="zp-tc-hd-left">
                    <div class="zp-tc-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <div>
                        <div class="zp-tc-title">Booking Requests</div>
                        <div class="zp-tc-sub">Review tourists and contact them for upcoming trips</div>
                    </div>
                </div>
                <div class="zp-tc-pill">{{ $bookings->count() }} Requests</div>
            </div>

            <div style="overflow-x:auto;">
                <table class="zp-table">
                    <thead>
                        <tr>
                            <th>Tourist</th>
                            <th>Destination</th>
                            <th>Trip Timing</th>
                            <th>AI Plan Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>

                            {{-- Tourist --}}
                            <td>
                                <div class="zp-tourist">
                                    <div class="zp-tourist-av">
                                        {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="zp-tourist-name">{{ $booking->user->name }}</div>
                                        <div class="zp-tourist-email">{{ $booking->user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Destination --}}
                            <td>
                                <span class="zp-dest-tag">
                                    <i class="fas fa-map-pin"></i>
                                    {{ $booking->destination->name }}
                                </span>
                            </td>

                            {{-- Timing --}}
                            <td>
                                <div class="zp-date">
                                    <i class="far fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}
                                </div>
                                <div class="zp-guests">
                                    <i class="fas fa-users"></i>
                                    {{ $booking->guests_count }}
                                    {{ $booking->guests_count == 1 ? 'Person' : 'Persons' }}
                                </div>
                            </td>

                            {{-- Notes --}}
                            <td>
                                <div class="zp-notes">
                                    <span class="zp-notes-lbl">AI Details</span>
                                    {!! nl2br(e($booking->notes)) !!}
                                </div>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if(strtolower($booking->status) == 'confirmed')
                                    <span class="zp-status zp-s-confirmed">
                                        <span class="zp-s-dot"></span>
                                        Confirmed
                                    </span>
                                @else
                                    <span class="zp-status zp-s-pending">
                                        <span class="zp-s-dot"></span>
                                        {{ $booking->status }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="zp-acts">
                                    <a href="mailto:{{ $booking->user->email }}"
                                       class="zp-act-btn"
                                       title="Email Tourist">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <button class="zp-act-btn" title="Download Details">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="zp-empty">
                                    <div class="zp-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>
                                    <h4>No Requests Yet</h4>
                                    <p>No new booking requests at the moment. Check back soon!</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>{{-- end table card --}}

    </main>

</div>{{-- end zp-root --}}
@endsection