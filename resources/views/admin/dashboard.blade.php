@extends('layouts.admin')
@section('title', 'Ziyara Dashboard')

@section('content')
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
    
    <div style="background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #4fd1c5;">
        <p style="color: #718096; font-size: 14px; margin-bottom: 5px;">Total Destinations</p>
        <h3 style="font-size: 28px; font-weight: 800; color: #2d3748;">{{ $stats['destinations_count'] }}</h3>
    </div>

    <div style="background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #4299e1;">
        <p style="color: #718096; font-size: 14px; margin-bottom: 5px;">Active Travelers</p>
        <h3 style="font-size: 28px; font-weight: 800; color: #2d3748;">{{ $stats['travelers_count'] }}</h3>
    </div>

    <div style="background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #ed64a6;">
        <p style="color: #718096; font-size: 14px; margin-bottom: 5px;">Total Bookings</p>
        <h3 style="font-size: 28px; font-weight: 800; color: #2d3748;">{{ $stats['bookings_count'] }}</h3>
    </div>

    <div style="background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #f6ad55;">
        <p style="color: #718096; font-size: 14px; margin-bottom: 5px;">Pending Requests</p>
        <h3 style="font-size: 28px; font-weight: 800; color: #2d3748;">{{ $stats['pending_bookings'] }}</h3>
    </div>
</div>

<div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <h3 style="margin-bottom: 20px; font-weight: 700;">🕒 Recent Bookings</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #a0aec0; font-size: 13px; border-bottom: 1px solid #edf2f7;">
                <th style="padding-bottom: 15px;">Traveler</th>
                <th style="padding-bottom: 15px;">Destination</th>
                <th style="padding-bottom: 15px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($latest_bookings as $b)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px 0; font-weight: 600;">{{ $b->user->name }}</td>
                <td style="padding: 15px 0;">{{ $b->destination->name }}</td>
                <td style="padding: 15px 0;">
                    <span style="background: #FEF3C7; color: #92400E; padding: 3px 10px; border-radius: 12px; font-size: 11px;">{{ $b->status }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection