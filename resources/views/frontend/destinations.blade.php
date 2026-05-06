@extends('layouts.frontend')

@section('title', 'Ziyara | Explore Egypt Destinations')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/destinations.css') }}">
@endsection

@section('content')
<main style="background: #FAF7F2; min-height: 100vh;">

  <!-- ─── HERO ─── -->
  <section class="dest-hero">
    <div class="hero-bg"></div>
    <div class="hero-grain"></div>
    <div class="hero-overlay-grad"></div>

    <div class="hero-content">
      <div class="hero-eyebrow">Curated by Experts</div>
      <h1 class="hero-title">Discover the <em>Magic</em><br>of Egypt</h1>
      <p class="hero-sub">Explore our handpicked destinations across the Nile, the desert, and beyond — and start your royal adventure today.</p>
      <div class="hero-search">
        <i class="fas fa-search" style="color:var(--text-muted);margin-right:4px;font-size:0.85rem;"></i>
        <input type="text" placeholder="Search a city, landmark, or experience…" id="searchInput" oninput="filterCards()">
        <button class="btn-search"><i class="fas fa-arrow-right me-1"></i> Search</button>
      </div>
    </div>

    <div class="hero-stats">
      <div class="stat-item">
        <span class="stat-num">{{ $destinations->count() }}+</span>
        <span class="stat-label">Destinations</span>
      </div>
      <div class="stat-sep"></div>
      <div class="stat-item">
        <span class="stat-num">5K+</span>
        <span class="stat-label">Happy Travellers</span>
      </div>
      <div class="stat-sep"></div>
      <div class="stat-item">
        <span class="stat-num">4.9</span>
        <span class="stat-label">Average Rating</span>
      </div>
    </div>
  </section>

  <!-- ─── MARQUEE ─── -->
  <div class="marquee-strip">
    <div class="marquee-inner" id="marquee">
      @php
        $items = ['Cairo', 'Luxor', 'Aswan', 'Sharm El-Sheikh', 'Hurghada', 'Alexandria', 'Siwa Oasis', 'Dahab', 'Abu Simbel', 'Valley of the Kings'];
        $icons = ['landmark', 'sun', 'water', 'umbrella-beach', 'fish', 'city', 'tree', 'wind', 'monument', 'scroll'];
        $doubled = array_merge($items, $items); // double for seamless loop
      @endphp
      @foreach($doubled as $i => $city)
      <div class="marquee-item">
        <i class="fas fa-{{ $icons[$i % count($icons)] }}"></i>
        {{ $city }}
        <i class="fas fa-diamond" style="font-size:0.4rem;opacity:0.4;"></i>
      </div>
      @endforeach
    </div>
  </div>

  <!-- ─── DESTINATIONS GRID ─── -->
  <section class="section-wrap">
    <div class="section-header">
      <div>
        <div class="section-label">All Destinations</div>
        <h2 class="section-title">Our <em>Featured</em> Places</h2>
      </div>
      <div class="filter-pills">
        <button class="pill active" onclick="filterPill(this,'all')">All</button>
        <button class="pill" onclick="filterPill(this,'historical')"><i class="fas fa-landmark me-1"></i> Historical</button>
        <button class="pill" onclick="filterPill(this,'beach')"><i class="fas fa-umbrella-beach me-1"></i> Beach</button>
        <button class="pill" onclick="filterPill(this,'desert')"><i class="fas fa-sun me-1"></i> Desert</button>
        <button class="pill" onclick="filterPill(this,'nile')"><i class="fas fa-water me-1"></i> Nile</button>
      </div>
    </div>

    <div class="dest-grid" id="destGrid">
      @forelse($destinations as $index => $dest)
        <div class="dest-card" data-name="{{ strtolower($dest->name) }}" data-type="{{ strtolower($dest->category ?? 'historical') }}">
          <div class="dest-img-wrap">
            <span class="dest-badge">
              <i class="fas fa-star"></i> Top Rated
            </span>
            <a href="{{ route('ai.planner', ['city' => $dest->name]) }}" class="dest-ai-btn" title="Plan with AI" onclick="event.stopPropagation()">
              <i class="fas fa-robot"></i>
            </a>
            <img
              src="{{ $dest->image ? asset('storage/' . $dest->image) : asset('frontend/assets/img/default-destination.jpg') }}"
              alt="{{ $dest->name }}"
              loading="lazy"
            >
            <div class="dest-location-strip">
              <i class="fas fa-map-marker-alt"></i>
              {{ $dest->location ?? 'Egypt' }}
            </div>
          </div>

          <div class="dest-body">
            <h3 class="dest-name">{{ $dest->name }}</h3>

            @if($dest->description)
            <p class="dest-desc">{{ Str::limit($dest->description, 90) }}</p>
            @endif

            <div class="dest-tags">
              <span class="dest-tag"><i class="fas fa-compass me-1"></i>Explore</span>
              @if($dest->duration)
              <span class="dest-tag"><i class="fas fa-clock me-1"></i>{{ $dest->duration }}</span>
              @endif
              @if($index === 0)
              <span class="dest-tag" style="background:rgba(168,116,42,0.15);"><i class="fas fa-fire me-1"></i>Most Popular</span>
              @endif
            </div>

            <div class="dest-footer">
              <div class="dest-rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                <span>4.8 ({{ rand(60, 250) }} reviews)</span>
              </div>
              <a href="{{ route('destinations.show', $dest->id) }}" class="btn-explore">
                Explore <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="empty-state">
          <img src="https://cdn-icons-png.flaticon.com/512/7465/7465710.png" alt="No Destinations">
          <h3>No Destinations Yet</h3>
          <p>Visit the Admin Panel to add beautiful Egyptian destinations.</p>
        </div>
      @endforelse
    </div>
  </section>

  <!-- ─── CTA BANNER ─── -->
  <div class="cta-banner">
    <div class="cta-text">
      <div class="cta-eyebrow">AI-Powered Planning</div>
      <h2 class="cta-title">Let AI Craft Your<br><em>Perfect Itinerary</em></h2>
      <p class="cta-sub">Tell us your dream — we build the journey. Smart, personal, unforgettable.</p>
    </div>
    <a href="{{ route('ai.planner') }}" class="btn-cta">
      <i class="fas fa-robot"></i>
      Plan with AI
      <i class="fas fa-arrow-right"></i>
    </a>
  </div>

</main>

<script>
// Search filter
function filterCards() {
  const q = document.getElementById('searchInput').value.toLowerCase().trim();
  document.querySelectorAll('.dest-card').forEach(card => {
    const name = card.dataset.name || '';
    card.style.display = name.includes(q) ? '' : 'none';
  });
}

// Pill filter
let activePill = 'all';
function filterPill(el, type) {
  activePill = type;
  document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
  el.classList.add('active');
  document.querySelectorAll('.dest-card').forEach(card => {
    if (type === 'all' || (card.dataset.type || '').includes(type)) {
      card.style.display = '';
    } else {
      card.style.display = 'none';
    }
  });
}

// Subtle parallax on hero bg
window.addEventListener('scroll', () => {
  const bg = document.querySelector('.hero-bg');
  if (bg) {
    const scrolled = window.scrollY;
    bg.style.transform = `scale(1.06) translateY(${scrolled * 0.25}px)`;
  }
});
</script>
@endsection