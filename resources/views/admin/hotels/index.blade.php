@extends('layouts.admin')
@section('title', 'Manage Hotels')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-size: 24px; font-weight: 800; color: #2d3748; margin: 0;">Hotels & Resorts</h2>
        <p style="color: #718096; font-size: 14px; margin-top: 5px;">Manage accommodations and room tiers.</p>
    </div>
    <a href="{{ route('admin.hotels.create') }}" style="background: #4299e1; color: #fff; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px rgba(66, 153, 225, 0.3);">
        + Add New Hotel
    </a>
</div>

<div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #a0aec0; font-size: 13px; border-bottom: 1px solid #edf2f7;">
                <th style="padding-bottom: 15px; width: 100px;">Photo</th>
                <th style="padding-bottom: 15px;">Hotel Details</th>
                <th style="padding-bottom: 15px;">Destination</th>
                <th style="padding-bottom: 15px;">Upgrade Price</th>
                <th style="padding-bottom: 15px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hotels as $hotel)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px 0;">
                    <img src="{{ $hotel->image ? asset('storage/' . $hotel->image) : 'https://via.placeholder.com/80x60' }}" 
                         style="width: 80px; height: 60px; border-radius: 10px; object-fit: cover;">
                </td>
                <td style="padding: 15px 0;">
                    <div style="color: #ecc94b; font-size: 12px; margin-bottom: 4px;">
                        @for($i=1; $i<=$hotel->stars; $i++) ★ @endfor
                    </div>
                    <strong style="color: #2d3748; font-size: 15px; display: block;">{{ $hotel->name }}</strong>
                    <span style="color: #718096; font-size: 12px;">{{ $hotel->tier_name }}</span>
                </td>
                <td style="padding: 15px 0; font-weight: 500;">{{ $hotel->destination->name }}</td>
                <td style="padding: 15px 0; font-weight: 700; color: #2d3748;">+${{ number_format($hotel->upgrade_price, 2) }}</td>
                <td style="padding: 15px 0; text-align: right;">
                    <a href="{{ route('admin.hotels.edit', $hotel->id) }}" style="background: #EBF4FF; color: #3182ce; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">Edit</a>
                    <form action="{{ route('admin.hotels.destroy', $hotel->id) }}" method="POST" style="display: inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" style="background: #FED7D7; color: #E53E3E; border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection