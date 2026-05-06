@extends('layouts.admin')
@section('title', 'Add New Guide')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-size: 24px; font-weight: 800; color: #2d3748; margin: 0;">Add New Tour Guide</h2>
        <p style="color: #718096; font-size: 14px; margin-top: 5px;">Fill in the details to add a new partner to the system.</p>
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

<form action="{{ route('admin.guides.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    {{-- إضافة حقل ربط الحساب (User Account) في البداية --}}
    <div style="background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 30px; border: 2px solid #4fd1c5;">
        <label style="display: block; font-size: 15px; font-weight: 700; color: #2d3748; margin-bottom: 10px;">
            <i class="fas fa-link"></i> Link to Partner User Account
        </label>
        <select name="user_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; background: #f0fff4;">
            <option value="" disabled selected>Select the user account for this guide...</option>
            @foreach($partnerUsers as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
        <p style="color: #718096; font-size: 12px; margin-top: 8px;">Only users with the role 'Partner' who don't have a guide profile yet are listed here.</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        
        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Full Name (Public)</label>
                    <input type="text" name="name" required placeholder="e.g. Ahmed Hassan" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
                </div>
                <div>
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Job Title</label>
                    <input type="text" name="title" required placeholder="e.g. Senior Egyptologist" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Biography (Bio)</label>
                <textarea name="bio" required rows="4" placeholder="Write a short description about the guide's experience..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; resize: vertical;"></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Spoken Languages</label>
                <input type="text" name="languages" placeholder="e.g. English, Arabic, French (Comma separated)" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>
        </div>

        <div style="background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Assigned Destination</label>
                <select name="destination_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit; background: #fff;">
                    <option value="" disabled selected>Select a city...</option>
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Daily Rate (USD)</label>
                <input type="number" step="0.01" name="daily_price" required placeholder="50.00" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Initial Rating (Out of 5)</label>
                <input type="number" step="0.1" max="5" min="1" name="rating" value="5.0" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; font-family: inherit;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-size: 14px; font-weight: 600; color: #4a5568; margin-bottom: 8px;">Profile Picture (Avatar)</label>
                <input type="file" name="avatar" accept="image/*" style="width: 100%; padding: 10px; border: 1px dashed #cbd5e0; border-radius: 10px; background: #f7fafc;">
            </div>

            <button type="submit" style="width: 100%; background: #4fd1c5; color: #fff; padding: 15px; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px rgba(79, 209, 197, 0.3); transition: 0.3s;">
                Save Guide Profile
            </button>

        </div>
    </div>
</form>
@endsection