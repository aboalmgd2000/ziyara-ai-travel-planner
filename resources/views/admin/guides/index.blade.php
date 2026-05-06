@extends('layouts.admin')
@section('title', 'Manage Tour Guides')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-size: 24px; font-weight: 800; color: #2d3748; margin: 0;">Tour Guides (Partners)</h2>
        <p style="color: #718096; font-size: 14px; margin-top: 5px;">Manage all tour guides, their pricing, and ratings.</p>
    </div>
    <a href="{{ route('admin.guides.create') }}" style="background: #4fd1c5; color: #fff; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px rgba(79, 209, 197, 0.3); transition: 0.3s;">
        + Add New Guide
    </a>
</div>

@if(session('success'))
<div style="background: #C6F6D5; color: #22543D; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600;">
    {{ session('success') }}
</div>
@endif

<div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #a0aec0; font-size: 13px; border-bottom: 1px solid #edf2f7;">
                <th style="padding-bottom: 15px; width: 60px;">Profile</th>
                <th style="padding-bottom: 15px;">Guide Info</th>
                <th style="padding-bottom: 15px;">Destination</th>
                <th style="padding-bottom: 15px;">Price/Day</th>
                <th style="padding-bottom: 15px;">Rating</th>
                <th style="padding-bottom: 15px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guides as $guide)
            <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 15px 0;">
                    <img src="{{ $guide->avatar ? asset('storage/' . $guide->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($guide->name).'&background=2d3748&color=fff' }}" 
                         alt="{{ $guide->name }}" 
                         style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #edf2f7;">
                </td>
                <td style="padding: 15px 0;">
                    <strong style="color: #2d3748; display: block; font-size: 15px;">{{ $guide->name }}</strong>
                    <span style="color: #718096; font-size: 12px;">{{ $guide->title }}</span>
                </td>
                <td style="padding: 15px 0; color: #4a5568; font-weight: 500;">
                    {{ $guide->destination->name ?? 'All Egypt' }}
                </td>
                <td style="padding: 15px 0;">
                    <span style="font-weight: 700; color: #2d3748;">${{ number_format($guide->daily_price, 2) }}</span>
                </td>
                <td style="padding: 15px 0;">
                    <span style="background: #FEF3C7; color: #D97706; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700;">
                        ★ {{ $guide->rating }}
                    </span>
                </td>
                <td style="padding: 15px 0; text-align: right;">
                    <a href="{{ route('admin.guides.edit', $guide->id) }}" style="background: #EBF4FF; color: #3182ce; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; margin-right: 5px;">
                        Edit
                    </a>
                    
                    <form action="{{ route('admin.guides.destroy', $guide->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this guide?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #FED7D7; color: #E53E3E; border: none; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 30px 0; text-align: center; color: #a0aec0;">
                    No guides found. Click "Add New Guide" to create one.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="margin-top: 20px;">
        {{ $guides->links() }}
    </div>
</div>
@endsection