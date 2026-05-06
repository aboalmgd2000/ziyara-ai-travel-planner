@extends('layouts.frontend')

@section('title', $hotel->name . ' | Ziyara Royal Hotels')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --royal-navy: #0A1628;
        --deep-gold: #C9A963;
        --bright-gold: #F1A501;
        --soft-cream: #FAF8F3;
        --warm-sand: #F5EFE6;
        --text-primary: #1A1A1A;
        --text-secondary: #666666;
        --shadow-luxury: 0 20px 60px rgba(10, 22, 40, 0.15);
        --gradient-gold: linear-gradient(135deg, #C9A963 0%, #F1A501 100%);
        --gradient-royal: linear-gradient(135deg, #0A1628 0%, #1e3a5f 100%);
    }

    /* تحسين زرار الويش ليست */
    .wishlist-btn {
        position: absolute;
        top: 25px;
        right: 25px;
        z-index: 100;
        background: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .wishlist-btn:hover { transform: scale(1.15); }
    .wishlist-btn i { font-size: 1.4rem; color: #ccc; transition: 0.3s; }
    .wishlist-btn.active i { color: #e74c3c; }

    /* تأمين مكان الصورة عشان القلب ميهربش */
    .hotel-image-wrapper {
        position: relative !important; /* دي اللي بتحبس القلب */
        border-radius: 30px;
        overflow: hidden;
        box-shadow: var(--shadow-luxury);
    }

    /* باقي الاستايلات الأصلية الخاصة بك */
    .hotel-main-image { width: 100%; height: 600px; object-fit: cover; transition: transform 0.8s; }
    .details-grid { display: grid; grid-template-columns: 1.6fr 1fr; gap: 60px; padding-top: 40px; }
    .price-value { font-size: 3rem; font-weight: 800; color: var(--royal-navy); }
    /* ... (أضف هنا أي استايلات مفقودة من ملفك الأصلي لضمان ثبات الشكل) ... */
</style>
@endsection

@section('content')
<div class="hotel-details-wrapper">
    <div class="container">
        
        <a href="{{ url()->previous() }}" class="back-link fade-in-up">
            <i class="fas fa-arrow-left"></i> Back to Selection
        </a>

        <div class="details-grid">
            
            <div>
                <div class="hotel-image-wrapper fade-in-up">
                    <img src="{{ asset('storage/' . $hotel->image) }}" alt="{{ $hotel->name }}" class="hotel-main-image">
                    
                    <button class="wishlist-btn {{ Auth::check() && Auth::user()->wishlists && Auth::user()->wishlists->where('wishlistable_id', $hotel->id)->where('wishlistable_type', 'App\Models\Hotel')->count() > 0 ? 'active' : '' }}" 
                            onclick="toggleWishlist({{ $hotel->id }}, 'App\\Models\\Hotel', this)">
                        <i class="fa-heart {{ Auth::check() && Auth::user()->wishlists && Auth::user()->wishlists->where('wishlistable_id', $hotel->id)->where('wishlistable_type', 'App\Models\Hotel')->count() > 0 ? 'fas' : 'far' }}"></i>
                    </button>

                    <div class="tier-badge">
                        <i class="fas fa-medal"></i> {{ $hotel->tier_name }}
                    </div>
                </div>

                <div class="hotel-info-section fade-in-up">
                    <div class="hotel-header">
                        <h1 class="hotel-name">{{ $hotel->name }}</h1>
                        <div class="hotel-stars">
                            @for($i = 0; $i < $hotel->stars; $i++)
                                <i class="fas fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <p class="hotel-location">
                        <i class="fas fa-map-marker-alt"></i> {{ $hotel->destination->name ?? 'Egypt' }}
                    </p>
                    
                    <hr class="section-divider">
                    
                    <h3 class="section-title">Experience the Comfort</h3>
                    <div class="hotel-description">{{ $hotel->description }}</div>

                    <div class="amenities-section">
                        <h4 class="section-title">Hotel Amenities</h4>
                        <div class="amenities-grid">
                            @foreach($hotel->features as $feature)
                                <div class="amenity-item">
                                    <i class="fas fa-check-circle"></i> {{ trim($feature) }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="booking-card-sticky">
                <div class="booking-card fade-in-up">
                    <div class="price-section">
                        <span class="price-label">Price per Night</span>
                        <div class="price-display">
                            <span class="price-value">{{ format_price($hotel->price) }}</span>
                            <span class="price-period">/night</span>
                        </div>
                    </div>

                    @if($hotel->upgrade_price > 0)
                    <div class="upgrade-notice">
                        <p><i class="fas fa-arrow-up"></i> Upgrade to Premium for only {{ format_price($hotel->upgrade_price) }}</p>
                    </div>
                    @endif

                    <div class="price-breakdown">
                        <div class="price-row">
                            <span>Base Rate</span>
                            <span>{{ format_price($hotel->price) }}</span>
                        </div>
                        <div class="price-row-total">
                            <span>Total</span>
                            <span>{{ format_price($hotel->price) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('trip.customize', ['hotel_id' => $hotel->id]) }}" class="btn-confirm">Confirm & Add to Trip</a>
                    
                    <div class="security-badge"><i class="fas fa-shield-alt"></i> Secure booking with Ziyara Guarantee</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleWishlist(id, type, btn) {
    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id: id, type: type })
    })
    .then(res => {
        if(res.status === 401) { alert('Please login first to save items!'); return; }
        return res.json();
    })
    .then(data => {
        const icon = btn.querySelector('i');
        if(data.status === 'added') {
            btn.classList.add('active');
            icon.classList.replace('far', 'fas');
        } else {
            btn.classList.remove('active');
            icon.classList.replace('fas', 'far');
        }
    })
    .catch(err => console.error(err));
}
</script>
@endsection