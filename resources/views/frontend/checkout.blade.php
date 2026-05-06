@extends('layouts.frontend')

@section('title', 'Ziyara | Secure Checkout')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Volkhov:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-navy: #181E4B; --gold-main: #F1A501; --accent-orange: #DF6951;
        --text-muted: #5E6282; --bg-warm: #FFF9F1; --white: #ffffff;
    }
    main { padding-top: 100px; background: #FAFAFB; min-height: 100vh; font-family: 'Poppins', sans-serif; padding-bottom: 60px; }
    
    .checkout-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1.5fr 1fr; gap: 40px; align-items: start; }
    
    /* --- Form Styles --- */
    .checkout-card { background: var(--white); border-radius: 25px; padding: 35px; box-shadow: 0 10px 30px rgba(24, 30, 75, 0.04); border: 1px solid rgba(0,0,0,0.02); margin-bottom: 30px; }
    .section-title { font-family: 'Volkhov', serif; color: var(--primary-navy); font-size: 1.4rem; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #F0F0F0; padding-bottom: 15px; }
    
    .input-group { margin-bottom: 20px; }
    .input-group label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--primary-navy); margin-bottom: 8px; }
    .input-group input { width: 100%; padding: 15px; border: 1px solid #E2E8F0; border-radius: 12px; outline: none; font-family: inherit; transition: 0.3s; background: #F8F9FA; }
    .input-group input:focus { border-color: var(--gold-main); background: #fff; box-shadow: 0 0 0 3px rgba(241, 165, 1, 0.1); }
    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    /* --- Payment Methods --- */
    .payment-methods { display: flex; justify-content: center; gap: 25px; margin-bottom: 20px; background: #f8f9fa; padding: 20px; border-radius: 15px; border: 1px dashed #ced4da; }
    .payment-methods i { font-size: 35px; color: var(--primary-navy); opacity: 0.8; transition: 0.3s; }
    .payment-methods i:hover { opacity: 1; transform: scale(1.1); }

    /* --- Summary Card --- */
    .summary-card { background: var(--primary-navy); border-radius: 25px; padding: 35px; color: var(--white); position: sticky; top: 120px; box-shadow: 0 20px 40px rgba(24, 30, 75, 0.2); }
    .summary-item { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.9rem; color: #E2E8F0; border-bottom: 1px dashed rgba(255,255,255,0.15); padding-bottom: 10px; }
    .summary-item:last-child { border-bottom: none; }
    .summary-item span:first-child { color: #9CA3AF; }
    .total-row { display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 15px; margin-top: 20px; }
    
    .btn-royal { display: block; width: 100%; text-align: center; padding: 18px; background: var(--gold-main); color: var(--primary-navy) !important; border-radius: 50px; font-weight: 800; font-size: 1.1rem; border: none; cursor: pointer; transition: 0.3s; margin-top: 25px; }
    .btn-royal:hover { background: var(--white); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(241, 165, 1, 0.2); }

    .trust-badges { display: flex; justify-content: center; gap: 15px; margin-top: 20px; color: #9CA3AF; font-size: 0.8rem; }
</style>
@endsection

@section('content')
<main>
    <div class="checkout-container">
        
        <div class="form-col">
            <form action="{{ route('ai.checkout.store') }}" method="POST" id="checkout-form">
                @csrf
                <input type="hidden" name="trip_name" value="{{ $bookingData['trip'] }}">
                <input type="hidden" name="destination" value="{{ $bookingData['dest'] }}">
                <input type="hidden" name="final_total" value="{{ $bookingData['final_total'] }}">
                <input type="hidden" name="details" value="{{ json_encode($bookingData) }}">

                <div class="checkout-card">
                    <h3 class="section-title"><i class="fas fa-user-circle" style="color: var(--gold-main);"></i> 1. Traveler Details</h3>
                    <div class="row-2">
                        <div class="input-group">
                            <label>First Name</label>
                            <input type="text" name="first_name" required placeholder="John" value="{{ auth()->check() ? explode(' ', auth()->user()->name)[0] : '' }}">
                        </div>
                        <div class="input-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" required placeholder="Doe" value="{{ auth()->check() ? explode(' ', auth()->user()->name)[1] ?? '' : '' }}">
                        </div>
                    </div>
                    <div class="row-2">
                        <div class="input-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required placeholder="john@example.com" value="{{ auth()->check() ? auth()->user()->email : '' }}">
                        </div>
                        <div class="input-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+1 234 567 8900">
                        </div>
                    </div>
                </div>

                <div class="checkout-card">
                    <h3 class="section-title"><i class="fas fa-lock" style="color: var(--gold-main);"></i> 2. Secure Payment</h3>
                    
                    <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6; text-align: center; margin-bottom: 20px;">
                        To guarantee your security, we process all payments through our encrypted gateway. You will be redirected to complete your purchase safely.
                    </p>

                    <div class="payment-methods">
                        <i class="fab fa-stripe" style="color: #635bff;" title="Stripe"></i>
                        <i class="fab fa-cc-visa" style="color: #1a1f71;" title="Visa"></i>
                        <i class="fab fa-cc-mastercard" style="color: #eb001b;" title="Mastercard"></i>
                        <i class="fab fa-apple-pay" style="color: #000;" title="Apple Pay"></i>
                    </div>
                </div>

                <button type="submit" class="btn-royal" id="pay-btn">
                    Proceed to Secure Payment <i class="fas fa-arrow-right ms-2"></i>
                </button>
                
                <div class="trust-badges">
                    <span><i class="fas fa-shield-alt"></i> 256-bit Encrypted</span>
                    <span><i class="fas fa-check-circle"></i> Safe Checkout</span>
                </div>
            </form>
        </div>
        @if(session('error'))
    <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: bold;">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="summary-col">
            <div class="summary-card">
                <h3 style="font-family: 'Volkhov', serif; margin-bottom: 25px; font-size: 1.4rem;">Order Summary</h3>
                
                <div class="summary-item" style="border-bottom: 1px solid rgba(255,255,255,0.2);">
                    <span style="color: #fff; font-weight: 600;">{{ $bookingData['trip'] }}</span>
                </div>
                
                <div class="summary-item">
                    <span>Destination</span>
                    <span style="font-weight: 600; color: #fff;">{{ $bookingData['dest'] }}</span>
                </div>

                <div class="summary-item">
                    <span>Transfer</span>
                    <span style="color: var(--gold-main);">{{ explode(' ', $bookingData['transfer_choice'])[0] }}</span>
                </div>

                <div class="summary-item">
                    <span>Expert Guide</span>
                    <span style="color: var(--gold-main);">{{ explode('(', $bookingData['guide_choice'])[0] }}</span>
                </div>

                <div class="summary-item">
                    <span>Accommodation</span>
                    <span style="color: var(--gold-main); text-align: right; max-width: 150px;">{{ explode('(', $bookingData['hotel_tier'])[0] }}</span>
                </div>

                <div class="summary-item">
                    <span>Room(s)</span>
                    <span style="color: var(--gold-main);">{{ explode(' ', $bookingData['room_type'])[0] }} x{{ $bookingData['num_rooms'] }}</span>
                </div>

                <div class="total-row">
                    <span style="font-size: 1.1rem; color: #fff;">Total (USD)</span>
                    <span style="font-size: 1.8rem; font-weight: 800; color: var(--gold-main);">${{ number_format($bookingData['final_total'], 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection