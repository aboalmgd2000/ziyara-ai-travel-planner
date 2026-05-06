@extends('layouts.frontend')

@section('content')
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/trips.css') }}">



<section class="hero">
    <div class="float-badge badge-1"><div class="dot" style="background:#0A6E5A;"></div> 4.9★ Rated Platform</div>
    <div class="float-badge badge-2"><i class="fas fa-bolt" style="color:#B5852A;font-size:0.75rem;"></i> AI-Powered Planning</div>
    <div class="float-badge badge-3"><i class="fas fa-shield-alt" style="color:#1A2744;font-size:0.75rem;"></i> Verified Experiences</div>

    <svg class="hero-arch" viewBox="0 0 700 200" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 200 Q100 80 200 200 Q300 80 400 200 Q500 80 600 200 Q650 120 700 200" stroke="#E8DFD0" stroke-width="1.5" fill="none"/>
        <path d="M50 200 L350 10 L650 200" fill="#F3EBD9" opacity="0.6"/>
    </svg>

    <div class="hero-inner">
        <div class="hero-eyebrow"><span class="badge-icon"><i class="fas fa-star"></i></span> Egypt's #1 AI-Powered Platform</div>
        <h1 class="hero-title">{!! __('msg.trips_hero_title') !!}</h1>
        <p class="hero-sub">{{ __('msg.trips_hero_sub') }}</p>

        <div class="switcher">
            <button class="sw-btn active" id="btn-pkgs" onclick="showTab('pkgs')"><i class="fas fa-compass"></i> {{ __('msg.btn_explore') }}</button>
            <button class="sw-btn" id="btn-ai" onclick="showTab('ai')"><i class="fas fa-wand-magic-sparkles"></i> {{ __('msg.btn_ai') }}</button>
        </div>

        <div class="stats-row">
            <div class="stat-cell"><span class="stat-num">12K+</span><div class="stat-lbl">Happy Travelers</div></div>
            <div class="stat-cell"><span class="stat-num">48</span><div class="stat-lbl">Curated Routes</div></div>
            <div class="stat-cell"><span class="stat-num">4.9★</span><div class="stat-lbl">Avg. Rating</div></div>
        </div>
    </div>
</section>

<div class="main">

    <div id="view-pkgs">
        <div class="sec-header">
            <div class="sec-tag">Handcrafted for Royalty</div>
            <h2 class="sec-title">Our <em>Signature</em> Packages</h2>
        </div>

        @forelse($packages as $package)
          <div class="trip-card">
                <div class="card-img" style="position: relative;">
                    @php
                        $fallbacks = [
                            'pharaonic' => 'https://images.unsplash.com/photo-1503177119275-0aa32b3a9368?w=700',
                            'beach'     => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=700',
                            'default'   => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700'
                        ];
                        $img = $package->image ? asset('storage/' . $package->image) : ($fallbacks[$package->category] ?? $fallbacks['default']);
                    @endphp
                    
                    <a href="{{ route('package.show', $package->id) }}" style="display: block; width: 100%; height: 100%;">
                        <img src="{{ $img }}" alt="{{ $package->title }}">
                    </a>
                    
                    <button class="wishlist-btn-trip {{ Auth::check() && Auth::user()->wishlists->where('wishlistable_id', $package->id)->where('wishlistable_type', 'App\Models\Package')->count() > 0 ? 'active' : '' }}" 
                            onclick="toggleWishlist({{ $package->id }}, 'App\\Models\\Package', this)"
                            style="position: absolute; top: 15px; right: 15px; background: white; border: none; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.2); cursor: pointer; z-index: 10;">
                        <i class="fa-heart {{ Auth::check() && Auth::user()->wishlists->where('wishlistable_id', $package->id)->where('wishlistable_type', 'App\Models\Package')->count() > 0 ? 'fas' : 'far' }}" style="color: #e74c3c;"></i>
                    </button>

                    <div class="card-img-badge"><i class="fas fa-crown"></i> {{ ucfirst($package->category) }}</div>
                    <div class="card-img-days">
                        <span class="d-num">{{ filter_var($package->duration, FILTER_SANITIZE_NUMBER_INT) ?: 7 }}</span>
                        <span class="d-lbl">{{ __('msg.days_label') }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-cat">{{ ucfirst($package->category) }}</div>
                    
                    <a href="{{ route('package.show', $package->id) }}" style="text-decoration: none; color: inherit; transition: 0.3s;">
                        <h2 class="card-title" onmouseover="this.style.color='#0A6E5A'" onmouseout="this.style.color='inherit'">{{ $package->title }}</h2>
                    </a>
                    
                    <p class="card-desc">{{ Str::limit($package->description, 160) }}</p>
                    
                    <div class="hl-wrap">
                        @php
                            $hls = is_array($package->highlights) ? $package->highlights : json_decode($package->highlights, true);
                        @endphp
                        @if($hls)
                            @foreach($hls as $highlight)
                                <span class="hl-tag">✨ {{ $highlight }}</span>
                            @endforeach
                        @endif
                    </div>

                    <div class="card-footer">
                        <div>
                            <div class="price-from">Starting from</div>
                            <div class="price-val">{{ format_price($package->price) }}</div>
                        </div>
                        <button class="btn-book" onclick="location.href='{{ route('trip.customize', ['trip' => $package->title, 'base_price' => (float)$package->price, 'days' => 5, 'dest' => $package->main_destination]) }}'">
                            Customize & Book <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <p style="text-align: center; color: var(--text-secondary); grid-column: 1/-1; padding: 50px;">No packages found in the database.</p>
        @endforelse
    </div>

    <div id="view-ai" style="display:none;">
    <div class="sec-header">
        <div class="sec-tag">Powered by Artificial Intelligence</div>
        <h2 class="sec-title">Build Your <em>Dream</em> Trip</h2>
    </div>

    <div class="ai-wrap">
        <div class="step-track" id="step-track">
            <div class="step-node"><div class="step-circle active" id="sc1">1</div><div class="step-label-txt active" id="sl1">{{ __('msg.step_duration') }}</div></div>
            <div class="step-line" id="line12"></div>
            <div class="step-node"><div class="step-circle" id="sc2">2</div><div class="step-label-txt" id="sl2">G{{ __('msg.step_group') }}</div></div>
            <div class="step-line" id="line23"></div>
            <div class="step-node"><div class="step-circle" id="sc3">3</div><div class="step-label-txt" id="sl3">{{ __('msg.step_prefs') }}</div></div>
        </div>

        <form id="aiForm">
            @csrf

            {{-- ===== STEP 1: DATE + DAYS ===== --}}
            <div class="ai-step active" id="step1">
                <div class="pref-card">
                    <h2 class="pref-title">When is Your <em>Adventure</em>?</h2>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:1.25rem;">
                        <div>
                            <label class="inp-label">Start Date <span style="color:var(--teal)">*</span></label>
                            <input type="date" id="startDate" class="custom-inp" style="width:100%;" 
                                   min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                        </div>
                        <div>
                            <label class="inp-label">Number of Days <span style="color:var(--teal)">*</span></label>
                            <input type="number" id="numDays" class="custom-inp" style="width:100%;" 
                                   placeholder="e.g. 7" value="7" min="1" max="30">
                        </div>
                    </div>

                    <div style="background:var(--bg-secondary,#f7f3ec);border-radius:10px;padding:12px 14px;font-size:13px;color:var(--text-secondary);display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-circle-info" style="color:var(--teal);"></i>
                        The AI will plan each day of your trip based on your start date.
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn-next" onclick="nextStep(2)">Continue <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            {{-- ===== STEP 2: GROUP ===== --}}
            <div class="ai-step" id="step2">
                <div class="pref-card">
                    <h2 class="pref-title">Who's coming <em>With You</em>?</h2>
                    <div class="vis-grid">
                        <div class="vis-opt" onclick="selectOpt(this)"><i class="fas fa-user"></i>Solo</div>
                        <div class="vis-opt selected" onclick="selectOpt(this)"><i class="fas fa-user-friends"></i>Couple</div>
                        <div class="vis-opt" onclick="selectOpt(this)"><i class="fas fa-users"></i>Family</div>
                        <div class="vis-opt" onclick="selectOpt(this)"><i class="fas fa-bus"></i>Group</div>
                    </div>
                    <div class="step-actions">
                        <button type="button" class="btn-back" onclick="nextStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
                        <button type="button" class="btn-next" onclick="nextStep(3)">Continue <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            {{-- ===== STEP 3: PREFERENCES ===== --}}
            <div class="ai-step" id="step3">
                <div class="pref-card">
                    <h2 class="pref-title">Set Your <em>Preferences</em></h2>

                    {{-- Multi-select vibes --}}
                    <div class="input-block">
                        <label class="inp-label">Travel Vibes <small style="color:var(--text-secondary)">(pick one or more)</small></label>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:6px;" id="vibeGrid">
                            <div class="vibe-chip selected" data-vibe="pharaonic" onclick="toggleVibe(this)">
                                <span class="vc-icon">🏛️</span><span class="vc-lbl">Pharaonic</span>
                            </div>
                            <div class="vibe-chip" data-vibe="beach" onclick="toggleVibe(this)">
                                <span class="vc-icon">🌊</span><span class="vc-lbl">Beach</span>
                            </div>
                            <div class="vibe-chip" data-vibe="adventure" onclick="toggleVibe(this)">
                                <span class="vc-icon">🏜️</span><span class="vc-lbl">Adventure</span>
                            </div>
                            <div class="vibe-chip" data-vibe="cultural" onclick="toggleVibe(this)">
                                <span class="vc-icon">🕌</span><span class="vc-lbl">Cultural</span>
                            </div>
                            <div class="vibe-chip" data-vibe="cruise" onclick="toggleVibe(this)">
                                <span class="vc-icon">🚢</span><span class="vc-lbl">Nile Cruise</span>
                            </div>
                            <div class="vibe-chip" data-vibe="luxury" onclick="toggleVibe(this)">
                                <span class="vc-icon">✨</span><span class="vc-lbl">Luxury</span>
                            </div>
                        </div>
                        <div id="vibeError" style="display:none;color:#e74c3c;font-size:12px;margin-top:6px;">
                            <i class="fas fa-triangle-exclamation"></i> Please select at least one vibe.
                        </div>
                    </div>

                    {{-- Optional destination --}}
                    <div class="input-block" style="margin-top:1.1rem;">
                        <label class="inp-label">
                            Specific destination? 
                            <span style="color:var(--text-secondary);font-weight:400">(optional)</span>
                        </label>
                        <input type="text" id="specificDest" class="custom-inp" style="width:100%;"
                               placeholder="e.g. Luxor, Aswan, Sharm El Sheikh…">
                        <div style="font-size:11px;color:var(--text-secondary);margin-top:5px;display:flex;align-items:center;gap:5px;">
                            <i class="fas fa-wand-magic-sparkles" style="color:var(--teal);font-size:10px;"></i>
                            Leave empty — AI will suggest the best destinations for your vibes
                        </div>
                    </div>

                    {{-- Budget --}}
                    <div class="input-block" style="margin-top:1.1rem;">
                        <label class="inp-label">Budget Per Person (USD)</label>
                        <div class="budget-field">
                            <span class="bud-cur">USD</span>
                            <input type="number" id="budgetText" class="bud-inp" value="4100" oninput="syncBudSlider(this.value)">
                        </div>
                        <input type="range" class="lux-slider" id="budgetSlider" min="50" max="10000" step="50" value="4100" oninput="syncBudInput(this.value)">
                    </div>

                    <div class="step-actions">
                        <button type="button" class="btn-back" onclick="nextStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
                        <button type="button" id="btnGenerate" class="btn-next" onclick="generateMagicReal()" style="background:var(--teal);">
                            Generate Plan <i class="fas fa-wand-magic-sparkles"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="loader-box" id="loader">
            <div class="loader-spin"></div>
            <div class="loader-title">{{ __('msg.ai_loader') }}</div>
        </div>

        <div id="ai-result-box">
            <div class="res-card">
                <img id="res-img" class="res-img" src="">
                <div class="res-body">
                    <h2 class="res-title" id="res-title"></h2>
                    <p class="res-desc" id="res-desc"></p>
                    <div class="res-dest"><i class="fas fa-map-marker-alt"></i><span id="res-dest"></span></div>
                    <div class="hl-wrap" id="res-hl"></div>
                    <div class="itin-box"><div id="res-itin"></div></div>
                </div>
                <div class="res-footer">
                    <div><div class="res-price-label">Estimated Cost</div><div class="res-price" id="res-price"></div></div>
                    <button class="btn-book" id="res-cta" style="background:var(--teal);">Customize Trip <i class="fas fa-sliders-h"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
/* 1. دالة التبديل بين التابات (دي اللي كانت ناقصة وموقفة الزرار) */
function showTab(t) {
    const pkgs = document.getElementById('view-pkgs');
    const ai = document.getElementById('view-ai');
    const btnPkgs = document.getElementById('btn-pkgs');
    const btnAi = document.getElementById('btn-ai');

    if (t === 'pkgs') {
        pkgs.style.display = 'block';
        ai.style.display = 'none';
        btnPkgs.classList.add('active');
        btnAi.classList.remove('active');
    } else {
        pkgs.style.display = 'none';
        ai.style.display = 'block';
        btnAi.classList.add('active');
        btnPkgs.classList.remove('active');
    }
}

/* 2. دالات المساعدة للـ Steps والـ Slider */
function nextStep(n) {
    document.querySelectorAll('.ai-step').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + n).classList.add('active');
    [1, 2, 3].forEach(i => {
        const c = document.getElementById('sc' + i);
        if (c) c.className = 'step-circle' + (i < n ? ' done' : i === n ? ' active' : '');
    });
}

function selectOpt(el) { 
    el.closest('.vis-grid').querySelectorAll('.vis-opt').forEach(o => o.classList.remove('selected')); 
    el.classList.add('selected'); 
}

function toggleVibe(el) { 
    el.classList.toggle('selected'); 
    document.getElementById('vibeError').style.display = 'none'; 
}

function getSelectedVibes() { 
    return [...document.querySelectorAll('#vibeGrid .vibe-chip.selected')].map(el => el.dataset.vibe); 
}

function syncBudInput(v) { document.getElementById('budgetText').value = v; updateProg(v); }
function syncBudSlider(v) { v = Math.min(10000, Math.max(50, +v)); document.getElementById('budgetSlider').value = v; updateProg(v); }
function updateProg(v) { document.getElementById('budgetSlider').style.setProperty('--prog', ((v - 50) / 9950 * 100).toFixed(1) + '%'); }

/* 3. دالة توليد الخطة والتحويل للصفحة الجديدة */
async function generateMagicReal() {
    const days = document.getElementById('numDays').value || '7';
    const startDate = document.getElementById('startDate').value;
    const budget = document.getElementById('budgetText').value;
    const vibes = getSelectedVibes();
    const specificDest = document.getElementById('specificDest').value.trim();

    if (!vibes.length) { 
        document.getElementById('vibeError').style.display = 'block'; 
        return; 
    }
    
    // إخفاء الفورم وإظهار اللودر
    document.getElementById('aiForm').style.display = 'none';
    document.getElementById('step-track').style.display = 'none';
    document.getElementById('loader').classList.add('visible');

   try {
        const response = await fetch('{{ route("ai.generate") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ days, start_date: startDate, interest: vibes, specific_dest: specificDest, budget })
        });

        const plan = await response.json();

        // السطر ده هو السر: بنحول الـ Object لنص JSON عشان السيشين ميفقدش البيانات
        const planString = JSON.stringify(plan);

        const saveRes = await fetch('{{ route("ai.save-session") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                plan: planString, // بنبعته كنص
                days: days,
                start_date: startDate
            })
        });

        if (saveRes.ok) {
            window.location.href = '{{ route("ai.itinerary-view") }}';
        }

    } catch (e) {
        console.error(e);
        alert('Error generating your royal plan.');
    }

}
</script>
@endsection