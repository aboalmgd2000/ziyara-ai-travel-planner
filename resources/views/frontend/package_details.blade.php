@extends('layouts.frontend')
@section('title', $package->title . ' — Ziyara Packages')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  body { background: #FBF6EE; font-family: 'Outfit', sans-serif; }
  
  /* Hero Section */
  .pkg-hero { position: relative; height: 70vh; min-height: 500px; display: flex; align-items: flex-end; padding-bottom: 50px; }
  .pkg-hero-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
  .pkg-hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(26, 39, 68, 0.95) 0%, rgba(26, 39, 68, 0.2) 100%); z-index: -1; }
  
  .pkg-hero-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; width: 100%; color: #fff; }
  .pkg-badge { display: inline-block; background: #B5852A; color: #fff; padding: 6px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; }
  .pkg-title { font-family: 'Cormorant Garamond', serif; font-size: 4rem; line-height: 1.1; margin: 0 0 20px; }
  .pkg-meta { display: flex; gap: 25px; font-size: 1.1rem; color: #E8DFD0; }
  .pkg-meta span { display: flex; align-items: center; gap: 8px; }

  /* Wishlist Button */
  .pkg-wish-btn { position: absolute; top: 120px; right: 40px; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); width: 50px; height: 50px; border-radius: 50%; color: #fff; font-size: 1.5rem; cursor: pointer; transition: 0.3s; display: flex; justify-content: center; align-items: center; }
  .pkg-wish-btn:hover { background: #fff; color: #e74c3c; }
  .pkg-wish-btn.active { background: #fff; color: #e74c3c; }

  /* Main Layout */
  .pkg-wrap { max-width: 1200px; margin: 60px auto 100px; padding: 0 20px; display: grid; grid-template-columns: 2fr 1fr; gap: 50px; }
  
  @media (max-width: 992px) {
    .pkg-wrap { grid-template-columns: 1fr; }
    .pkg-title { font-size: 3rem; }
  }

  /* Left Content */
  .section-title { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: #1A2744; margin-bottom: 25px; border-bottom: 2px solid #E8DFD0; padding-bottom: 15px; }
  .pkg-desc { font-size: 1.1rem; line-height: 1.8; color: #475569; margin-bottom: 40px; }
  
  .highlights-box { background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 50px; }
  .hl-list { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
  .hl-list li { display: flex; align-items: flex-start; gap: 10px; color: #1A2744; font-weight: 500; }
  .hl-list li i { color: #0A6E5A; margin-top: 4px; }

  /* Timeline Itinerary */
  .timeline { position: relative; padding-left: 30px; margin-top: 30px; }
  .timeline::before { content: ''; position: absolute; left: 0; top: 0; width: 2px; height: 100%; background: #E8DFD0; }
  .day-card { position: relative; margin-bottom: 40px; }
  .day-dot { position: absolute; left: -36px; top: 0; width: 14px; height: 14px; border-radius: 50%; background: #0A6E5A; border: 3px solid #FBF6EE; box-sizing: content-box; }
  .day-title { font-size: 1.3rem; color: #1A2744; font-weight: 600; margin: 0 0 10px; }
  .day-title span { color: #B5852A; font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; margin-right: 10px; }
  .day-desc { color: #64748b; line-height: 1.6; }

  /* Sticky Sidebar */
  .sidebar-inner { position: sticky; top: 120px; background: #fff; border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(26,39,68,0.08); border: 1px solid #E8DFD0; }
  .price-lbl { color: #64748b; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
  .price-val { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #1A2744; line-height: 1; margin: 10px 0 20px; }
  .price-val sub { font-size: 1.2rem; color: #94a3b8; font-family: 'Outfit', sans-serif; }
  
  .side-feat { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; color: #475569; font-weight: 500; }
  .side-feat i { color: #B5852A; width: 20px; text-align: center; }
  
  .btn-book { display: block; width: 100%; padding: 18px; text-align: center; background: #1A2744; color: #fff; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: 0.3s; margin-top: 30px; }
  .btn-book:hover { background: #0A6E5A; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(10,110,90,0.2); }
</style>

@php
    $hls = is_string($package->highlights) ? json_decode($package->highlights, true) : $package->highlights;
    $itin = is_string($package->itinerary) ? json_decode($package->itinerary, true) : $package->itinerary;
    $imgUrl = $package->image ? asset('storage/' . $package->image) : 'https://images.unsplash.com/photo-1539650116574-8efeb43e2750?w=1600&q=80';
    $inWishlist = Auth::check() && Auth::user()->wishlists()->where('wishlistable_id', $package->id)->where('wishlistable_type', 'App\Models\Package')->exists();
@endphp

<div class="pkg-hero">
  <img src="{{ $imgUrl }}" class="pkg-hero-img" alt="{{ $package->title }}">
  <div class="pkg-hero-overlay"></div>
  
  <button class="pkg-wish-btn {{ $inWishlist ? 'active' : '' }}" onclick="toggleWishlist({{ $package->id }}, 'App\\Models\\Package', this)">
    <i class="{{ $inWishlist ? 'fas' : 'far' }} fa-heart"></i>
  </button>

  <div class="pkg-hero-content">
    <div class="pkg-badge">{{ $package->category ?? 'Signature Trip' }}</div>
    <h1 class="pkg-title">{{ $package->title }}</h1>
    <div class="pkg-meta">
      <span><i class="fas fa-clock"></i> {{ $package->duration }} Days</span>
      <span><i class="fas fa-map-marker-alt"></i> {{ $package->main_destination ?? 'Egypt' }}</span>
      <span><i class="fas fa-star" style="color:#F1A501;"></i> 4.9 (120+ Reviews)</span>
    </div>
  </div>
</div>

<div class="pkg-wrap">
  <div class="pkg-main">
    <h2 class="section-title">Overview</h2>
    <p class="pkg-desc">{{ $package->description }}</p>

    @if(!empty($hls) && count($hls) > 0)
    <div class="highlights-box">
      <h3 style="font-family:'Cormorant Garamond'; font-size: 1.8rem; margin: 0 0 20px; color:#1A2744;">Trip Highlights</h3>
      <ul class="hl-list">
        @foreach($hls as $hl)
          <li><i class="fas fa-check-circle"></i> {{ $hl }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <h2 class="section-title">Itinerary</h2>
    <div class="timeline">
      @if(!empty($itin) && count($itin) > 0)
        @foreach($itin as $day)
          <div class="day-card">
            <div class="day-dot"></div>
            <h3 class="day-title"><span>Day {{ $day['day'] ?? $loop->iteration }}</span> {{ $day['title'] ?? 'Explore & Discover' }}</h3>
            <p class="day-desc">{{ $day['activity'] ?? $day['description'] ?? 'Enjoy a curated experience in this magnificent location with our expert guides.' }}</p>
          </div>
        @endforeach
      @else
        <div class="day-card">
          <div class="day-dot"></div>
          <h3 class="day-title"><span>Day 1 - {{ $package->duration }}</span> The Grand Adventure</h3>
          <p class="day-desc">A full detailed itinerary will be provided upon booking. Prepare for an unforgettable journey through Egypt's greatest wonders.</p>
        </div>
      @endif
    </div>
  </div>

  <aside>
    <div class="sidebar-inner">
      <div class="price-lbl">Starting From</div>
      <div class="price-val">${{ number_format((float)$package->price) }}<sub>/person</sub></div>
      
      <div style="margin: 30px 0;">
        <div class="side-feat"><i class="fas fa-hotel"></i> Premium Accommodation</div>
        <div class="side-feat"><i class="fas fa-bus"></i> Private Transfers</div>
        <div class="side-feat"><i class="fas fa-user-tie"></i> Expert Local Guide</div>
        <div class="side-feat"><i class="fas fa-ticket-alt"></i> All Entrance Fees</div>
      </div>

      <a href="{{ route('trip.customize', ['trip' => $package->title, 'base_price' => (float)$package->price, 'days' => filter_var($package->duration, FILTER_SANITIZE_NUMBER_INT), 'dest' => $package->main_destination]) }}" class="btn-book">
        Customize & Book <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
      </a>

      <p style="text-align:center; font-size:0.85rem; color:#94a3b8; margin-top:15px;">
        <i class="fas fa-shield-alt"></i> Secure payment & Free cancellation
      </p>
    </div>
  </aside>
</div>

<script>
/* 🆕 WISHLIST TOGGLE (نفس اللي عملناها عشان تشتغل هنا كمان) 🆕 */
function toggleWishlist(id, type, btn) {
    const icon = btn.querySelector('i');
    const isCurrentlyFas = icon.classList.contains('fas');
    
    if (isCurrentlyFas) {
        icon.classList.replace('fas', 'far');
        btn.classList.remove('active');
    } else {
        icon.classList.replace('far', 'fas');
        btn.classList.add('active');
    }

    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ id: id, type: type })
    })
    .then(async res => {
        if (res.status === 401 || res.status === 419) {
            window.location.href = '{{ route("login") }}';
            return null;
        }
        if (!res.ok) {
            const err = await res.json();
            throw new Error(err.message || 'Error');
        }
    })
    .catch(err => {
        alert('⚠️ Error: ' + err.message);
        if (isCurrentlyFas) {
            icon.classList.replace('far', 'fas');
            btn.classList.add('active');
        } else {
            icon.classList.replace('fas', 'far');
            btn.classList.remove('active');
        }
    });
}
</script>
@endsection