@extends('layouts.frontend')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ═══════════════════════════════════════════
   TOKENS
═══════════════════════════════════════════ */
:root {
    --bg:          #F7F4EE;
    --surface:     #FFFFFF;
    --surface-2:   #F2EDE3;
    --surface-3:   #EBE4D6;
    --gold:        #BF9B30;
    --gold-lt:     #E8CC72;
    --gold-glow:   rgba(191,155,48,0.22);
    --gold-line:   rgba(191,155,48,0.25);
    --ink:         #16181D;
    --ink-2:       #363A45;
    --ink-3:       #7B8096;
    --green:       #0B6B4A;
    --green-bg:    #E6F5EE;
    --amber:       #B45309;
    --amber-bg:    #FEF3C7;
    --shadow-sm:   0 2px 12px rgba(22,24,29,0.06);
    --shadow-md:   0 8px 32px rgba(22,24,29,0.09);
    --shadow-lg:   0 20px 60px rgba(22,24,29,0.12);
    --shadow-gold: 0 8px 40px rgba(191,155,48,0.18);
    --r-sm: 14px;
    --r-md: 20px;
    --r-lg: 28px;
    --r-xl: 36px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ═══════════════════════════════════════════
   PAGE SHELL
═══════════════════════════════════════════ */
.zp-page {
    min-height: 100vh;
    background: var(--bg);
    font-family: 'Syne', sans-serif;
    padding: 110px 0 120px;
    position: relative;
    overflow-x: hidden;
}

/* Animated mesh background */
.zp-mesh {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
}

.zp-mesh-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0;
    animation: blobIn 1.2s ease forwards;
}

.zp-mesh-blob:nth-child(1) {
    width: 600px; height: 600px;
    top: -160px; right: -120px;
    background: radial-gradient(circle, rgba(191,155,48,0.12), transparent 65%);
    animation-delay: 0.1s;
}
.zp-mesh-blob:nth-child(2) {
    width: 500px; height: 500px;
    bottom: -100px; left: -80px;
    background: radial-gradient(circle, rgba(191,155,48,0.08), transparent 65%);
    animation-delay: 0.3s;
}
.zp-mesh-blob:nth-child(3) {
    width: 300px; height: 300px;
    top: 40%; left: 50%;
    background: radial-gradient(circle, rgba(191,155,48,0.06), transparent 65%);
    animation-delay: 0.5s;
}

@keyframes blobIn {
    to { opacity: 1; }
}

/* Fine dot grid */
.zp-page::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: radial-gradient(rgba(22,24,29,0.07) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
    z-index: 0;
}

.zp-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 32px;
    position: relative;
    z-index: 1;
}

/* ═══════════════════════════════════════════
   HERO
═══════════════════════════════════════════ */
.zp-hero {
    margin-bottom: 64px;
}

.zp-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(14px);
    animation: slideUp 0.7s 0.1s cubic-bezier(0.16,1,0.3,1) forwards;
}

.zp-breadcrumb span {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--gold);
}

.zp-breadcrumb-line {
    flex: 1;
    max-width: 48px;
    height: 1px;
    background: var(--gold-line);
}

.zp-hero-title {
    font-family: 'Instrument Serif', serif;
    font-size: clamp(2.6rem, 6vw, 4.2rem);
    font-weight: 400;
    color: var(--ink);
    line-height: 1.1;
    letter-spacing: -0.02em;
    margin-bottom: 16px;
    overflow: hidden;
}

/* Each word-line in the title animates in */
.zp-hero-title .line {
    display: block;
    opacity: 0;
    transform: translateY(40px);
    animation: lineReveal 0.9s cubic-bezier(0.16,1,0.3,1) forwards;
}

.zp-hero-title .line:nth-child(1) { animation-delay: 0.15s; }
.zp-hero-title .line:nth-child(2) { animation-delay: 0.28s; }

.zp-hero-title em {
    font-style: italic;
    background: linear-gradient(120deg, var(--gold), #D4AC45);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.zp-hero-sub {
    font-size: 1rem;
    color: var(--ink-3);
    font-weight: 400;
    letter-spacing: 0.01em;
    opacity: 0;
    transform: translateY(14px);
    animation: slideUp 0.7s 0.45s cubic-bezier(0.16,1,0.3,1) forwards;
}

@keyframes lineReveal {
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideUp {
    to { opacity: 1; transform: translateY(0); }
}

/* ═══════════════════════════════════════════
   STATS
═══════════════════════════════════════════ */
.zp-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 56px;
}

.zp-stat {
    background: var(--surface);
    border: 1px solid rgba(22,24,29,0.07);
    border-radius: var(--r-md);
    padding: 28px 26px;
    display: flex;
    align-items: center;
    gap: 18px;
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(20px);
    transition: box-shadow 0.3s, transform 0.3s;
}

.zp-stat.is-visible {
    animation: cardIn 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
}

.zp-stat:nth-child(1) { animation-delay: 0.1s; }
.zp-stat:nth-child(2) { animation-delay: 0.2s; }
.zp-stat:nth-child(3) { animation-delay: 0.3s; }

.zp-stat::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-lt));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.5s cubic-bezier(0.16,1,0.3,1);
}

.zp-stat:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.zp-stat:hover::after { transform: scaleX(1); }

.zp-stat-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: var(--surface-2);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    color: var(--gold);
    flex-shrink: 0;
    transition: background 0.3s, transform 0.3s;
}

.zp-stat:hover .zp-stat-icon {
    background: linear-gradient(135deg, var(--gold), #D4AC45);
    color: #fff;
    transform: rotate(-6deg) scale(1.1);
}

.zp-stat-val {
    font-family: 'Instrument Serif', serif;
    font-size: 2.2rem;
    font-weight: 400;
    color: var(--ink);
    line-height: 1;
    letter-spacing: -0.02em;
}

.zp-stat-lbl {
    font-size: 0.68rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 600;
    margin-top: 4px;
}

/* ═══════════════════════════════════════════
   SECTION LABEL
═══════════════════════════════════════════ */
.zp-section-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.zp-section-label {
    font-size: 0.65rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

.zp-section-label::before {
    content: '';
    width: 18px;
    height: 2px;
    background: var(--gold);
    border-radius: 2px;
    display: block;
}

.zp-section-count {
    font-size: 0.72rem;
    color: var(--ink-3);
    background: var(--surface-2);
    padding: 4px 12px;
    border-radius: 50px;
    font-weight: 600;
    letter-spacing: 0.04em;
}

/* ═══════════════════════════════════════════
   TICKET CARDS
═══════════════════════════════════════════ */
.zp-tickets {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.zp-ticket {
    background: var(--surface);
    border: 1px solid rgba(22,24,29,0.07);
    border-radius: var(--r-lg);
    display: grid;
    grid-template-columns: 190px 1fr 170px;
    overflow: visible;
    position: relative;
    opacity: 0;
    transform: translateY(24px);
    transition: box-shadow 0.4s, transform 0.4s;
}

.zp-ticket.is-visible {
    animation: cardIn 0.75s cubic-bezier(0.16,1,0.3,1) forwards;
}

@keyframes cardIn {
    to { opacity: 1; transform: translateY(0); }
}

.zp-ticket:hover {
    transform: translateY(-6px) !important;
    box-shadow: var(--shadow-lg);
}

/* Shimmer on hover */
.zp-ticket::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: var(--r-lg);
    background: linear-gradient(135deg, rgba(191,155,48,0.06), transparent 60%);
    opacity: 0;
    transition: opacity 0.4s;
    pointer-events: none;
    z-index: 0;
}

.zp-ticket:hover::before { opacity: 1; }

/* Gold accent bar left */
.zp-ticket-accent {
    position: absolute;
    left: 0; top: 20%; bottom: 20%;
    width: 4px;
    background: linear-gradient(to bottom, var(--gold-lt), var(--gold));
    border-radius: 0 4px 4px 0;
    transform: scaleY(0);
    transform-origin: center;
    transition: transform 0.5s cubic-bezier(0.16,1,0.3,1);
}

.zp-ticket:hover .zp-ticket-accent { transform: scaleY(1); }

/* Dashed separator */
.zp-ticket-sep {
    position: absolute;
    left: 190px;
    top: 16px; bottom: 16px;
    width: 1px;
    background: repeating-linear-gradient(to bottom,
        var(--surface-3) 0, var(--surface-3) 6px,
        transparent 6px, transparent 14px);
}

/* Notch circles at separator */
.zp-ticket-notch {
    position: absolute;
    width: 22px; height: 22px;
    border-radius: 50%;
    background: var(--bg);
    border: 1px solid rgba(22,24,29,0.07);
    left: 190px;
    transform: translateX(-50%);
    z-index: 2;
}
.zp-ticket-notch.top { top: -11px; }
.zp-ticket-notch.bot { bottom: -11px; }

/* STUB */
.zp-t-stub {
    padding: 36px 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 4px;
    background: var(--surface-2);
    border-radius: var(--r-lg) 0 0 var(--r-lg);
    position: relative;
    z-index: 1;
}

.zp-t-day {
    font-family: 'Instrument Serif', serif;
    font-size: 3.8rem;
    font-weight: 400;
    color: var(--ink);
    line-height: 1;
    letter-spacing: -0.03em;
    transition: transform 0.3s, color 0.3s;
}

.zp-ticket:hover .zp-t-day {
    color: var(--gold);
    transform: scale(1.05);
}

.zp-t-mon {
    font-size: 0.68rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 700;
}

.zp-t-divider {
    width: 28px;
    height: 1px;
    background: var(--surface-3);
    margin: 14px 0;
}

.zp-t-id-lbl {
    font-size: 0.58rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 700;
    margin-bottom: 4px;
}

.zp-t-id {
    font-family: 'Instrument Serif', serif;
    font-size: 1.1rem;
    color: var(--gold);
    letter-spacing: 0.04em;
}

/* BODY */
.zp-t-body {
    padding: 32px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 20px;
    position: relative;
    z-index: 1;
}

.zp-t-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.zp-t-travelers {
    display: flex;
    align-items: center;
    gap: 10px;
}

.zp-t-travelers-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: var(--surface-2);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    color: var(--ink-2);
    transition: background 0.3s, transform 0.3s;
}

.zp-ticket:hover .zp-t-travelers-icon {
    background: var(--gold-glow);
    color: var(--gold);
    transform: rotate(-8deg);
}

.zp-t-travelers-txt {
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.01em;
}

.zp-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 50px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    flex-shrink: 0;
}

.zp-status-confirmed { background: var(--green-bg); color: var(--green); border: 1px solid rgba(11,107,74,0.2); }
.zp-status-pending   { background: var(--amber-bg); color: var(--amber); border: 1px solid rgba(180,83,9,0.2); }

.zp-status-pulse {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
    animation: statusPulse 2s infinite;
}

@keyframes statusPulse {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: 0.5; transform: scale(0.7); }
}

.zp-t-note {
    background: var(--surface-2);
    border-radius: 12px;
    padding: 14px 18px;
    position: relative;
    overflow: hidden;
}

.zp-t-note::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(to bottom, var(--gold-lt), var(--gold));
    border-radius: 0 2px 2px 0;
}

.zp-t-note-lbl {
    font-size: 0.58rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--ink-3);
    font-weight: 700;
    margin-bottom: 5px;
    display: block;
}

.zp-t-note p {
    font-size: 0.875rem;
    color: var(--ink-2);
    line-height: 1.6;
    font-weight: 400;
}

/* ACTIONS */
.zp-t-actions {
    padding: 28px 24px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
    border-left: 1px dashed rgba(22,24,29,0.08);
    position: relative;
    z-index: 1;
    background: var(--surface);
    border-radius: 0 var(--r-lg) var(--r-lg) 0;
}

.zp-btn-primary {
    display: flex; align-items: center; justify-content: center;
    gap: 8px;
    background: var(--ink);
    color: var(--gold-lt) !important;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    border: none;
    cursor: pointer;
    transition: background 0.25s, transform 0.2s, box-shadow 0.25s;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
}

.zp-btn-primary::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.08), transparent);
    pointer-events: none;
}

.zp-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(22,24,29,0.2);
    color: var(--gold-lt) !important;
}

.zp-btn-outline {
    display: flex; align-items: center; justify-content: center;
    gap: 8px;
    background: transparent;
    color: var(--gold) !important;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    border: 1.5px solid var(--gold-line);
    cursor: pointer;
    transition: background 0.25s, border-color 0.25s, transform 0.2s;
    white-space: nowrap;
}

.zp-btn-outline:hover {
    background: var(--surface-2);
    border-color: var(--gold);
    transform: translateY(-2px);
    color: var(--gold) !important;
}

/* ═══════════════════════════════════════════
   EMPTY STATE
═══════════════════════════════════════════ */
.zp-empty {
    max-width: 640px;
    margin: 0 auto;
    text-align: center;
    padding: 80px 48px;
    background: var(--surface);
    border: 1px solid rgba(22,24,29,0.07);
    border-radius: var(--r-xl);
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: cardIn 0.8s 0.2s cubic-bezier(0.16,1,0.3,1) forwards;
}

/* Animated ring decoration */
.zp-empty-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid var(--gold-line);
    pointer-events: none;
}
.zp-empty-ring:nth-child(1) { width: 200px; height: 200px; top: -80px; right: -60px; animation: spinSlow 20s linear infinite; }
.zp-empty-ring:nth-child(2) { width: 120px; height: 120px; top: -30px; right: -10px; animation: spinSlow 14s linear infinite reverse; }
.zp-empty-ring:nth-child(3) { width: 300px; height: 300px; bottom: -120px; left: -80px; animation: spinSlow 25s linear infinite; }

@keyframes spinSlow { to { transform: rotate(360deg); } }

.zp-empty-icon {
    position: relative;
    z-index: 1;
    width: 84px; height: 84px;
    background: linear-gradient(135deg, var(--surface-2), var(--surface-3));
    border: 1px solid var(--gold-line);
    border-radius: 22px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 32px;
    font-size: 2rem;
    color: var(--gold);
    box-shadow: 0 8px 32px var(--gold-glow);
    animation: iconFloat 4s ease-in-out infinite;
}

@keyframes iconFloat {
    0%,100% { transform: translateY(0) rotate(0deg); }
    50%      { transform: translateY(-8px) rotate(-3deg); }
}

.zp-empty h3 {
    font-family: 'Instrument Serif', serif;
    font-size: 2.2rem;
    font-weight: 400;
    color: var(--ink);
    letter-spacing: -0.02em;
    margin-bottom: 16px;
    position: relative; z-index: 1;
}

.zp-empty h3 em {
    font-style: italic;
    background: linear-gradient(120deg, var(--gold), #D4AC45);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.zp-empty p {
    color: var(--ink-3);
    font-size: 0.95rem;
    line-height: 1.75;
    margin-bottom: 44px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
    font-weight: 400;
    position: relative; z-index: 1;
}

.zp-btn-cta {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--ink);
    color: var(--gold-lt) !important;
    text-decoration: none;
    padding: 17px 44px;
    border-radius: 16px;
    font-size: 0.9rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border: none;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    z-index: 1;
    overflow: hidden;
}

.zp-btn-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(191,155,48,0.15), transparent);
    pointer-events: none;
}

.zp-btn-cta:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(22,24,29,0.2), 0 0 0 1px var(--gold-line);
    color: var(--gold-lt) !important;
}

.zp-btn-cta .spark {
    font-size: 1rem;
    animation: sparkSpin 3s ease-in-out infinite;
}

@keyframes sparkSpin {
    0%,100% { transform: rotate(0deg) scale(1); }
    50%      { transform: rotate(20deg) scale(1.2); }
}

/* ═══════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════ */
@media (max-width: 860px) {
    .zp-ticket { grid-template-columns: 1fr; }
    .zp-ticket-sep, .zp-ticket-notch { display: none; }
    .zp-t-stub { border-radius: var(--r-lg) var(--r-lg) 0 0; flex-direction: row; padding: 20px 28px; justify-content: space-between; align-items: center; }
    .zp-t-divider { display: none; }
    .zp-t-body { padding: 24px 28px; }
    .zp-t-actions { border-left: none; border-top: 1px dashed rgba(22,24,29,0.08); border-radius: 0 0 var(--r-lg) var(--r-lg); flex-direction: row; padding: 18px 28px 28px; }
    .zp-stats { grid-template-columns: 1fr 1fr; }
    .zp-stats .zp-stat:last-child { grid-column: span 2; }
    .zp-empty { padding: 48px 28px; }
}

@media (max-width: 560px) {
    .zp-stats { grid-template-columns: 1fr; }
    .zp-stats .zp-stat:last-child { grid-column: span 1; }
}
</style>

{{-- Ambient blobs --}}
<div class="zp-mesh">
    <div class="zp-mesh-blob"></div>
    <div class="zp-mesh-blob"></div>
    <div class="zp-mesh-blob"></div>
</div>

<div class="zp-page">
<div class="zp-wrap">

    {{-- HERO --}}

    @if(session('success'))
    <div class="alert alert-success text-center" style="margin-top: 20px; background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-weight: bold;">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
    
    <script>
        // كود جافاسكريبت عشان يخفي الرسالة بعد 4 ثواني وتفضل الداشبورد نظيفة
        setTimeout(function() {
            let alert = document.querySelector('.alert-success');
            if(alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 1000);
            }
        }, 4000);
    </script>
@endif
    <header class="zp-hero">
        <div class="zp-breadcrumb">
            <div class="zp-breadcrumb-line"></div>
            <span>My Travel Dashboard</span>
        </div>
        <h1 class="zp-hero-title">
            <span class="line">Welcome back,</span>
            <span class="line"><em>{{ auth()->user()->name }}.</em></span>
        </h1>
        <p class="zp-hero-sub">Your Egyptian adventures, all in one place.</p>
    </header>

    {{-- STATS --}}
    @unless($bookings->isEmpty())
    <div class="zp-stats">
        <div class="zp-stat">
            <div class="zp-stat-icon"><i class="fas fa-suitcase-rolling"></i></div>
            <div>
                <div class="zp-stat-val" data-count="{{ $bookings->count() }}">0</div>
                <div class="zp-stat-lbl">Total Trips</div>
            </div>
        </div>
        <div class="zp-stat">
            <div class="zp-stat-icon"><i class="fas fa-circle-check"></i></div>
            <div>
                <div class="zp-stat-val" data-count="{{ $bookings->where('status','confirmed')->count() }}">0</div>
                <div class="zp-stat-lbl">Confirmed</div>
            </div>
        </div>
        <div class="zp-stat">
            <div class="zp-stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="zp-stat-val" data-count="{{ $bookings->sum('guests_count') }}">0</div>
                <div class="zp-stat-lbl">Total Travelers</div>
            </div>
        </div>
    </div>
    @endunless

    {{-- EMPTY STATE --}}
    @if($bookings->isEmpty())

    <div class="zp-empty">
        <div class="zp-empty-ring"></div>
        <div class="zp-empty-ring"></div>
        <div class="zp-empty-ring"></div>
        <div class="zp-empty-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
        <h3>No Adventures <em>Yet</em></h3>
        <p>Your travel canvas is still blank. Let our AI Personal Planner craft a legendary Egyptian itinerary, tailored just for you.</p>
        <a href="{{ route('ai.planner') }}" class="zp-btn-cta">
            Plan with AI <i class="fas fa-sparkles spark"></i>
        </a>
    </div>

    @else

    {{-- BOOKINGS --}}
    <div class="zp-section-hd">
        <div class="zp-section-label">Your Bookings</div>
        <span class="zp-section-count">{{ $bookings->count() }} {{ $bookings->count() == 1 ? 'Trip' : 'Trips' }}</span>
    </div>

    <div class="zp-tickets">
        @foreach($bookings as $booking)
        <article class="zp-ticket">
            <div class="zp-ticket-accent"></div>
            <div class="zp-ticket-notch top"></div>
            <div class="zp-ticket-notch bot"></div>
            <div class="zp-ticket-sep"></div>

            {{-- Stub --}}
            <div class="zp-t-stub">
                <div>
                    <div class="zp-t-day">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d') }}</div>
                    <div class="zp-t-mon">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M Y') }}</div>
                </div>
                <div class="zp-t-divider"></div>
                <div>
                    <div class="zp-t-id-lbl">Booking ID</div>
                    <div class="zp-t-id">#{{ $booking->id }}</div>
                </div>
            </div>

            {{-- Body --}}
            <div class="zp-t-body">
                <div class="zp-t-header">
                    <div class="zp-t-travelers">
                        <div class="zp-t-travelers-icon"><i class="fas fa-users"></i></div>
                        <span class="zp-t-travelers-txt">{{ $booking->guests_count }} {{ $booking->guests_count == 1 ? 'Traveler' : 'Travelers' }}</span>
                    </div>
                    <span class="zp-status {{ strtolower($booking->status) == 'confirmed' ? 'zp-status-confirmed' : 'zp-status-pending' }}">
                        <span class="zp-status-pulse"></span>
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                <div class="zp-t-note">
                    <span class="zp-t-note-lbl">Trip Details</span>
                    <p>{{ Str::limit($booking->notes ?? 'AI Generated Itinerary for your Egyptian tour.', 120) }}</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="zp-t-actions">
                <a href="{{ route('customer.trip.details', $booking->id) }}" class="zp-btn-primary">
                    <i class="fas fa-arrow-right"></i> View Trip
                </a>
                @if(strtolower($booking->status) == 'confirmed')
                <a href="{{ route('customer.trip.ticket', $booking->id) }}" class="zp-btn-outline" target="_blank">
                    <i class="fas fa-ticket"></i> E-Ticket
                </a>
                @endif
            </div>
        </article>
        @endforeach
    </div>

    @endif

</div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<script>
(function () {
    /* ── Intersection observer for scroll-in animations ── */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.zp-stat, .zp-ticket').forEach((el, i) => {
        el.style.animationDelay = (0.1 + i * 0.1) + 's';
        observer.observe(el);
    });

    /* ── Counter animation ── */
    function animateCount(el) {
        const target = parseInt(el.dataset.count, 10);
        if (!target) { el.textContent = '0'; return; }
        const duration = 900;
        const start = performance.now();
        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const ease = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(ease * target);
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCount(entry.target);
                countObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count]').forEach(el => countObserver.observe(el));

    /* ── Ticket tilt on mousemove ── */
    document.querySelectorAll('.zp-ticket').forEach(ticket => {
        ticket.addEventListener('mousemove', e => {
            const r = ticket.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width  - 0.5;
            const y = (e.clientY - r.top)  / r.height - 0.5;
            ticket.style.transform = `translateY(-6px) rotateX(${-y * 3}deg) rotateY(${x * 3}deg)`;
        });
        ticket.addEventListener('mouseleave', () => {
            ticket.style.transform = '';
            ticket.style.transition = 'transform 0.5s cubic-bezier(0.16,1,0.3,1), box-shadow 0.4s';
        });
        ticket.addEventListener('mouseenter', () => {
            ticket.style.transition = 'transform 0.12s linear, box-shadow 0.4s';
        });
    });
})();
</script>


@endsection