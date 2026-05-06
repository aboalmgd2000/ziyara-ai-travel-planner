@extends('layouts.admin')
@section('title', 'Manage Bookings')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="font-weight: 700; margin: 0;">📅 All Bookings</h2>
        <span style="color: #718096; font-size: 0.9rem;">Total: {{ $bookings->count() }} bookings</span>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #718096; border-bottom: 1px solid #EDF2F7;">
                <th style="padding: 15px;">Traveler</th>
                <th style="padding: 15px;">Destination</th>
                <th style="padding: 15px;">Date</th>
                <th style="padding: 15px;">Guests</th>
                <th style="padding: 15px;">Status</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $book)
            <tr style="border-bottom: 1px solid #F7FAFC; transition: background 0.2s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px; font-weight: 600; color: #2d3748;">
                    {{ $book->user ? $book->user->name : 'Guest' }}
                </td>
                <td style="padding: 15px; color: #4a5568;">
                    <i class="fas fa-map-marker-alt" style="color: #F1A501; margin-right: 5px;"></i>
                    {{ $book->destination ? $book->destination->name : 'N/A' }}
                </td>
                <td style="padding: 15px; color: #4a5568;">{{ $book->booking_date }}</td>
                <td style="padding: 15px; color: #4a5568;">{{ $book->guests_count }} People</td>
                <td style="padding: 15px;">
                    <span style="padding:6px 14px; border-radius:20px; font-size:11px; font-weight: 700; text-transform: uppercase;
                        background: {{ $book->status == 'confirmed' ? '#E1F5EE' : ($book->status == 'cancelled' ? '#FEE2E2' : '#FEF3C7') }};
                        color: {{ $book->status == 'confirmed' ? '#085041' : ($book->status == 'cancelled' ? '#EF4444' : '#92400E') }};">
                        {{ $book->status }}
                    </span>
                </td>
                <td style="padding: 15px;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <a href="{{ route('admin.bookings.show', $book->id) }}" 
                           style="background: #edf2f7; color: #2d3748; padding: 8px 12px; border-radius: 8px; text-decoration: none; border: 1px solid #e2e8f0; transition: all 0.3s;"
                           title="View Full Itinerary">
                           <i class="fas fa-eye"></i>
                        </a>

                        <form action="{{ route('admin.bookings.updateStatus', $book->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <select name="status" onchange="this.form.submit()" 
                                style="padding:7px; border-radius:8px; border: 1px solid #e2e8f0; background: white; font-size: 0.85rem; cursor: pointer; outline: none;">
                                <option value="pending" {{ $book->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $book->status == 'confirmed' ? 'selected' : '' }}>Confirm</option>
                                <option value="cancelled" {{ $book->status == 'cancelled' ? 'selected' : '' }}>Cancel</option>
                            </select>
                        </form>

                        <form action="{{ route('admin.bookings.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.3s;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($bookings->isEmpty())
        <div style="text-align: center; padding: 50px; color: #a0aec0;">
            <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
            <p>No bookings found yet.</p>
        </div>
    @endif
</div>
@endsection