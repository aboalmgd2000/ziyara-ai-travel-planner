@extends('layouts.admin')
@section('title', 'Create Category')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 600px; margin: auto;">
    <h2 style="font-weight: 800; margin-bottom: 30px; color: #085041; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-plus-circle"></i> New Tourism Type
    </h2>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 25px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;">Category Name (e.g. Cultural Tourism)</label>
            <input type="text" name="name" value="{{ old('name') }}" style="width:100%; padding:14px; border:1px solid #E2E8F0; border-radius:12px; font-size: 1rem;" placeholder="Enter category name" required>
            
            @error('name')
                <span style="color: #EF4444; font-size: 0.85rem; margin-top: 5px; display: block;">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </span>
            @enderror
        </div>

        <div style="margin-bottom: 35px;">
            <label style="display:block; margin-bottom:8px; font-weight:600;">Icon Class (FontAwesome)</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <input type="text" name="icon" id="iconInput" value="{{ old('icon') }}" placeholder="fa-pyramids" style="width:100%; padding:14px; border:1px solid #E2E8F0; border-radius:12px;">
                
                <div style="background: #F8FAFC; padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; min-width: 60px; display: flex; justify-content: center; align-items: center;">
                    <i id="iconPreview" class="fas fa-eye" style="color: #94a3b8; font-size: 1.2rem;"></i>
                </div>
            </div>
            <small style="color: #94a3b8; display: block; margin-top: 8px;">Example: fas fa-mosque, fas fa-umbrella-beach, fas fa-hiking</small>
        </div>

        <button type="submit" style="background: #085041; color:#fff; border:none; padding:18px; border-radius:15px; font-weight:800; width:100%; cursor:pointer; font-size:16px; transition:0.3s; box-shadow: 0 10px 20px rgba(8,80,65,0.2);">
            <i class="fas fa-save"></i> Save Category
        </button>
    </form>
</div>

<script>
    document.getElementById('iconInput').addEventListener('input', function(e) {
        let preview = document.getElementById('iconPreview');
        let val = e.target.value.trim();
        
        if(val) {
            // لو اليوزر كتب fa- كذا، بنخلي الأيقونة تظهر وتاخد اللون الذهبي
            preview.className = val.includes('fa-') ? (val.includes('fas') || val.includes('fab') ? val : 'fas ' + val) : 'fas fa-eye';
            preview.style.color = '#F1A501'; 
        } else {
            // نرجع شكل العين الرصاصي لو الحقل فاضي
            preview.className = 'fas fa-eye';
            preview.style.color = '#94a3b8';
        }
    });
</script>
@endsection