@extends('layouts.admin')
@section('title', 'Edit Guide')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-size: 24px; font-weight: 800; color: #2d3748; margin: 0;">Edit Guide Profile</h2>
        <p style="color: #718096; font-size: 14px; margin-top: 5px;">Update the details for <strong>{{ $guide->name }}</strong>.</p>
    </div>
    <a href="{{ route('admin.guides.index') }}" style="background: #e2e8f0; color: #4a5568; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600;">
        &larr; Back to Guides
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

<form action="{{ route('admin.guides.update', $guide->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- إضافة حقل ربط الحساب (User Account) المحدث --}}
    <div style="background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 30px; border: 2px solid #4fd1c5;">
        <label style="display: block; font-size: 15px; font-weight: 700; color: #2d3748; margin-bottom: 10px;">
            <i class="fas fa-link"></i> Linked Partner Account
        </label>
        <select name="user_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; background: #f0fff4;">
            <option value="" disabled>Select User Account...</option>
            @foreach($partnerUsers as $user)
                <option value="{{ $user->id }}" {{ $guide->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->email }}) 
                    {{ $guide->user_id == $user->id ? '- Currently Linked' : '' }}
                </option>
            @endforeach
        </select>
        <p style="color: #718096; font-size: 12px; margin-top: 8px;">You can reassign this profile to a different partner account if needed.</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        
        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Full Name</label>
                    <input type="text" name="name" value="{{ $guide->name }}" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
                </div>
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Job Title</label>
                    <input type="text" name="title" value="{{ $guide->title }}" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Biography (Bio)</label>
                <textarea name="bio" required rows="4" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; resize: vertical;">{{ $guide->bio }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Spoken Languages</label>
                <input type="text" name="languages" value="{{ implode(', ', $guide->languages ?? []) }}" placeholder="e.g. English, Arabic" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>
        </div>

        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Assigned Destination</label>
                <select name="destination_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; background: #fff;">
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ $guide->destination_id == $dest->id ? 'selected' : '' }}>
                            {{ $dest->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Daily Rate (USD)</label>
                <input type="number" step="0.01" name="daily_price" value="{{ $guide->daily_price }}" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Rating (Out of 5)</label>
                <input type="number" step="0.1" max="5" min="1" name="rating" value="{{ $guide->rating }}" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Profile Picture</label>
                @if($guide->avatar)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ asset('storage/' . $guide->avatar) }}" alt="Current Avatar" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0;">
                    </div>
                @endif
                <input type="file" name="avatar" accept="image/*" style="width: 100%; padding: 10px; border: 1px dashed #cbd5e0; border-radius: 10px; background: #f7fafc;">
                <small style="color: #718096; font-size: 12px; display: block; margin-top: 5px;">Leave empty to keep current picture.</small>
            </div>

            <button type="submit" style="width: 100%; background: #4fd1c5; color: #fff; padding: 15px; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px rgba(79, 209, 197, 0.3); transition: 0.3s;">
                Update Guide Profile
            </button>

        </div>
    </div>
</form>
@endsection