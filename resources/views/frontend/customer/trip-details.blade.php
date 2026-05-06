@extends('layouts.frontend')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400;1,600&family=DM+Mono:wght@300;400;500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ═══════════════════════════════
   TOKENS
═══════════════════════════════ */
:root {
    --bg:       #F8F5EF;
    --surface:  #FFFFFF;
    --s2:       #F2EDE3;
    --s3:       #EAE3D2;
    --gold:     #C09A2F;
    --gold-lt:  #E8CB6A;
    --gold-glow:rgba(192,154,47,0.18);
    --gold-ln:  rgba(192,154,47,0.22);
    --ink:      #161820;
    --ink-2:    #353848;
    --ink-3:    #7A7F96;
    --green:    #0B6B4A;
    --green-bg: #E6F5EE;
    --amber:    #B45309;
    --amber-bg: #FEF3C7;
    --sh-sm:    0 2px 14px rgba(22,24,32,0.06);
    --sh-md:    0 10px 36px rgba(22,24,32,0.09);
    --sh-lg:    0 24px 64px rgba(22,24,32,0.12);
    --sh-gold:  0 12px 40px rgba(192,154,47,0.2);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ═══════════════════════════════
   PAGE
═══════════════════════════════ */
.ztp-page {
    background: var(--bg);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

/* Dot grid */
.ztp-page::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: radial-gradient(rgba(22,24,32,0.055) 1px, transparent 1px);
    background-size: 30px 30px;
    pointer-events: none;
    z-index: 0;
}

/* Ambient glow */
.ztp-glow {
    position: fixed;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    z-index: 0;
}
.ztp-glow-1 {
    width: 700px; height: 500px;
    top: -180px; right: -140px;
    background: radial-gradient(ellipse, rgba(192,154,47,0.10), transparent 70%);
}
.ztp-glow-2 {
    width: 500px; height: 500px;
    bottom: 10%; left: -120px;
    background: radial-gradient(ellipse, rgba(192,154,47,0.07), transparent 70%);
}

/* ═══════════════════════════════
   HERO SECTION
═══════════════════════════════ */
.ztp-hero {
    position: relative;
    z-index: 1;
    padding: 130px 0 0;
}

.ztp-hero-inner {
    max-width: 1060px;
    margin: 0 auto;
    padding: 0 36px;
}

/* Eyebrow */
.ztp-eyebrow {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
    opacity: 0;
    transform: translateY(16px);
    animation: fadeUp 0.7s 0.1s cubic-bezier(0.16,1,0.3,1) forwards;
}

.ztp-eyebrow-line { width: 40px; height: 1px; background: var(--gold-ln); }

.ztp-eyebrow span {
    font-family: 'DM Mono', monospace;
    font-size: 0.65rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 400;
}

.ztp-eyebrow-pill {
    background: var(--gold-glow);
    border: 1px solid var(--gold-ln);
    border-radius: 50px;
    padding: 3px 14px;
    font-family: 'DM Mono', monospace;
    font-size: 0.65rem;
    letter-spacing: 0.16em;
    color: var(--gold);
    margin-left: 4px;
}

/* Hero Title */
.ztp-hero-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2.8rem, 7vw, 5.2rem);
    font-weight: 600;
    color: var(--ink);
    line-height: 1.08;
    letter-spacing: -0.025em;
    margin-bottom: 28px;
    overflow: hidden;
}

.ztp-hero-title .word {
    display: inline-block;
    opacity: 0;
    transform: translateY(46px) rotate(1deg);
    animation: wordReveal 0.9s cubic-bezier(0.16,1,0.3,1) forwards;
    margin-right: 0.22em;
}

.ztp-hero-title .word:nth-child(1)  { animation-delay: 0.18s; }
.ztp-hero-title .word:nth-child(2)  { animation-delay: 0.27s; }
.ztp-hero-title .word:nth-child(3)  { animation-delay: 0.36s; }
.ztp-hero-title .word:nth-child(4)  { animation-delay: 0.45s; }
.ztp-hero-title .word:nth-child(5)  { animation-delay: 0.54s; }
.ztp-hero-title .word:nth-child(6)  { animation-delay: 0.63s; }

.ztp-hero-title em {
    font-style: italic;
    color: var(--gold);
}

/* Hero meta strip — boarding pass style */
.ztp-meta-strip {
    display: flex;
    align-items: stretch;
    gap: 0;
    background: var(--surface);
    border: 1px solid rgba(22,24,32,0.07);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 0;
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 0.8s 0.65s cubic-bezier(0.16,1,0.3,1) forwards;
    box-shadow: var(--sh-sm);
    position: relative;
}

.ztp-meta-cell {
    padding: 22px 30px;
    flex: 1;
    border-right: 1px dashed rgba(22,24,32,0.1);
    position: relative;
}
.ztp-meta-cell:last-child { border-right: none; }

.ztp-meta-lbl {
    font-family: 'DM Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: 7px;
    display: block;
}

.ztp-meta-val {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: 8px;
}

.ztp-meta-val i { font-size: 0.85rem; color: var(--gold); }

.ztp-meta-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 14px;
    border-radius: 50px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.ztp-status-confirmed { background: var(--green-bg); color: var(--green); border: 1px solid rgba(11,107,74,0.2); }
.ztp-status-pending   { background: var(--amber-bg); color: var(--amber); border: 1px solid rgba(180,83,9,0.2); }
.ztp-status-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
    animation: pulse2 2.2s infinite;
}
@keyframes pulse2 {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.4; transform:scale(0.6); }
}

/* ═══════════════════════════════
   WAVE DIVIDER
═══════════════════════════════ */
.ztp-wave {
    position: relative;
    z-index: 1;
    margin-top: -1px;
    line-height: 0;
}
.ztp-wave svg { display: block; width: 100%; }

/* ═══════════════════════════════
   TIMELINE SECTION
═══════════════════════════════ */
.ztp-timeline-section {
    position: relative;
    z-index: 1;
    padding: 60px 0 80px;
}

.ztp-timeline-wrap {
    max-width: 860px;
    margin: 0 auto;
    padding: 0 36px;
}

.ztp-section-intro {
    text-align: center;
    margin-bottom: 64px;
    opacity: 0;
    transform: translateY(20px);
}

.ztp-section-intro.is-visible {
    animation: fadeUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
}

.ztp-section-intro h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(1.9rem, 4vw, 3rem);
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -0.02em;
    line-height: 1.1;
    margin-bottom: 10px;
}

.ztp-section-intro h2 em {
    font-style: italic;
    color: var(--gold);
}

.ztp-section-intro p {
    color: var(--ink-3);
    font-size: 0.95rem;
    font-weight: 400;
}

/* Timeline Track */
.ztp-timeline {
    position: relative;
    padding-left: 80px;
}

/* Vertical track line */
.ztp-timeline::before {
    content: '';
    position: absolute;
    left: 28px;
    top: 28px;
    bottom: 28px;
    width: 2px;
    background: linear-gradient(to bottom,
        var(--gold) 0%,
        rgba(192,154,47,0.3) 60%,
        transparent 100%);
    border-radius: 2px;
}

/* TIMELINE ITEM */
.ztp-item {
    position: relative;
    margin-bottom: 40px;
    opacity: 0;
    transform: translateX(-28px);
}

.ztp-item.is-visible {
    animation: slideIn 0.75s cubic-bezier(0.16,1,0.3,1) forwards;
}

@keyframes slideIn {
    to { opacity: 1; transform: translateX(0); }
}

/* Day node on the track */
.ztp-node {
    position: absolute;
    left: -64px;
    top: 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
}

.ztp-node-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: var(--surface);
    border: 2px solid var(--gold-ln);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 6px var(--bg), var(--sh-sm);
    transition: background 0.35s, border-color 0.35s, transform 0.35s;
    position: relative;
    z-index: 2;
}

.ztp-item:hover .ztp-node-circle {
    background: linear-gradient(135deg, var(--gold), #D4AC45);
    border-color: var(--gold);
    transform: scale(1.08);
    box-shadow: 0 0 0 6px var(--bg), var(--sh-gold);
}

.ztp-node-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
    letter-spacing: -0.04em;
    transition: color 0.3s;
}

.ztp-item:hover .ztp-node-num { color: #fff; }

.ztp-node-word {
    font-family: 'DM Mono', monospace;
    font-size: 0.45rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ink-3);
    transition: color 0.3s;
}

.ztp-item:hover .ztp-node-word { color: rgba(255,255,255,0.8); }

/* Connector dot */
.ztp-node::after {
    content: '';
    width: 2px;
    height: 100%;
    background: var(--gold-ln);
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    display: none;
}

/* Card */
.ztp-card {
    background: var(--surface);
    border: 1px solid rgba(22,24,32,0.07);
    border-radius: 22px;
    overflow: hidden;
    transition: box-shadow 0.35s, transform 0.35s;
    position: relative;
}

.ztp-item:hover .ztp-card {
    transform: translateX(8px);
    box-shadow: var(--sh-md);
}

/* Gold accent bar */
.ztp-card-accent {
    position: absolute;
    top: 0; left: 0; bottom: 0;
    width: 4px;
    background: linear-gradient(to bottom, var(--gold-lt), var(--gold));
    transform: scaleY(0);
    transform-origin: top;
    transition: transform 0.45s cubic-bezier(0.16,1,0.3,1);
    border-radius: 0 2px 2px 0;
}

.ztp-item:hover .ztp-card-accent { transform: scaleY(1); }

/* Card shimmer */
.ztp-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(192,154,47,0.04), transparent 55%);
    opacity: 0;
    transition: opacity 0.35s;
    pointer-events: none;
}
.ztp-item:hover .ztp-card::before { opacity: 1; }

.ztp-card-header {
    padding: 26px 28px 18px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    border-bottom: 1px solid rgba(22,24,32,0.05);
}

.ztp-card-title-wrap { flex: 1; }

.ztp-day-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--s2);
    border: 1px solid rgba(22,24,32,0.07);
    border-radius: 8px;
    padding: 5px 14px;
    font-family: 'DM Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 500;
    margin-bottom: 10px;
}

.ztp-day-tag-dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--gold);
}

.ztp-card-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.55rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -0.015em;
    line-height: 1.2;
}

.ztp-card-icon-wrap {
    width: 46px; height: 46px;
    border-radius: 13px;
    background: var(--s2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    color: var(--gold);
    flex-shrink: 0;
    transition: background 0.3s, transform 0.3s;
}
.ztp-item:hover .ztp-card-icon-wrap {
    background: linear-gradient(135deg, var(--gold), #D4AC45);
    color: #fff;
    transform: rotate(-8deg) scale(1.05);
}

.ztp-card-body {
    padding: 18px 28px 24px;
}

.ztp-card-desc {
    color: var(--ink-3);
    font-size: 0.925rem;
    line-height: 1.72;
    margin-bottom: 18px;
    font-weight: 400;
}

/* Activity highlight box */
.ztp-highlight {
    background: var(--s2);
    border-radius: 12px;
    padding: 14px 18px;
    display: flex;
    align-items: flex-start;
    gap: 13px;
    position: relative;
    overflow: hidden;
}

.ztp-highlight::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(to bottom, var(--gold-lt), var(--gold));
}

.ztp-highlight-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: var(--gold-glow);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    color: var(--gold);
    flex-shrink: 0;
    margin-top: 1px;
}

.ztp-highlight-lbl {
    font-family: 'DM Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: 4px;
    display: block;
}

.ztp-highlight-val {
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--ink-2);
}

/* Activities grid */
.ztp-activities {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

/* ═══════════════════════════════
   FOOTER ACTION SECTION
═══════════════════════════════ */
.ztp-action-section {
    position: relative;
    z-index: 1;
    padding: 0 36px 100px;
}

.ztp-action-card {
    max-width: 860px;
    margin: 0 auto;
    background: var(--surface);
    border: 1px solid rgba(22,24,32,0.07);
    border-radius: 26px;
    padding: 44px 52px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 36px;
    position: relative;
    overflow: hidden;
    opacity: 0;
    box-shadow: var(--sh-sm);
}

.ztp-action-card.is-visible {
    animation: fadeUp 0.75s cubic-bezier(0.16,1,0.3,1) forwards;
}

.ztp-action-card::before {
    content: '';
    position: absolute;
    top: -80px; right: -60px;
    width: 280px; height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, var(--gold-glow), transparent 65%);
    pointer-events: none;
}

.ztp-action-text h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.9rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -0.02em;
    margin-bottom: 8px;
}

.ztp-action-text h3 em { font-style: italic; color: var(--gold); }

.ztp-action-text p {
    color: var(--ink-3);
    font-size: 0.9rem;
    line-height: 1.6;
    max-width: 360px;
}

.ztp-action-btns {
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex-shrink: 0;
}

/* Pay button */
.ztp-btn-pay {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--ink);
    color: var(--gold-lt) !important;
    text-decoration: none;
    padding: 16px 36px;
    border-radius: 14px;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: none;
    cursor: pointer;
    transition: transform 0.25s, box-shadow 0.25s, background 0.25s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    position: relative;
    overflow: hidden;
    white-space: nowrap;
}

.ztp-btn-pay::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(192,154,47,0.12), transparent);
    pointer-events: none;
}

.ztp-btn-pay:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 36px rgba(22,24,32,0.2);
    color: var(--gold-lt) !important;
}

.ztp-btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: transparent;
    color: var(--ink-3) !important;
    text-decoration: none;
    padding: 13px 32px;
    border-radius: 14px;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    border: 1.5px solid rgba(22,24,32,0.1);
    cursor: pointer;
    transition: background 0.25s, border-color 0.25s, color 0.25s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    white-space: nowrap;
}

.ztp-btn-back:hover {
    background: var(--s2);
    border-color: rgba(22,24,32,0.16);
    color: var(--ink-2) !important;
}

/* ═══════════════════════════════
   ANIMATIONS
═══════════════════════════════ */
@keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
}

@keyframes wordReveal {
    to { opacity: 1; transform: translateY(0) rotate(0deg); }
}

/* ═══════════════════════════════
   RESPONSIVE
═══════════════════════════════ */
@media (max-width: 768px) {
    .ztp-timeline { padding-left: 60px; }
    .ztp-timeline::before { left: 20px; }
    .ztp-node { left: -52px; }
    .ztp-node-circle { width: 44px; height: 44px; }
    .ztp-node-num { font-size: 1.1rem; }
    .ztp-meta-strip { flex-wrap: wrap; }
    .ztp-meta-cell { flex: 1 1 45%; }
    .ztp-action-card { flex-direction: column; text-align: center; padding: 36px 28px; }
    .ztp-action-text p { max-width: 100%; margin: 0 auto; }
    .ztp-action-btns { align-items: center; }
    .ztp-activities { grid-template-columns: 1fr; }
}
</style>

<div class="ztp-glow ztp-glow-1"></div>
<div class="ztp-glow ztp-glow-2"></div>

<div class="ztp-page">

    {{-- ── HERO ── --}}
    <section class="ztp-hero">
        <div class="ztp-hero-inner">

            <div class="ztp-eyebrow">
                <div class="ztp-eyebrow-line"></div>
                <span>Your Journey</span>
                <div class="ztp-eyebrow-pill">Booking #{{ $booking->id }}</div>
            </div>

            <h1 class="ztp-hero-title">
                @foreach(explode(' ', trim($tripTitle)) as $word)
                    <span class="word">{{ $word }}</span>
                @endforeach
            </h1>

            {{-- Meta strip — boarding pass style --}}
            <div class="ztp-meta-strip">
                <div class="ztp-meta-cell">
                    <span class="ztp-meta-lbl">Departure Date</span>
                    <div class="ztp-meta-val">
                        <i class="fas fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }}
                    </div>
                </div>
                <div class="ztp-meta-cell">
                    <span class="ztp-meta-lbl">Travelers</span>
                    <div class="ztp-meta-val">
                        <i class="fas fa-users"></i>
                        {{ $booking->guests_count }} {{ $booking->guests_count == 1 ? 'Guest' : 'Guests' }}
                    </div>
                </div>
                <div class="ztp-meta-cell">
                    <span class="ztp-meta-lbl">Destination</span>
                    <div class="ztp-meta-val">
                        <i class="fas fa-location-dot"></i>
                        Egypt
                    </div>
                </div>
                <div class="ztp-meta-cell">
                    <span class="ztp-meta-lbl">Status</span>
                    <div class="ztp-meta-val">
                        <span class="ztp-meta-status {{ strtolower($booking->status) == 'confirmed' ? 'ztp-status-confirmed' : 'ztp-status-pending' }}">
                            <span class="ztp-status-dot"></span>
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Wave transition --}}
        <div class="ztp-wave" style="margin-top: 60px;">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none" height="60">
                <path d="M0,40 C360,0 1080,80 1440,20 L1440,60 L0,60 Z" fill="#F8F5EF" opacity="0"/>
            </svg>
        </div>
    </section>

    {{-- ── TIMELINE ── --}}
    <section class="ztp-timeline-section">
        <div class="ztp-timeline-wrap">

            <div class="ztp-section-intro">
                <h2>Your <em>Day-by-Day</em> Itinerary</h2>
                <p>AI-crafted to match your preferences — every moment accounted for.</p>
            </div>

            <div class="ztp-timeline">

                {{-- Day 1 --}}
                <div class="ztp-item">
                    <div class="ztp-node">
                        <div class="ztp-node-circle">
                            <div class="ztp-node-num">1</div>
                            <div class="ztp-node-word">Day</div>
                        </div>
                    </div>
                    <div class="ztp-card">
                        <div class="ztp-card-accent"></div>
                        <div class="ztp-card-header">
                            <div class="ztp-card-title-wrap">
                                <div class="ztp-day-tag">
                                    <span class="ztp-day-tag-dot"></span>
                                    Arrival & Exploration
                                </div>
                                <div class="ztp-card-title">Welcome to Egypt!</div>
                            </div>
                            <div class="ztp-card-icon-wrap">
                                <i class="fas fa-plane-arrival"></i>
                            </div>
                        </div>
                        <div class="ztp-card-body">
                            <p class="ztp-card-desc">Arrive at the airport, meet your dedicated guide, and transfer to your hotel in a private vehicle. Spend the evening exploring the local neighbourhood and enjoying a curated welcome dinner.</p>
                            <div class="ztp-highlight">
                                <div class="ztp-highlight-icon"><i class="fas fa-hotel"></i></div>
                                <div>
                                    <span class="ztp-highlight-lbl">Suggested Accommodation</span>
                                    <div class="ztp-highlight-val">Grand Nile Tower, Cairo</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Day 2 --}}
                <div class="ztp-item">
                    <div class="ztp-node">
                        <div class="ztp-node-circle">
                            <div class="ztp-node-num">2</div>
                            <div class="ztp-node-word">Day</div>
                        </div>
                    </div>
                    <div class="ztp-card">
                        <div class="ztp-card-accent"></div>
                        <div class="ztp-card-header">
                            <div class="ztp-card-title-wrap">
                                <div class="ztp-day-tag">
                                    <span class="ztp-day-tag-dot"></span>
                                    Historical Wonders
                                </div>
                                <div class="ztp-card-title">Journey into the Past</div>
                            </div>
                            <div class="ztp-card-icon-wrap">
                                <i class="fas fa-landmark"></i>
                            </div>
                        </div>
                        <div class="ztp-card-body">
                            <p class="ztp-card-desc">A full day dedicated to exploring the majestic sights selected by your AI planner. Enjoy comfortable air-conditioned transportation, expert local guides, and carefully timed visits to avoid crowds.</p>
                            <div class="ztp-activities">
                                <div class="ztp-highlight">
                                    <div class="ztp-highlight-icon"><i class="fas fa-map-location-dot"></i></div>
                                    <div>
                                        <span class="ztp-highlight-lbl">Morning</span>
                                        <div class="ztp-highlight-val">Guided Monument Tour</div>
                                    </div>
                                </div>
                                <div class="ztp-highlight">
                                    <div class="ztp-highlight-icon"><i class="fas fa-utensils"></i></div>
                                    <div>
                                        <span class="ztp-highlight-lbl">Afternoon</span>
                                        <div class="ztp-highlight-val">Local Cuisine Lunch</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Day 3 --}}
                <div class="ztp-item">
                    <div class="ztp-node">
                        <div class="ztp-node-circle">
                            <div class="ztp-node-num">3</div>
                            <div class="ztp-node-word">Day</div>
                        </div>
                    </div>
                    <div class="ztp-card">
                        <div class="ztp-card-accent"></div>
                        <div class="ztp-card-header">
                            <div class="ztp-card-title-wrap">
                                <div class="ztp-day-tag">
                                    <span class="ztp-day-tag-dot"></span>
                                    Departure
                                </div>
                                <div class="ztp-card-title">Until Next Time</div>
                            </div>
                            <div class="ztp-card-icon-wrap">
                                <i class="fas fa-plane-departure"></i>
                            </div>
                        </div>
                        <div class="ztp-card-body">
                            <p class="ztp-card-desc">Begin the day at leisure — enjoy a final Egyptian breakfast and free time for souvenir shopping in the bazaar before your private transfer back to the airport.</p>
                            <div class="ztp-highlight">
                                <div class="ztp-highlight-icon"><i class="fas fa-bag-shopping"></i></div>
                                <div>
                                    <span class="ztp-highlight-lbl">Final Activity</span>
                                    <div class="ztp-highlight-val">Khan el-Khalili Bazaar Visit</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ── ACTION FOOTER ── --}}
    <section class="ztp-action-section">
        <div class="ztp-action-card">
            <div class="ztp-action-text">
                @if(strtolower($booking->status) == 'pending')
                    <h3>Ready to <em>Confirm?</em></h3>
                    <p>Complete your payment to lock in this itinerary and receive your official e-ticket.</p>
                @else
                    <h3>Your Trip is <em>Confirmed.</em></h3>
                    <p>All set! Check your email for the full itinerary and your e-ticket details.</p>
                @endif
            </div>
            <div class="ztp-action-btns">
                @if(strtolower($booking->status) == 'pending')
                    <form action="{{ route('ai.checkout', $booking->id) }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="ztp-btn-pay">
                            <i class="fas fa-credit-card"></i> Proceed to Payment
                        </button>
                    </form>
                @endif
                <a href="{{ route('customer.dashboard') }}" class="ztp-btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </section>

</div>

<script>
(function () {
    /* Intersection observer — scroll reveal */
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.14 });

    document.querySelectorAll(
        '.ztp-section-intro, .ztp-item, .ztp-action-card'
    ).forEach((el, i) => {
        if (el.classList.contains('ztp-item')) {
            el.style.animationDelay = (0.05 + i * 0.12) + 's';
        }
        io.observe(el);
    });

    /* 3D tilt on timeline cards */
    document.querySelectorAll('.ztp-item').forEach(item => {
        const card = item.querySelector('.ztp-card');
        item.addEventListener('mousemove', e => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width  - 0.5;
            const y = (e.clientY - r.top)  / r.height - 0.5;
            card.style.transform = `translateX(8px) rotateX(${-y * 2}deg) rotateY(${x * 2.5}deg)`;
        });
        item.addEventListener('mouseleave', () => {
            card.style.transform = '';
            card.style.transition = 'transform 0.55s cubic-bezier(0.16,1,0.3,1), box-shadow 0.35s';
        });
        item.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.1s linear, box-shadow 0.35s';
        });
    });

    /* Progress the timeline track as you scroll */
    const track = document.querySelector('.ztp-timeline::before');
    const section = document.querySelector('.ztp-timeline-section');

    /* Pay button ripple */
    document.querySelectorAll('.ztp-btn-pay').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const r = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2;
            r.style.cssText = `
                position:absolute;width:${size}px;height:${size}px;
                left:${e.clientX - rect.left - size/2}px;
                top:${e.clientY - rect.top - size/2}px;
                background:rgba(255,255,255,0.18);border-radius:50%;
                transform:scale(0);animation:ripple .55s ease forwards;pointer-events:none;
            `;
            const style = document.createElement('style');
            style.textContent = '@keyframes ripple{to{transform:scale(1);opacity:0;}}';
            document.head.appendChild(style);
            this.appendChild(r);
            setTimeout(() => r.remove(), 600);
        });
    });
})();
</script>

@endsection