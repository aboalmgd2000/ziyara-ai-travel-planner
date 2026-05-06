@extends('layouts.admin')
@section('title', 'Edit Hotel: ' . $hotel->name)

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 950px; margin: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-weight: 800; color: #085041; display: flex; align-items: center; gap: 10px; margin: 0;">
            <i class="fas fa-edit"></i> Edit Hotel Profile
        </h2>
        <a href="{{ route('admin.hotels.index') }}" style="text-decoration: none; color: #718096; font-weight: 600; font-size: 14px;">
            &larr; Back to List
        </a>
    </div>

    @if(session('success'))
        <div style="background: #D1FAE5; color: #065F46; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.hotels.update', $hotel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        {{-- بوكس تعديل مدير الفندق (الربط الجديد) --}}
        <div style="background: #f0fdfa; border: 2px solid #085041; border-radius: 15px; padding: 20px; margin-bottom: 25px;">
            <label style="display:block; margin-bottom:10px; font-weight:700; color: #085041;">
                <i class="fas fa-user-shield"></i> Linked Hotel Manager (المسؤول عن الفندق)
            </label>
            <select name="user_id" style="width:100%; padding:12px; border:1px solid #CBD5E0; border-radius:12px; background: #fff;" required>
                <option value="" disabled>Select Manager Account...</option>
                @foreach($partnerUsers as $user)
                    <option value="{{ $user->id }}" {{ $hotel->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }}) 
                        {{ $hotel->user_id == $user->id ? ' - [Currently Managing]' : '' }}
                    </option>
                @endforeach
            </select>
            <small style="color: #4a5568; display: block; margin-top: 8px;">Reassigning this will change who can see the hotel's dashboard.</small>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Linked Destination (المدينة)</label>
                <select name="destination_id" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ $hotel->destination_id == $dest->id ? 'selected' : '' }}>
                            {{ $dest->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Hotel Name (اسم الفندق)</label>
                <input type="text" name="name" value="{{ $hotel->name }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Stars Rating</label>
                <input type="number" name="stars" value="{{ $hotel->stars }}" min="1" max="5" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Tier (الفئة)</label>
                <select name="tier_name" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
                    <option value="Standard" {{ $hotel->tier_name == 'Standard' ? 'selected' : '' }}>Standard (اقتصادي)</option>
                    <option value="Premium" {{ $hotel->tier_name == 'Premium' ? 'selected' : '' }}>Premium (مميز)</option>
                    <option value="Luxury" {{ $hotel->tier_name == 'Luxury' ? 'selected' : '' }}>Luxury (فاخر)</option>
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #085041;">Upgrade Price ($)</label>
                <input type="number" name="upgrade_price" value="{{ $hotel->upgrade_price }}" step="0.01" style="width:100%; padding:12px; border:1px solid #085041; border-radius:12px;" required>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;">Description (وصف الفندق)</label>
            <textarea name="description" rows="3" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>{{ $hotel->description }}</textarea>
        </div>

        @php
            $featuresString = '';
            if($hotel->features) {
                $decoded = is_string($hotel->features) ? json_decode($hotel->features, true) : $hotel->features;
                if(is_array($decoded)) {
                    $featuresString = implode(', ', $decoded);
                }
            }
        @endphp
        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;"><i class="fas fa-list-check"></i> Hotel Features (المميزات)</label>
            <input type="text" name="features" value="{{ $featuresString }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            <small style="color: #F1A501; font-weight: 500;">Separate features with a comma (افصل بين كل ميزة والتانية بفاصلة)</small>
        </div>

        <div style="margin-bottom: 30px; background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #edf2f7;">
            <label style="display:block; margin-bottom:10px; font-weight:600;">Update Hotel Cover Image</label>
            <div style="display: flex; gap: 15px; align-items: center;">
                @if($hotel->image)
                    <img src="{{ asset('storage/'.$hotel->image) }}" style="width:80px; height:60px; border-radius:8px; object-fit:cover; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                @endif
                <div style="flex:1;">
                    <input type="file" name="image" style="width:100%; padding:10px; border:2px dashed #CBD5E0; border-radius:8px; background:#fff;">
                    <small style="color: #718096; display: block; margin-top: 5px;">Upload a new image only if you want to replace the current one.</small>
                </div>
            </div>
        </div>

        <button type="submit" style="background: #085041; color:#fff; border:none; padding:18px; border-radius:15px; font-weight:800; width:100%; cursor:pointer; font-size:16px; transition:0.3s; box-shadow: 0 10px 20px rgba(8,80,65,0.2);">
            <i class="fas fa-save"></i> Update Hotel Profile
        </button>
    </form>
</div>
@endsection