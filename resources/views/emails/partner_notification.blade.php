<h3>New Booking Received!</h3>
<p>Hello Partner,</p>
<p>A new booking has been made on <strong>Ziyara Platform</strong>.</p>

<ul>
    <li><strong>Booking ID:</strong> #{{ $booking->id }}</li>
    <li><strong>Booking Date:</strong> {{ $booking->booking_date }}</li>
    <li><strong>Guests:</strong> {{ $booking->guests_count }}</li>
    <li><strong>Notes:</strong> {{ $booking->notes ?? 'No notes provided' }}</li>
</ul>

<p>Please check your dashboard for full details.</p>