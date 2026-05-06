@extends('layouts.admin')

@section('content')
<div style="padding: 30px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-weight: 700; color: #1a202c; margin: 0;">Booking Details</h2>
        <a href="{{ route('admin.bookings.index') }}" style="text-decoration: none; color: #4a5568; font-size: 0.9rem; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div style="display: flex; gap: 25px; flex-wrap: wrap;">
        
        <div style="flex: 2; min-width: 400px;">
            <div style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="background: #085041; padding: 15px 25px; color: white;">
                    <h5 style="margin: 0; font-size: 1.1rem;"><i class="fas fa-robot"></i> AI Trip Itinerary</h5>
                </div>
                <div style="padding: 30px; line-height: 1.8; color: #2d3748; background: #fdfdfd;">
                    <div style="background: white; padding: 25px; border-radius: 15px; border: 1px solid #edf2f7; white-space: pre-line;">
                        {!! nl2br(e($booking->notes)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <div style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 25px;">
                <h5 style="color: #085041; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px;">
                    <i class="fas fa-user-circle"></i> Information
                </h5>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #a0aec0; font-size: 0.75rem; text-transform: uppercase; font-weight: 700;">Traveler Name</label>
                    <span style="font-weight: 700; color: #2d3748; font-size: 1.1rem;">{{ $booking->user->name }}</span>
                </div>

                <div style="display: grid; gap: 15px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f7fafc;">
                        <span style="color: #718096;"><i class="fas fa-envelope"></i> Email</span>
                        <span style="font-weight: 600; font-size: 0.85rem;">{{ $booking->user->email }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f7fafc;">
                        <span style="color: #718096;"><i class="fas fa-map-marker-alt"></i> Destination</span>
                        <span style="font-weight: 600; color: #F1A501;">{{ $booking->destination->name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f7fafc;">
                        <span style="color: #718096;"><i class="fas fa-calendar-day"></i> Date</span>
                        <span style="font-weight: 600;">{{ $booking->booking_date }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                        <span style="color: #718096;"><i class="fas fa-users"></i> Guests</span>
                        <span style="background: #085041; color: white; padding: 2px 10px; border-radius: 10px; font-size: 0.8rem;">{{ $booking->guests_count }} Persons</span>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <button onclick="window.print()" style="width: 100%; padding: 12px; background: #edf2f7; border: none; border-radius: 12px; color: #4a5568; font-weight: 600; cursor: pointer; margin-bottom: 10px;">
                        <i class="fas fa-print"></i> Print PDF
                    </button>
                    
                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" style="width: 100%; padding: 12px; background: #085041; border: none; border-radius: 12px; color: white; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(8,80,65,0.2);">
                            <i class="fas fa-check-circle"></i> Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection