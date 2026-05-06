@extends('layouts.admin')
@section('title', 'Edit Destination: ' . $destination->name)

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 950px; margin: auto;">
    <h2 style="font-weight: 800; margin-bottom: 30px; color: #085041; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-edit"></i> Edit Destination Profile
    </h2>

    <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Name (English)</label>
                <input type="text" name="name" value="{{ $destination->name }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">الاسم (بالعربي)</label>
                <input type="text" name="name_ar" value="{{ $destination->name_ar }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px; text-align:right;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Location</label>
                <input type="text" name="location" value="{{ $destination->location }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;" required>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Description (الوصف)</label>
                <textarea name="description" rows="1" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">{{ $destination->description }}</textarea>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Category</label>
                <select name="category_id" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
                    <option value="1" {{ $destination->category_id == 1 ? 'selected' : '' }}>Pharaonic</option>
                    <option value="2" {{ $destination->category_id == 2 ? 'selected' : '' }}>Coastal</option>
                    <option value="3" {{ $destination->category_id == 3 ? 'selected' : '' }}>Islamic</option>
                    <option value="4" {{ $destination->category_id == 4 ? 'selected' : '' }}>Nature</option>
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Badge</label>
                <input type="text" name="badge" value="{{ $destination->badge }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #085041;">Price ($)</label>
                <input type="number" name="price" value="{{ $destination->price }}" style="width:100%; padding:12px; border:1px solid #085041; border-radius:12px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Rating (0-5)</label>
                <input type="number" name="rating" step="0.1" value="{{ $destination->rating }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600;">Icon Class</label>
                <input type="text" name="icon" value="{{ $destination->icon }}" style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:12px;">
            </div>
            <div style="display: flex; align-items: center; gap: 15px; padding-top: 30px;">
                <label style="cursor:pointer; font-weight:600;"><input type="checkbox" name="is_featured" value="1" {{ $destination->is_featured ? 'checked' : '' }}> Featured</label>
                <label style="cursor:pointer; font-weight:600;"><input type="checkbox" name="is_active" value="1" {{ $destination->is_active ? 'checked' : '' }}> Active</label>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #edf2f7;">
                <label style="display:block; margin-bottom:10px; font-weight:600;">Main Cover Image</label>
                <div style="display: flex; gap: 15px; align-items: center;">
                    @if($destination->image)
                        <img src="{{ asset('storage/'.$destination->image) }}" style="width:80px; height:60px; border-radius:8px; object-fit:cover; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    @endif
                    <div style="flex:1;">
                        <input type="file" name="image" style="width:100%; font-size: 0.85rem;">
                    </div>
                </div>
            </div>

            <div style="background: #FFF9EE; padding: 20px; border-radius: 12px; border: 1px solid #FEF3C7;">
                <label style="display:block; margin-bottom:10px; font-weight:600; color: #92400E;"><i class="fas fa-vr-cardboard"></i> 360° Virtual Tour (URL)</label>
                <input type="url" name="image_360" value="{{ $destination->image_360 }}" placeholder="e.g. https://mpembed.com/show/?m=..." style="width:100%; padding:12px; border:1px solid #F1A501; border-radius:8px; background:#fff;">
                <small style="color: #718096; display: block; margin-top: 5px; font-weight: 500;">Paste the Matterport or 360 Tour Link here.</small>
            </div>
        </div>

        <div style="margin-bottom: 35px; background: #F8FAFC; padding: 20px; border-radius: 12px; border: 1px solid #E2E8F0;">
            <label style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; font-weight:600; color: #2D3748;">
                <span><i class="fas fa-images"></i> Destination Gallery</span>
            </label>
            
            @if($destination->gallery && count($destination->gallery) > 0)
                <div style="display: flex; gap: 10px; margin-bottom: 15px; overflow-x: auto; padding-bottom: 10px;">
                    @foreach($destination->gallery as $img)
                        <img src="{{ asset('storage/'.$img) }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    @endforeach
                </div>
                <p style="font-size: 0.8rem; color: #e53e3e; margin-bottom: 10px;"><i class="fas fa-exclamation-circle"></i> Note: Uploading new images will replace the current gallery.</p>
            @else
                <p style="font-size: 0.85rem; color: #718096; margin-bottom: 15px; font-style: italic;">No gallery images uploaded yet.</p>
            @endif

            <input type="file" name="gallery[]" multiple accept="image/*" style="width:100%; padding:10px; border:2px dashed #CBD5E0; border-radius:8px; background:#fff; cursor:pointer;">
        </div>

        <button type="submit" style="background: #085041; color:#fff; border:none; padding:18px; border-radius:15px; font-weight:800; width:100%; cursor:pointer; font-size:16px; transition:0.3s; box-shadow: 0 10px 20px rgba(8,80,65,0.2);">
            <i class="fas fa-save"></i> Update Destination Profile
        </button>
    </form>
</div>
@endsection