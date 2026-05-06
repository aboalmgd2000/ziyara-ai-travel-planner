@extends('layouts.frontend')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/customize_trip.css') }}">



<div class="page-wrap">

  <div class="page-header">
    <div class="header-eyebrow">Step 2 of 3</div>
    <h1 class="page-title">Tailor Your <em>{{ $tripName }}</em></h1>
    <p class="page-subtitle">Customize your stay and services for your trip to <strong style="color:var(--gold-light)">{{ $mainDest }}</strong>.</p>
  </div>

  <div class="layout">
    <div class="options-col">

      <div class="section-card" id="sec-transfer">
        <h3 class="section-title">
          <span class="num">1</span>
          <i class="fas fa-car-side"></i>
          Arrival Transfers
        </h3>
        <div class="transfer-grid">
          <div class="transfer-card selected" onclick="selectTransfer(this, 0, 'Standard Van')" id="trans-standard">
            <div class="transfer-icon"><i class="fas fa-shuttle-van"></i></div>
            <div class="transfer-name">Standard Van</div>
            <div class="transfer-desc">Comfortable shared tourist van with A/C.</div>
            <div class="transfer-price">Included</div>
          </div>
          <div class="transfer-card" onclick="selectTransfer(this, 150, 'VIP Sedan')" id="trans-vip">
            <div class="transfer-icon"><i class="fas fa-car"></i></div>
            <div class="transfer-name">VIP Sedan</div>
            <div class="transfer-desc">Private Mercedes E-Class, meet & greet.</div>
            <div class="transfer-price">+ $150</div>
          </div>
          <div class="transfer-card" onclick="selectTransfer(this, 1000, 'Helicopter')" id="trans-heli">
            <div class="transfer-icon"><i class="fas fa-helicopter"></i></div>
            <div class="transfer-name">Helicopter</div>
            <div class="transfer-desc">Fly above the Nile. Arrive in style.</div>
            <div class="transfer-price">+ $1,000</div>
          </div>
        </div>
      </div>

      <div class="section-card" id="sec-guide">
        <h3 class="section-title">
          <span class="num">2</span>
          <i class="fas fa-compass"></i>
          Choose Your Expert Guide
        </h3>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div class="guide-card selected" onclick="selectGuide(this, 0, 'Independent Explorer')">
            <div class="guide-avatar"><i class="fas fa-compass"></i></div>
            <div class="guide-info">
              <div class="guide-name">Independent Explorer</div>
              <div class="guide-meta">I prefer to discover on my own.</div>
            </div>
            <div class="guide-price-tag">
              <span class="guide-price-amount">+$0</span>
              <span class="guide-price-label">Included</span>
            </div>
          </div>

          @foreach($guides as $guide)
          <div class="guide-card" onclick="selectGuide(this, 80, '{{ $guide->name }}')">
            <div class="guide-avatar">
              <img src="{{ $guide->image ? asset('storage/'.$guide->image) : 'https://ui-avatars.com/api/?name='.urlencode($guide->name).'&background=D4B483&color=fff' }}" alt="{{ $guide->name }}">
            </div>
            <div class="guide-info">
              <div class="guide-stars">
                @for($i=0; $i<5; $i++) <i class="fas fa-star"></i> @endfor
                <span>5.0 (Verified)</span>
              </div>
              <div class="guide-name">{{ $guide->name }}</div>
              <div class="guide-meta">{{ is_array($guide->languages) ? implode(', ', $guide->languages) : $guide->languages }}</div>
            </div>
            <div class="guide-price-tag">
              <span class="guide-price-amount">+$80</span>
              <span class="guide-price-label">per day</span>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <div class="section-card" id="sec-hotel">
        <h3 class="section-title">
          <span class="num">3</span>
          <i class="fas fa-hotel"></i>
          Select Accommodation
        </h3>
        <div>
          @foreach($hotels as $index => $hotel)
          <div class="hotel-card {{ $index == 0 ? 'selected' : '' }}" onclick="selectHotelTier(this, {{ (float)$hotel->upgrade_price }}, '{{ $hotel->name }}')">
            <div class="hotel-thumb">
              <img src="{{ asset('storage/' . $hotel->image) }}" alt="{{ $hotel->name }}">
            </div>
            <div>
              <div class="hotel-stars">
                @for($i=0; $i<$hotel->stars; $i++) <i class="fas fa-star"></i> @endfor
              </div>
              <div class="hotel-name">{{ $hotel->name }}</div>
              <div class="hotel-desc">{{ Str::limit($hotel->description, 60) }}</div>
              <a href="{{ route('ai.hotel.details', $hotel->id) }}" class="hotel-details-link" onclick="event.stopPropagation()">
                <i class="fas fa-info-circle"></i> View Details & Rooms
              </a>
            </div>
            <div class="hotel-price-tag">
              <span class="hotel-price-extra">{{ $hotel->upgrade_price > 0 ? '+$'.$hotel->upgrade_price : 'Included' }}</span>
              <span class="hotel-price-label">upgrade</span>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <div class="section-card" id="sec-room">
        <h3 class="section-title">
          <span class="num">4</span>
          <i class="fas fa-key"></i>
          Room Configuration
        </h3>
        <div class="room-grid">
          <div>
            <div style="font-size:0.78rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-bottom:14px;">Room Type</div>
            <div class="room-types">
              <div class="room-type-btn" onclick="selectRoomType(this, 0, 'Single Room')">
                <i class="fas fa-user"></i>
                <div class="room-type-title">Single</div>
                <div class="room-type-desc">1 Person · +$0</div>
              </div>
              <div class="room-type-btn selected" onclick="selectRoomType(this, 100, 'Double Room')">
                <i class="fas fa-user-friends"></i>
                <div class="room-type-title">Double / Twin</div>
                <div class="room-type-desc">2 People · +$100</div>
              </div>
              <div class="room-type-btn" onclick="selectRoomType(this, 250, 'Family Suite')">
                <i class="fas fa-users"></i>
                <div class="room-type-title">Family Suite</div>
                <div class="room-type-desc">Up to 4 · +$250</div>
              </div>
            </div>
          </div>
          <div class="room-counter-wrap">
            <span class="counter-label">No. of Rooms</span>
            <div class="counter-ctrl">
              <button type="button" class="btn-count" onclick="updateRoomCount(-1)">−</button>
              <span class="count-val" id="room-count-display">1</span>
              <button type="button" class="btn-count" onclick="updateRoomCount(1)">+</button>
            </div>
            <div style="font-size:0.72rem;color:var(--text-muted);margin-top:10px;text-align:center;">Max 10 rooms</div>
          </div>
        </div>
      </div>

    </div>

    <div class="summary-col">
      <div class="summary-card">
        <form action="{{ route('ai.checkout') }}" method="GET" id="checkoutForm">
          <div class="summary-header">
            <div class="summary-trip-name">{{ $tripName }} · {{ $days }} Days</div>
            <div class="summary-trip-dest"><i class="fas fa-map-marker-alt" style="margin-right:5px;font-size:0.7rem;"></i>{{ $mainDest }}</div>
            <div class="progress-orbs">
              <div class="orb done" id="orb-trans"></div>
              <div class="orb" id="orb-guide"></div>
              <div class="orb" id="orb-hotel"></div>
              <div class="orb" id="orb-room"></div>
            </div>
            <div class="progress-labels">
              <div class="progress-label done" id="lbl-trans">Transfer</div>
              <div class="progress-label" id="lbl-guide">Guide</div>
              <div class="progress-label" id="lbl-hotel">Hotel</div>
              <div class="progress-label" id="lbl-room">Room</div>
            </div>
          </div>

          <div class="summary-body">
            <div class="summary-row">
              <span class="summary-row-label">AI Base Plan <span>({{ $days }} Days)</span></span>
              <span class="summary-row-val base" id="sum-base">{{ format_price($basePrice) }}</span>
            </div>
            <div class="summary-row">
              <span class="summary-row-label">Transfer <span id="sum-trans-txt">(Standard)</span></span>
              <span class="summary-row-val" id="sum-trans-val">+$0.00</span>
            </div>
            <div class="summary-row">
              <span class="summary-row-label">Guide <span id="sum-guide-txt">(None)</span></span>
              <span class="summary-row-val" id="sum-guide-val">+$0.00</span>
            </div>
            <div class="summary-row">
              <span class="summary-row-label">Hotel <span id="sum-hotel-txt">(...)</span></span>
              <span class="summary-row-val" id="sum-hotel-val">+$0.00</span>
            </div>
            <div class="summary-row">
              <span class="summary-row-label">Room <span id="sum-room-txt">(Double ×1)</span></span>
              <span class="summary-row-val" id="sum-room-val">+$100.00</span>
            </div>
          </div>

          <div class="summary-total-row">
            <span class="total-label">Total Estimated</span>
            <span class="total-val"><span>{{ session('currency_symbol', '$') }}</span><span id="sum-total">0.00</span></span>
          </div>

          <input type="hidden" name="trip" value="{{ $tripName }}">
          <input type="hidden" name="dest" value="{{ $mainDest }}">
          <input type="hidden" name="days" value="{{ $days }}">
          <input type="hidden" name="base_price" value="{{ $basePrice }}">
          <input type="hidden" name="transfer_choice" id="form-transfer" value="Standard Van">
          <input type="hidden" name="guide_choice" id="form-guide" value="Independent Explorer">
          <input type="hidden" name="hotel_tier" id="form-hotel" value="{{ $hotels[0]->name ?? '' }}">
          <input type="hidden" name="room_type" id="form-room-type" value="Double Room">
          <input type="hidden" name="num_rooms" id="form-num-rooms" value="1">
          <input type="hidden" name="final_total" id="form-total" value="">

          <div class="summary-footer">
            <button type="submit" class="btn-checkout" id="btn-checkout">
              Review Remaining Steps
            </button>
            <div class="checkout-note"><i class="fas fa-lock"></i> Secure booking · No charge until confirmed</div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  // استخراج الرقم الصافي للحسابات
  const rawBase = "{{ $basePrice }}";
  const basePrice = parseFloat(rawBase.replace(/[^\d.]/g, '')) || 0;
  const tripDays = {{ $days }};

  let costTransfer = 0, costGuide = 0, costHotelTier = 0, costRoomType = 100, numRooms = 1;
  let progressState = { trans: true, guide: false, hotel: false, room: false };

  function fmt(n) { return n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }

  function updateProgress(sec) {
    progressState[sec] = true;
    const orbMap = { trans:'orb-trans', guide:'orb-guide', hotel:'orb-hotel', room:'orb-room' };
    const lblMap = { trans:'lbl-trans', guide:'lbl-guide', hotel:'lbl-hotel', room:'lbl-room' };
    const secMap = { trans:'sec-transfer', guide:'sec-guide', hotel:'sec-hotel', room:'sec-room' };
    
    Object.keys(progressState).forEach(k => {
      if (progressState[k]) {
        document.getElementById(orbMap[k]).className = 'orb done';
        document.getElementById(lblMap[k]).className = 'progress-label done';
      }
    });
    
    document.getElementById(secMap[sec]).classList.add('completed');
    
    const allDone = Object.values(progressState).every(Boolean);
    if (allDone) {
      const btn = document.getElementById('btn-checkout');
      btn.innerHTML = 'Confirm & Checkout <i class="fas fa-arrow-right" style="margin-left:8px;"></i>';
      btn.classList.add('ready');
    }
  }

  function selectTransfer(el, cost, name) {
    document.querySelectorAll('.transfer-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    costTransfer = cost;
    document.getElementById('sum-trans-txt').textContent = '(' + name.split(' ')[0] + ')';
    document.getElementById('form-transfer').value = name;
    updateProgress('trans'); calcTotal();
  }

  function selectGuide(el, rate, name) {
    document.querySelectorAll('.guide-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    costGuide = rate * tripDays;
    const lbl = name === 'Independent Explorer' ? 'None' : name.split(' ')[0];
    document.getElementById('sum-guide-txt').textContent = '(' + lbl + ')';
    document.getElementById('form-guide').value = name;
    updateProgress('guide'); calcTotal();
  }

  function selectHotelTier(el, cost, name) {
    document.querySelectorAll('.hotel-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    costHotelTier = cost;
    document.getElementById('sum-hotel-txt').textContent = '(' + name.substring(0,14) + (name.length > 14 ? '…' : '') + ')';
    document.getElementById('form-hotel').value = name;
    updateProgress('hotel'); calcTotal();
  }

  function selectRoomType(el, cost, name) {
    document.querySelectorAll('.room-type-btn').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    costRoomType = cost;
    document.getElementById('form-room-type').value = name;
    updateRoomDisplay(); updateProgress('room'); calcTotal();
  }

  function updateRoomCount(delta) {
    const n = numRooms + delta;
    if (n >= 1 && n <= 10) {
      numRooms = n;
      document.getElementById('room-count-display').textContent = numRooms;
      document.getElementById('form-num-rooms').value = numRooms;
      updateRoomDisplay(); updateProgress('room'); calcTotal();
    }
  }

  function updateRoomDisplay() {
    const typeEl = document.querySelector('.room-type-btn.selected .room-type-title');
    const typeName = typeEl ? typeEl.textContent : 'Double';
    document.getElementById('sum-room-txt').textContent = '(' + typeName + ' ×' + numRooms + ')';
  }

  function calcTotal() {
    const t = basePrice + costTransfer + costGuide + (costHotelTier * numRooms) + (costRoomType * numRooms);
    document.getElementById('sum-trans-val').textContent  = '+$' + fmt(costTransfer);
    document.getElementById('sum-guide-val').textContent  = '+$' + fmt(costGuide);
    document.getElementById('sum-hotel-val').textContent  = '+$' + fmt(costHotelTier * numRooms);
    document.getElementById('sum-room-val').textContent   = '+$' + fmt(costRoomType * numRooms);
    document.getElementById('sum-total').textContent = fmt(t);
    document.getElementById('form-total').value = t.toFixed(2);
  }

  // تشغيل الحساب لأول مرة عند التحميل
  window.onload = calcTotal;
</script>
@endsection