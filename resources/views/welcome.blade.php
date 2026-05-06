@extends('layouts.frontend')
@section('title', 'Ziyara — Discover Egypt Like Never Before')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/the_main.css') }}">
@endsection

@section('content')

{{-- HERO --}}
<section class="hero">
  <div class="hero-watermark">ZIYARA</div>
  <div class="hero-left">
    <div class="hero-tag"><span class="hero-tag-dot"></span>{{ __('msg.hero_tag') }}</div>
    <h1 class="hero-title">{!! __('msg.hero_title') !!}</h1>
    <p class="hero-desc">{{ __('msg.hero_desc') }}</p>
    <div class="hero-actions">
      <a href="{{ route('trips.index') }}" class="btn-primary"><i class="fas fa-compass"></i> {{ __('msg.btn_explore') }}</a>
      <a href="{{ route('ai.planner') }}" class="btn-outline"><i class="fas fa-robot"></i> {{ __('msg.btn_ai') }}</a>
    </div>
    <div class="hero-stats">
      <div class="h-stat"><span class="h-stat-num">50<sup>+</sup></span><span class="h-stat-label">Destinations</span></div>
      <div class="h-stat-sep"></div>
      <div class="h-stat"><span class="h-stat-num">2K<sup>+</sup></span><span class="h-stat-label">Travelers</span></div>
      <div class="h-stat-sep"></div>
      <div class="h-stat"><span class="h-stat-num">4.9<sup>★</sup></span><span class="h-stat-label">Rating</span></div>
    </div>
  </div>
  <div class="hero-right">
    @php $featured=$destinations->where('is_featured',true)->first()??$destinations->first();@endphp
    @if($featured)
    <div class="hero-photo-frame">
      <img src="{{ asset('storage/'.$featured->image) }}" alt="{{ $featured->name }}">
      <div class="hero-photo-badge">Featured Destination<span class="hero-photo-price">${{ $featured->price }}<small>/person</small></span></div>
      <div class="hero-photo-label"><h3>{{ $featured->name }}</h3><p>📍 {{ $featured->location }}</p></div>
    </div>
    @else
    <div class="hero-photo-frame"><img src="https://images.unsplash.com/photo-1539650116574-8efeb43e2750?auto=format&fit=crop&w=800&q=80" alt="Egypt"></div>
    @endif
    <div class="hero-cards-row">
      <div class="hero-mini-card"><div class="mini-icon gold-bg">🏛️</div><div><div class="mini-card-title">50+ Sites</div><div class="mini-card-sub">Curated wonders</div></div></div>
      <div class="hero-mini-card"><div class="mini-icon navy-bg">🤖</div><div><div class="mini-card-title">AI Planner</div><div class="mini-card-sub">Ready in 3 seconds</div></div></div>
      <div class="hero-mini-card"><div class="mini-icon terra-bg">✅</div><div><div class="mini-card-title">Safe Booking</div><div class="mini-card-sub">100% guaranteed</div></div></div>
    </div>
  </div>
</section>

{{-- MARQUEE --}}
<div class="marquee-wrap"><div class="marquee-track">
@php $items=[['icon'=>'robot','text'=>'AI-Powered Planning'],['icon'=>'shield-alt','text'=>'Secure Booking'],['icon'=>'headset','text'=>'24/7 Support'],['icon'=>'map-marked-alt','text'=>'Expert Local Guides'],['icon'=>'tag','text'=>'Best Price Guarantee'],['icon'=>'award','text'=>'Award-Winning'],['icon'=>'plane','text'=>'5K+ Travelers'],['icon'=>'star','text'=>'Top Rated']];$d=array_merge($items,$items);@endphp
@foreach($d as $p)<div class="marquee-item"><i class="fas fa-{{ $p['icon'] }}"></i> {{ $p['text'] }}</div><span class="m-gem">◆</span>@endforeach
</div></div>

{{-- HOW IT WORKS --}}
<section class="how-section" id="how-it-works">
  <div class="how-inner">
    <div class="how-top reveal">
      <div class="eyebrow" style="justify-content:center">Simple &amp; Fast</div>
      <h2 class="h-display" style="text-align:center;margin-bottom:12px">How <em>Ziyara</em> Works</h2>
      <p class="lead" style="text-align:center;margin:0 auto">Plan your dream Egypt trip in 4 simple steps — from browsing to boarding.</p>
    </div>
    <div class="how-grid">
      @php $steps=[['i'=>'search','n'=>'01','t'=>'Choose Your Style','d'=>'Browse curated packages or let our AI create a custom itinerary based on your interests and travel style.'],['i'=>'magic','n'=>'02','t'=>'Personalize Your Trip','d'=>'Tell us your budget, duration, and passions. Our AI crafts the perfect Egyptian adventure just for you.'],['i'=>'calendar-check','n'=>'03','t'=>'Confirm & Book','d'=>'Review your full itinerary and complete secure checkout in under a minute — no hidden fees.'],['i'=>'plane-departure','n'=>'04','t'=>'Pack & Explore!','d'=>'Receive your full guide, meet your local expert, and experience Egypt like royalty.']];@endphp
      @foreach($steps as $idx=>$s)
      <div class="how-card reveal" style="transition-delay:{{ $idx*.1 }}s">
        <div class="how-card-num">{{ $s['n'] }}</div>
        <div class="how-icon-ring"><i class="fas fa-{{ $s['i'] }}"></i></div>
        <h3 class="how-card-title">{{ $s['t'] }}</h3>
        <p class="how-card-desc">{{ $s['d'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- DESTINATIONS --}}
<section class="dest-section" id="destinations">
  <div class="dest-inner">
    <div class="dest-head reveal">
      <div>
        <div class="eyebrow">Egypt Awaits</div>
        <h2 class="h-display">Top <em>Destinations</em></h2>
        <p class="lead" style="margin-top:10px">Explore Egypt's most breathtaking locations, from ancient wonders to natural marvels.</p>
      </div>
      <a href="{{ route('destinations.index') }}" class="btn-line">View All Destinations <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="dest-grid">
      @foreach($destinations->take(6) as $i=>$dest)
      <a href="{{ route('destinations.show',$dest->id) }}" class="d-card reveal" style="transition-delay:{{ ($i%3)*.1 }}s">
        <div class="d-card-img">
          <img src="{{ asset('storage/'.$dest->image) }}" alt="{{ $dest->name }}">
          <div class="d-badge"><i class="fas fa-star"></i> Top Rated</div>
          <div class="d-rating"><i class="fas fa-star"></i> {{ $dest->rating??'5.0' }}</div>
          <div class="d-loc"><i class="fas fa-map-marker-alt"></i> {{ $dest->location??'Egypt' }}</div>
          <div class="d-emoji">@if($dest->category=='pharaonic')🏛️@elseif($dest->category=='coastal')🌊@else🌴@endif</div>
        </div>
        <div class="d-body">
          <h3 class="d-name">{{ $dest->name }}</h3>
          @if($dest->description)<p class="d-desc">{{ Str::limit($dest->description,80) }}</p>@endif
          <div class="d-foot">
            <div class="d-price">${{ $dest->price??'0' }}<small> / person</small></div>
            <span class="btn-card">Explore <i class="fas fa-arrow-right"></i></span>
          </div>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>

{{-- AI SECTION --}}
<section class="ai-section">
  <div class="ai-inner">
    <div class="ai-terminal reveal from-left">
      <div class="term-bar"><div class="tdot r"></div><div class="tdot y"></div><div class="tdot g"></div><div class="tbar-title">ziyara-ai-planner.exe</div></div>
      <div class="term-body">
        <div class="tline"><span class="tp">›</span><span class="tt">Interest: <span class="th">Pharaonic + Beach</span></span></div>
        <div class="tline"><span class="tp">›</span><span class="tt">Duration: <span class="th">7 days</span> · Budget: <span class="th">$1,200</span></span></div>
        <div class="tline"><span class="tp">›</span><span class="tt">Travelers: <span class="th">2 persons</span></span></div>
        <div class="tline"><span class="tp" style="color:#1A8A6E">⚡</span><span class="tres">Generating itinerary...</span></div>
        <div class="tline"><span class="tp" style="color:#1A7A58">✓</span><span class="tok">Plan ready in 2.3s! <span class="cursor-blink"></span></span></div>
        <div class="term-result-box">
          <div class="trb-title">🏛️ The Ultimate Egypt Experience</div>
          <div class="tday"><span class="tday-num">Day 1</span><span class="tday-text">Arrive Cairo · Khan el-Khalili · Nile dinner cruise</span></div>
          <div class="tday"><span class="tday-num">Day 2</span><span class="tday-text">Giza Pyramids at sunrise · Sphinx · Memphis ruins</span></div>
          <div class="tday"><span class="tday-num">Day 3–4</span><span class="tday-text">Fly to Sharm El-Sheikh · Snorkeling at Ras Mohammed</span></div>
          <div class="tday"><span class="tday-num">Day 5–7</span><span class="tday-text">Luxor temples · Valley of the Kings · Nile felucca</span></div>
        </div>
      </div>
    </div>
    <div class="ai-content reveal from-right">
      <div class="eyebrow" style="color:var(--terra)">Powered by Gemini AI</div>
      <h2 class="h-display" style="margin-bottom:14px">Your Personal<br>Egypt <em>Travel AI</em></h2>
      <p class="lead">Tell us your dream trip — we design the perfect Egyptian itinerary in seconds, tailored to your interests, budget, and time.</p>
      <div class="ai-feats">
        <div class="ai-feat"><div class="ai-feat-icon"><i class="fas fa-brain"></i></div><p class="ai-feat-text">Intelligent planning for pharaonic, beach, desert, or mixed Egyptian experiences.</p></div>
        <div class="ai-feat"><div class="ai-feat-icon"><i class="fas fa-coins"></i></div><p class="ai-feat-text">Smart budget optimization — best experience for your exact travel budget.</p></div>
        <div class="ai-feat"><div class="ai-feat-icon"><i class="fas fa-clock"></i></div><p class="ai-feat-text">Day-by-day itinerary generation — every hour planned for maximum exploration.</p></div>
      </div>
      <a href="{{ route('ai.planner') }}" class="btn-ai"><i class="fas fa-magic"></i> Try AI Planner Free</a>
    </div>
  </div>
</section>

{{-- TESTIMONIALS --}}
<section class="testi-section">
  <div class="testi-inner">
    <div class="testi-top reveal">
      <div class="eyebrow" style="justify-content:center">Real Stories</div>
      <h2 class="h-display" style="text-align:center;margin-bottom:12px">Travelers <em>Love</em> Ziyara</h2>
      <p class="lead" style="margin:0 auto;text-align:center">Join thousands of travelers who discovered Egypt's magic through Ziyara.</p>
    </div>
    <div class="testi-grid">
      @php $ts=[['flag'=>'🇺🇸','bg'=>'rgba(241,165,1,.08)','n'=>'Sarah Mitchell','f'=>'New York, USA','q'=>'The AI planner was absolutely mind-blowing. It designed a 10-day itinerary that perfectly matched our interests in seconds. Every detail was perfectly planned!'],['flag'=>'🇬🇧','bg'=>'rgba(14,18,53,.07)','n'=>'James & Emma Clarke','f'=>'London, UK','q'=>"We booked the Nile Cruise for our honeymoon and it was pure magic. Ziyara's team handled everything perfectly — from airport pickup to temple tours."],['flag'=>'🇩🇪','bg'=>'rgba(241,165,1,.08)','n'=>'Laura Schneider','f'=>'Berlin, Germany','q'=>'As a solo female traveler, I was nervous about visiting Egypt alone. Ziyara made me feel completely safe throughout my entire 8-day adventure. Life-changing!']];@endphp
      @foreach($ts as $i=>$t)
      <div class="t-card reveal" style="transition-delay:{{ $i*.12 }}s">
        <div class="t-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
        <p class="t-quote">{{ $t['q'] }}</p>
        <div class="t-author"><div class="t-avatar" style="background:{{ $t['bg'] }}">{{ $t['flag'] }}</div><div><div class="t-name">{{ $t['n'] }}</div><div class="t-from">{{ $t['f'] }}</div></div></div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA --}}
<div class="cta-wrap">
  <div class="cta-box reveal">
    <div class="cta-frame tl"></div><div class="cta-frame tr"></div><div class="cta-frame bl"></div><div class="cta-frame br"></div>
    <span class="cta-eyebrow">Start Today</span>
    <h2 class="cta-title">Ready to Explore<br><em>Ancient Egypt?</em><br><strong>Your Adventure Awaits.</strong></h2>
    <p class="cta-sub">Join thousands of travelers who chose Ziyara for an unforgettable Egyptian journey.</p>
    <div class="cta-btns">
      <a href="{{ route('trips.index') }}" class="btn-primary" style="padding:15px 36px;font-size:.9rem"><i class="fas fa-compass"></i> Browse All Trips</a>
      <a href="{{ route('ai.planner') }}" class="btn-outline" style="padding:14px 32px;font-size:.9rem"><i class="fas fa-robot"></i> Build My AI Trip</a>
    </div>
  </div>
</div>

<script>
const obs=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');obs.unobserve(e.target)}})},{threshold:.1});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
window.addEventListener('scroll',()=>{const f=document.querySelector('.hero-photo-frame img');if(f)f.style.transform=`scale(1.04) translateY(${window.scrollY*.15}px)`;},{passive:true});
</script>
@endsection