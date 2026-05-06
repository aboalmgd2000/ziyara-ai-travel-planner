@extends('layouts.admin')
@section('title', 'Edit Category')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 600px; margin: auto;">
    <h2 style="font-weight: 800; margin-bottom: 30px; color: #F1A501; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-edit"></i> Edit Category
    </h2>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;">Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" style="width:100%; padding:14px; border:1px solid #E2E8F0; border-radius:12px;" required>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;">Icon Class</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <input type="text" name="icon" id="iconInput" value="{{ $category->icon }}" style="width:100%; padding:14px; border:1px solid #E2E8F0; border-radius:12px;">
                <div style="background: #F8FAFC; padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; min-width: 50px; text-align: center;">
                    <i id="iconPreview" class="{{ $category->icon }}"></i>
                </div>
            </div>
        </div>

        <button type="submit" style="background: #F1A501; color:#fff; border:none; padding:18px; border-radius:15px; font-weight:800; width:100%; cursor:pointer; font-size:16px; transition:0.3s;">
            <i class="fas fa-sync"></i> Update Category
        </button>
    </form>
</div>
@endsection