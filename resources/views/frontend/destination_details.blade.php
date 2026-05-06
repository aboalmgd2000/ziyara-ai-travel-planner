@extends('layouts.frontend')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<link rel="stylesheet" href="{{ asset('assets/css/destination_details.css') }}">

<div class="hero" id="hero">
  <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=90' }}" id="hero-img" class="hero-img" alt="{{ $destination->name }}">
  <div class="hero-overlay"></div>

  @php
      $inWishlist = Auth::check() && Auth::user()->wishlists()->where('wishlistable_id', $destination->id)->where('wishlistable_type', 'App\Models\Destination')->exists();
  @endphp
  <button class="wish-btn {{ $inWishlist ? 'active' : '' }}" id="wish-btn" onclick="toggleWish(this, {{ $destination->id }}, 'App\\Models\\Destination')">
    <i class="{{ $inWishlist ? 'fas' : 'far' }} fa-heart" style="color: {{ $inWishlist ? '#e74c3c' : '#fff' }};"></i>
  </button>

  <div class="hero-content" id="hero-content" style="opacity:0;transform:translateY(30px);transition:all 1s ease 0.3s;">
    <div class="hero-cat"><i class="fas fa-monument" style="font-size:0.65rem;"></i> {{ ucfirst($destination->category ?? 'Historical') }}</div>
    <h1 class="hero-name">{{ $destination->name }}</h1>
    <div class="hero-meta">
      <div class="hero-meta-item"><i class="fas fa-map-marker-alt"></i> {{ $destination->location }}</div>
      <div class="hero-divider"></div>
      <div class="rating-pill">
        <div class="stars">
          <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
        </div>
        <span>{{ $destination->rating }} · {{ $destination->review_count }}+ Reviews</span>
      </div>
      <div class="hero-divider"></div>
      <div class="hero-meta-item"><i class="fas fa-sun"></i> Best: Oct – Apr</div>
    </div>
  </div>

  <div class="scroll-hint" onclick="document.querySelector('.main-wrap').scrollIntoView({behavior:'smooth'})">
    Scroll <div class="scroll-line"></div>
  </div>
</div>

<div class="main-wrap">
  <div>
    <section style="margin-bottom:70px;" class="reveal">
      <div class="section-eyebrow">The Destination</div>
      <h2 class="section-heading">Discover the <em>Soul</em> of {{ $destination->name }}</h2>
      <p class="section-body">
        {{ $destination->description ?? 'Where the ancient world meets modern wonder — this destination is a living testament to humanity\'s greatest civilizations.' }}
      </p>
      
      <div class="features-grid">
        <div class="feat-card reveal reveal-d1">
          <div class="feat-icon"><i class="fas fa-camera-retro"></i></div>
          <div class="feat-title">Iconic Views</div>
          <div class="feat-sub">Stunning landscapes & ancient wonders</div>
        </div>
        <div class="feat-card reveal reveal-d2">
          <div class="feat-icon"><i class="fas fa-mosque"></i></div>
          <div class="feat-title">Living Culture</div>
          <div class="feat-sub">Vibrant souks and local traditions</div>
        </div>
        <div class="feat-card reveal reveal-d3">
          <div class="feat-icon"><i class="fas fa-scroll"></i></div>
          <div class="feat-title">Deep History</div>
          <div class="feat-sub">Thousands of years of civilization</div>
        </div>
      </div>
    </section>

    <section style="margin-bottom:80px;" class="reveal">
      <div class="section-eyebrow">Gallery</div>
      <h2 class="section-heading" style="margin-bottom:28px;">A Glimpse of <em>{{ $destination->name }}</em></h2>
      <div class="gallery-strip">
        @if(!empty($destination->gallery) && is_array($destination->gallery))
            @foreach($destination->gallery as $img)
                <div class="gal-img">
                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $destination->name }} Gallery">
                </div>
            @endforeach
        @else
            <div class="gal-img"><img src="https://images.unsplash.com/photo-1608178398319-48f814d0750c?w=700&q=85" alt=""></div>
            <div class="gal-img"><img src="https://images.unsplash.com/photo-1539768942893-daf91f67a386?w=400&q=85" alt=""></div>
            <div class="gal-img"><img src="https://images.unsplash.com/photo-1590073242678-70ee3fc28e8e?w=400&q=85" alt=""></div>
            <div class="gal-img"><img src="https://images.unsplash.com/photo-1572252009286-96f4f814b7b4?w=400&q=85" alt=""></div>
            <div class="gal-img"><img src="https://images.unsplash.com/photo-1555217851-6141535bd771?w=400&q=85" alt=""></div>
        @endif
      </div>
    </section>

  <section style="margin-bottom:80px;" class="reveal">
      <div class="section-eyebrow">Immersive Experience</div>
      <h2 class="section-heading" style="margin-bottom:28px;">360° <em>Virtual</em> Tour</h2>
      <div class="panorama-wrap">
        <div class="pano-header">
          <div class="pano-header-left">
            <div class="pano-badge"><i class="fas fa-vr-cardboard"></i></div>
            <div>
              <div class="pano-title">360° Immersive Experience</div>
            </div>
          </div>
          <span class="pano-hint">Explore the site in 3D · Click ⛶ for fullscreen</span>
        </div>
        
        <div style="width: 100%; height: 500px; border-radius: 0 0 16px 16px; overflow: hidden;">
            <iframe 
    src="{{ $destination->image_360 ?? 'https://mpembed.com/show/?m=sgMWWDvdKsV&mpu=497' }}" 
    width="100%" 
    height="500px" 
    frameborder="0" 
    allowfullscreen>
</iframe>
        </div>

      </div>
    </section>

    <section class="reveal">
      <div class="reviews-header">
        <div>
          <div class="section-eyebrow">Traveler Stories</div>
          <h2 class="section-heading" style="margin-bottom:0;">Explorer <em>Reviews</em></h2>
        </div>
        <div class="rating-big">
          <div class="num">{{ $destination->rating }}</div>
          <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <div class="count">{{ $destination->review_count }}+ verified reviews</div>
        </div>
      </div>
      <div class="review-card">
        <div class="review-header">
          <div class="review-avatar">SM</div>
          <div><div class="review-name">Sarah Mitchell</div><div class="review-date">October 2024</div></div>
          <div class="review-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
        </div>
        <p class="review-text">"The 360° virtual tour literally convinced me to book the trip on the spot. And let me tell you — the real thing is even more breathtaking."</p>
      </div>
    </section>
  </div>

  <aside>
    <div class="booking-card">
      <div class="booking-top">
        <img src="{{ $destination->image ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=600&q=80' }}" class="booking-img" alt="{{ $destination->name }}">
        <div class="booking-dest-name">{{ $destination->name }}, Egypt</div>
        <div class="booking-dest-loc"><i class="fas fa-map-marker-alt"></i> {{ $destination->location }}</div>
      </div>

      <div class="booking-body">
        <div class="info-pills">
          <span class="info-pill"><i class="fas fa-calendar-alt"></i> 7 Days / 6 Nights</span>
          <span class="info-pill"><i class="fas fa-plane-departure"></i> Daily Departures</span>
          <span class="info-pill"><i class="fas fa-users"></i> Groups Welcome</span>
        </div>

        <div class="price-block">
          <span class="price-from-lbl">Starting From</span>
          <div class="price-main">
            <sup>$</sup>{{ number_format($destination->price ?? 1299) }}<sub> /pp</sub>
          </div>
        </div>

        <div class="ai-box">
          <div class="ai-box-row">
            <div class="ai-icon"><i class="fas fa-bolt"></i></div>
            <div class="ai-lbl">Ziyara AI Assistant</div>
          </div>
          <p class="ai-text">"Planning for {{ $destination->name }}? Let me craft you a perfect itinerary — hotels, guides, and hidden gems included."</p>
        </div>

        <a href="{{ route('ai.planner', ['dest' => $destination->name]) }}" class="btn-plan">
          <i class="fas fa-wand-magic-sparkles"></i> Plan with AI
        </a>
        <a href="#" class="btn-book-now">
          <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i> Book This Experience
        </a>

        <div class="trust-row">
          <div class="trust-item"><i class="fas fa-shield-alt"></i> Secure</div>
          <div class="trust-item"><i class="fas fa-undo"></i> Free Cancel</div>
          <div class="trust-item"><i class="fas fa-headset"></i> 24/7 Support</div>
        </div>
      </div>
    </div>
  </aside>

</div>

<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
<script>
/* ─── HERO PARALLAX + NAV ─── */
const nav = document.getElementById('dynamic-nav');
const logo = document.getElementById('logo');
const links = document.querySelectorAll('#nav-links a');
const cta = document.getElementById('nav-cta');
const heroImg = document.getElementById('hero-img');

window.addEventListener('scroll', () => {
  const y = window.scrollY;
  if (heroImg) heroImg.style.transform = `scale(${1.08 + y/6000})`;

  if (y > 120) {
    nav.style.background = 'rgba(251,246,238,0.94)';
    nav.style.backdropFilter = 'blur(18px)';
    nav.style.boxShadow = '0 2px 20px rgba(26,20,10,0.07)';
    nav.style.borderBottom = '1px solid #E8DFD0';
    logo.classList.add('dark');
    links.forEach(l => l.classList.add('dark'));
    cta.style.color = '#1A2744'; cta.style.borderColor = '#C9BAA5';
  } else {
    nav.style.background = 'transparent';
    nav.style.backdropFilter = 'none';
    nav.style.boxShadow = 'none';
    nav.style.borderBottom = 'none';
    logo.classList.remove('dark');
    links.forEach(l => l.classList.remove('dark'));
    cta.style.color = '#fff'; cta.style.borderColor = 'rgba(255,255,255,0.35)';
  }
});

window.addEventListener('load', () => {
  const hc = document.getElementById('hero-content');
  if (hc) { hc.style.opacity='1'; hc.style.transform='translateY(0)'; }
});

const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ─── PANORAMA (مربوط بـ image_360) ─── */
pannellum.viewer('panorama', {
  type: 'equirectangular',
  panorama: '{{ $destination->image_360 ? asset("storage/" . $destination->image_360) : "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=4000&q=80" }}',
  autoLoad: true,
  autoRotate: -1.5,
  showFullscreenCtrl: true,
  showZoomCtrl: true,
  hfov: 100
});

/* 🆕 تعديل الـ AJAX الخاص بالـ Wishlist 🆕 */
/* 🆕 دالة الـ AJAX المتطورة لكشف الأخطاء 🆕 */
function toggleWish(btn, id, type) {
  // 1. تغيير فوري للشكل (عشان السائح يحس باستجابة سريعة جداً)
  const icon = btn.querySelector('i');
  const wasActive = btn.classList.contains('active');
  
  btn.classList.toggle('active');
  icon.className = wasActive ? 'far fa-heart' : 'fas fa-heart';
  icon.style.color = wasActive ? '#fff' : '#e74c3c';

  // 2. إرسال الطلب للسيرفر
  fetch('{{ route("wishlist.toggle") }}', {
      method: 'POST',
      headers: { 
          'Content-Type': 'application/json', 
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json' // السطر ده مهم جداً عشان يجبر لارفيل يرجعلنا الإيرور كـ نص نقدر نقراه
      },
      body: JSON.stringify({ id: id, type: type })
  })
  .then(async res => {
      // لو مش مسجل دخول، وديه لصفحة الدخول
      if (res.status === 401 || res.status === 419) {
          window.location.href = '{{ route("login") }}';
          return null;
      }
      // لو السيرفر ضرب إيرور (500)
      if (!res.ok) {
          const err = await res.json();
          throw new Error(err.message || 'مشكلة في السيرفر');
      }
      return res.json();
  })
  .then(data => {
      if(data && data.status) {
          console.log('Success:', data.status); // تم الحفظ بنجاح
      }
  })
  .catch(err => {
      // لو حصل إيرور، هنرجع لون القلب زي ما كان ونطلعلك المشكلة
      console.error('Backend Error:', err);
      alert('⚠️ السيرفر بيقول: ' + err.message);
      
      btn.classList.toggle('active');
      icon.className = wasActive ? 'fas fa-heart' : 'far fa-heart';
      icon.style.color = wasActive ? '#e74c3c' : '#fff';
  });
}
</script>
@endsection