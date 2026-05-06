@extends('layouts.frontend')
@section('title', 'My Wishlist — Ziyara')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  body { background: #FBF6EE; font-family: 'Outfit', sans-serif; }
  .wl-header { padding: 120px 20px 50px; text-align: center; }
  .wl-eyebrow { color: #B5852A; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; font-size: 0.85rem; margin-bottom: 10px; }
  .wl-title { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #1A2744; margin: 0; }
  .wl-title em { font-style: italic; color: #0A6E5A; }
  
  .wl-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto 100px; padding: 0 20px; }
  .wl-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04); position: relative; transition: transform 0.3s; }
  .wl-card:hover { transform: translateY(-5px); }
  
  .wl-img-wrap { position: relative; height: 220px; }
  .wl-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
  .wl-type-badge { position: absolute; top: 15px; left: 15px; background: rgba(26, 39, 68, 0.85); color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; backdrop-filter: blur(5px); }
  
  /* زرار الحذف من المفضلة */
  .wl-remove { position: absolute; top: 15px; right: 15px; background: #fff; border: none; width: 35px; height: 35px; border-radius: 50%; color: #e74c3c; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; transition: 0.2s; }
  .wl-remove:hover { background: #fee2e2; transform: scale(1.1); }

  .wl-body { padding: 25px; }
  .wl-name { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; color: #1A2744; margin: 0 0 10px; }
  .wl-loc { color: #64748b; font-size: 0.9rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
  
  .wl-btn { display: block; width: 100%; text-align: center; padding: 12px; background: #F3EBD9; color: #1A2744; font-weight: 600; text-decoration: none; border-radius: 12px; transition: 0.3s; }
  .wl-btn:hover { background: #0A6E5A; color: #fff; }

  .empty-state { text-align: center; padding: 80px 20px; grid-column: 1 / -1; }
  .empty-icon { font-size: 4rem; color: #D4C5B0; margin-bottom: 20px; }
  .empty-text { font-size: 1.2rem; color: #64748b; margin-bottom: 30px; }
  .empty-btn { background: #1A2744; color: #fff; padding: 14px 32px; border-radius: 30px; text-decoration: none; font-weight: 500; }
</style>

<div class="wl-header">
  <div class="wl-eyebrow">Your Collection</div>
  <h1 class="wl-title">My <em>Dream</em> Board</h1>
</div>

<div class="wl-grid" id="wishlist-grid">
  @forelse($wishlists as $item)
      @php
          // 1. جلب العنصر من الداتابيز
          $model = $item->wishlistable;
      @endphp

      {{-- 2. السطر السحري: لو العنصر اتمسح من الداتابيز، تجاهله --}}
      @if(!$model)
          @continue
      @endif

      @php
          // 3. تحديد نوع العنصر وبناء اللينك الخاص به
          $isDestination = $item->wishlistable_type === 'App\Models\Destination';
          $link = $isDestination ? route('destinations.show', $model->id) : route('trip.customize', ['trip' => $model->title, 'dest' => $model->main_destination]);
      @endphp
      
      <div class="wl-card" id="wishlist-item-{{ $item->id }}">
        <div class="wl-img-wrap">
          <img src="{{ asset('storage/' . $model->image) }}" alt="{{ $model->name ?? $model->title }}">
          <div class="wl-type-badge">
             <i class="fas {{ $isDestination ? 'fa-map-marker-alt' : 'fa-box-open' }}"></i> 
             {{ $isDestination ? 'Destination' : 'Package' }}
          </div>
          <button class="wl-remove" onclick="removeFromWishlist({{ $item->id }}, {{ $model->id }}, '{{ addslashes($item->wishlistable_type) }}')">
            <i class="fas fa-trash-alt"></i>
          </button>
        </div>
        <div class="wl-body">
          <h3 class="wl-name">{{ $model->name ?? $model->title }}</h3>
          <div class="wl-loc">
             <i class="fas fa-compass" style="color: #B5852A;"></i> 
             {{ $isDestination ? $model->location : ($model->duration . ' Days Trip') }}
          </div>
          <a href="{{ $link }}" class="wl-btn">View Details</a>
        </div>
      </div>

  @empty
      <div class="empty-state">
        <div class="empty-icon"><i class="far fa-heart"></i></div>
        <h3 style="font-family:'Cormorant Garamond';font-size:2rem;color:#1A2744;">Your wishlist is empty</h3>
        <p class="empty-text">Save your favorite destinations and packages to plan your perfect trip.</p>
        <a href="{{ route('destinations.index') }}" class="empty-btn">Explore Egypt</a>
      </div>
  @endforelse
</div>

<script>
// دالة مسح العنصر من المفضلة باستخدام الـ AJAX
function removeFromWishlist(wishlistId, modelId, modelType) {
    if(!confirm('Are you sure you want to remove this from your wishlist?')) return;

    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ id: modelId, type: modelType })
    })
    .then(res => res.json())
    .then(data => {
        if(data && data.status === 'removed') {
            // نخفي الكارت بحركة حلوة بعدين نمسحه
            const card = document.getElementById('wishlist-item-' + wishlistId);
            card.style.transform = 'scale(0.9)';
            card.style.opacity = '0';
            setTimeout(() => {
                card.remove();
                // لو مسحنا كل حاجة، نظهر الـ Empty State
                if(document.querySelectorAll('.wl-card').length === 0) {
                    location.reload();
                }
            }, 300);
        }
    })
    .catch(err => alert('Error removing item.'));
}
</script>
@endsection