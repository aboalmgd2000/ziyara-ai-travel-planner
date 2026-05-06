@extends('layouts.frontend')

@section('content')
<style>
    /* Hero Section */
    .hero-pkg { position: relative; height: 500px; border-radius: 0 0 50px 50px; overflow: hidden; }
    .hero-pkg img { width: 100%; height: 100%; object-fit: cover; }
    .hero-overlay { position: absolute; bottom: 0; left: 0; width: 100%; padding: 100px 50px 50px; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); color: #fff; }
    
    /* Timeline Design */
    .timeline { position: relative; padding: 20px 0; }
    .timeline::before { content: ''; position: absolute; left: 31px; top: 0; bottom: 0; width: 2px; background: #e2e8f0; }
    
    .timeline-item { position: relative; margin-bottom: 50px; padding-left: 80px; }
    .day-badge { position: absolute; left: 0; width: 64px; height: 64px; background: #085041; color: #fff; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 800; border: 5px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); z-index: 1; }
    .day-badge span { font-size: 10px; text-transform: uppercase; opacity: 0.8; }
    
    .day-card { background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #f1f5f9; }
    .day-card:hover { transform: translateX(10px); border-color: #1D9E75; }
    
    .dest-preview { width: 180px; height: 120px; border-radius: 16px; object-fit: cover; transition: 0.3s; border: 2px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .dest-preview:hover { transform: scale(1.05); filter: brightness(0.9); }
    
    .sticky-card { top: 100px; }
</style>

<div class="hero-pkg">
    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->title }}">
    <div class="hero-overlay">
        <div class="container">
            <span class="badge bg-success mb-3 px-3 py-2 rounded-pill shadow-sm">{{ $package->duration }} Days Trip</span>
            <h1 class="display-4 fw-bold shadow-text">{{ $package->title }}</h1>
            <div class="d-flex gap-4 mt-3">
                <span><i class="fas fa-map-marker-alt me-2 text-warning"></i> {{ $package->main_destination }}</span>
                <span><i class="fas fa-plane-arrival me-2 text-warning"></i> Starts: {{ $package->start_location }}</span>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-5" style="color: var(--primary);">Journey Itinerary</h3>
            <div class="timeline">
                @foreach($itinerary as $day)
                    @php 
                        // جلب بيانات الوجهة بناءً على الـ ID المخزن في مصفوفة البرنامج
                        $destInfo = $destinationImages->where('id', $day['destination_id'] ?? null)->first();
                    @endphp
                    
                <div class="timeline-item">
                    <div class="day-badge shadow">
                        <span>Day</span>
                        {{ $loop->iteration }}
                    </div>
                    <div class="day-card d-flex gap-4 align-items-center">
                        <div class="flex-grow-1">
                            @if($destInfo)
                                <h4 class="fw-bold mb-2">
                                    <a href="{{ route('destinations.show', $destInfo->id) }}" class="text-decoration-none text-dark hover-success">
                                        {{ $destInfo->name }} <i class="fas fa-external-link-alt ms-2" style="font-size: 14px; color: #1D9E75;"></i>
                                    </a>
                                </h4>
                            @else
                                <h4 class="fw-bold text-muted mb-2">جهة غير محددة</h4>
                            @endif
                            
                            <p class="text-muted mb-0" style="line-height: 1.6;">{{ $day['activities'] ?? 'الأنشطة سيتم تحديدها قريباً.' }}</p>
                        </div>

                        @if($destInfo)
                            <a href="{{ route('destinations.show', $destInfo->id) }}">
                                <img src="{{ asset('storage/' . $destInfo->image) }}" class="dest-preview" alt="{{ $destInfo->name }}">
                            </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top sticky-card">
                <h4 class="fw-bold mb-4" style="color: var(--primary);">Book This Trip</h4>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Price per person:</span>
                    <h3 class="fw-bold text-success mb-0">${{ number_format($package->price) }}</h3>
                </div>
                <hr class="my-4">
                <ul class="list-unstyled mb-4">
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> Private Tour Guide</li>
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> Luxury Accommodation</li>
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-success me-3"></i> VIP Transportation</li>
                </ul>
                <button class="btn btn-success w-100 py-3 fw-bold rounded-3 shadow-sm border-0">
                    Reserve Your Spot Now
                </button>
            </div>
        </div>
    </div>
</div>
@endsection