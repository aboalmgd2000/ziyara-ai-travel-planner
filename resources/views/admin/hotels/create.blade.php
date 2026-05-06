@extends('layouts.admin')
@section('title', 'Add New Hotel')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 800; color: #2d3748; margin: 0;">Add New Accommodation</h2>
        <p style="color: #718096; font-size: 14px; margin-top: 5px;">Register a new hotel and link it to a manager account.</p>
    </div>
    <a href="{{ route('admin.hotels.index') }}" style="background: #e2e8f0; color: #4a5568; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600;">
        &larr; Back to Hotels
    </a>
</div>

@if ($errors->any())
    <div style="background: #FED7D7; color: #C53030; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- بوكس ربط حساب المدير (User Account) --}}
    <div style="background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 30px; border: 2px solid #4299e1;">
        <label style="display: block; font-size: 15px; font-weight: 700; color: #2d3748; margin-bottom: 10px;">
            <i class="fas fa-user-shield"></i> Assign Hotel Manager
        </label>
        <select name="user_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; background: #ebf8ff;">
            <option value="" disabled selected>Select the partner account responsible for this hotel...</option>
            @foreach($partnerUsers as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
        <p style="color: #718096; font-size: 12px; margin-top: 8px;">Only accounts with the 'Partner' role that are not yet managing a hotel are displayed.</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        {{-- العمود الأيسر: البيانات الأساسية --}}
        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Hotel Name</label>
                <input type="text" name="name" required placeholder="e.g. Nile Ritz-Carlton" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Description</label>
                <textarea name="description" rows="5" placeholder="Tell us more about the hotel services..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; resize: vertical;"></textarea>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Features (WiFi, Pool, Spa...)</label>
                <input type="text" name="features" placeholder="Separate features with a comma" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
        </div>

        {{-- العمود الأيمن: الإعدادات والأسعار --}}
        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">City / Destination</label>
                <select name="destination_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff;">
                    <option value="" disabled selected>Select a city...</option>
                    @foreach($destinations as $dest) 
                        <option value="{{ $dest->id }}">{{ $dest->name }}</option> 
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Star Rating (1-5)</label>
                <input type="number" name="stars" min="1" max="5" value="5" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Upgrade Price ($)</label>
                <input type="number" name="upgrade_price" value="0" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Tier Name (e.g. Royal Suite)</label>
                <input type="text" name="tier_name" placeholder="Premium, Luxury..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Hotel Image</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px dashed #cbd5e0; border-radius: 10px; background: #f7fafc;">
            </div>
            <button type="submit" style="width: 100%; background: #4299e1; color: #fff; padding: 15px; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px rgba(66, 153, 225, 0.3); transition: 0.3s;">
                Save Hotel Profile
            </button>
        </div>
    </div>
</form>
@endsection