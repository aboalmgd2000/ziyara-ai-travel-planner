@extends('layouts.admin')
@section('title', 'Add Full Destination Details')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 950px; margin: auto;">
    <h2 style="font-weight: 800; margin-bottom: 30px; color: #085041; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-plus-circle"></i> Create Full Destination Profile
    </h2>

    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Name (English)</label>
                <input type="text" name="name" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">الاسم (بالعربي)</label>
                <input type="text" name="name_ar" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px; text-align:right;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Location</label>
                <input type="text" name="location" placeholder="e.g. Aswan, Egypt" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Description (الوصف)</label>
                <textarea name="description" rows="1" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;"></textarea>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Category</label>
                <select name="category_id" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
                    <option value="1">Pharaonic</option>
                    <option value="2">Coastal</option>
                    <option value="3">Islamic</option>
                    <option value="4">Nature</option>
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Badge (e.g. Popular)</label>
                <input type="text" name="badge" placeholder="New" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #085041;">Price ($)</label>
                <input type="number" name="price" placeholder="0.00" style="width:100%; padding:12px; border:1px solid #085041; border-radius:12px;" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Initial Rating (0-5)</label>
                <input type="number" name="rating" step="0.1" value="5.0" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Icon (FontAwesome)</label>
                <input type="text" name="icon" placeholder="fa-pyramids" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Color Theme</label>
                <input type="color" name="color_theme" value="#085041" style="width:100%; height:45px; border:none; background:none; cursor:pointer;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:10px; font-weight:600;">Main Cover Image</label>
                <input type="file" name="image" required style="width:100%; padding:10px; border:2px dashed #E2E8F0; border-radius:12px; background:#F8FAFC;">
            </div>
            
            <div>
                <label style="display:block; margin-bottom:10px; font-weight:600; color: #F1A501;"><i class="fas fa-vr-cardboard"></i> 360° Virtual Tour (URL)</label>
                <input type="url" name="image_360" placeholder="e.g. https://mpembed.com/show/?m=..." style="width:100%; padding:12px; border:1px solid #F1A501; border-radius:12px; background:#FFF9EE;">
                <small style="color: #718096; display: block; margin-top: 5px; font-weight: 500;">Paste the Matterport or 360 Tour Link here.</small>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:10px; font-weight:600; color: #2D3748;">
                <i class="fas fa-images"></i> Destination Gallery (Select Multiple Images)
            </label>
            <input type="file" name="gallery[]" multiple accept="image/*" style="width:100%; padding:15px; border:2px dashed #CBD5E0; border-radius:12px; background:#F8FAFC; cursor:pointer;">
            <small style="color: #718096; display: block; margin-top: 5px; font-weight: 500;">Hold down the Ctrl (windows) or Command (Mac) button to select multiple files.</small>
        </div>

        <div style="margin-bottom: 30px; display: flex; gap: 20px; background: #f8fafc; padding: 15px; border-radius: 12px;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-weight: 600;">
                <input type="checkbox" name="is_featured" value="1"> Featured Destination
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-weight: 600;">
                <input type="checkbox" name="is_active" value="1" checked> Active & Visible
            </label>
        </div>

        <button type="submit" style="background: #085041; color:#fff; border:none; padding:18px; border-radius:15px; font-weight:800; width:100%; cursor:pointer; font-size:16px; transition:0.3s; box-shadow: 0 10px 20px rgba(8,80,65,0.2);">
            <i class="fas fa-save"></i> Save Destination to Database
        </button>
    </form>
</div>
@endsection