@extends('layouts.admin')

@section('title', 'Manage Packages')

@section('content')
<style>
    /* تحسين الكارد الأساسي */
    .pkg-container { 
        background: #ffffff; 
        border-radius: 20px; 
        padding: 30px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid #E2E8F0;
    }
    
    /* ستايل الجدول */
    .custom-table { width: 100%; border-spacing: 0 10px; border-collapse: separate; }
    .custom-table thead th { 
        background: transparent; 
        color: var(--gray); 
        text-transform: uppercase; 
        font-size: 11px; 
        font-weight: 700; 
        padding: 15px 20px; 
        letter-spacing: 1px;
    }
    
    .custom-table tbody tr { background: #fff; transition: 0.3s; }
    .custom-table tbody tr:hover { transform: translateY(-3px); }
    
    .custom-table tbody td { 
        padding: 20px; 
        background: #fff; 
        border-top: 1px solid #F4F7F6;
        border-bottom: 1px solid #F4F7F6;
    }
    .custom-table tbody td:first-child { border-left: 1px solid #F4F7F6; border-radius: 12px 0 0 12px; }
    .custom-table tbody td:last-child { border-right: 1px solid #F4F7F6; border-radius: 0 12px 12px 0; }

    /* الصورة والبيانات */
    .pkg-img { width: 55px; height: 55px; border-radius: 12px; object-fit: cover; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
    .pkg-title { font-weight: 700; color: var(--text); font-size: 15px; margin-bottom: 4px; }
    .pkg-dest { color: var(--gray); font-size: 13px; display: flex; align-items: center; gap: 6px; }
    
    /* البادج والسعر */
    .price-tag { 
        background: #E1F5EE; 
        color: var(--primary); 
        padding: 6px 14px; 
        border-radius: 10px; 
        font-weight: 800; 
        font-size: 14px;
    }
    
    /* الأزرار */
    .actions-wrap { display: flex; gap: 8px; }
    .btn-circle { 
        width: 38px; 
        height: 38px; 
        border-radius: 10px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        transition: 0.3s; 
        text-decoration: none;
        border: none;
    }
    .btn-edit-light { background: #EBF4FF; color: #3182CE; }
    .btn-edit-light:hover { background: #3182CE; color: #fff; }
    .btn-delete-light { background: #FFF5F5; color: #E53E3E; cursor: pointer; }
    .btn-delete-light:hover { background: #E53E3E; color: #fff; }
</style>

<div class="header-action" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 800; color: var(--primary);">Ziyara Packages</h2>
        <p style="color: var(--gray);">Manage your predefined trips and itineraries.</p>
    </div>
    <a href="{{ route('admin.packages.create') }}" class="btn" style="background: var(--primary); color: #fff; padding: 14px 28px; border-radius: 14px; font-weight: 700; text-decoration: none; box-shadow: 0 8px 15px rgba(8, 80, 65, 0.2);">
        <i class="fas fa-plus-circle" style="margin-right: 8px;"></i> Create New Package
    </a>
</div>

<div class="pkg-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>Package Info</th>
                <th>Destination</th>
                <th>Pricing</th>
                <th>Duration</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        @if($package->image)
                            <img src="{{ asset('storage/'.$package->image) }}" class="pkg-img">
                        @else
                            <div class="pkg-img" style="background: #F4F7F6; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: #cbd5e0;"></i>
                            </div>
                        @endif
                        <div class="pkg-title">{{ $package->title }}</div>
                    </div>
                </td>
                <td>
                    <div class="pkg-dest">
                        <i class="fas fa-location-dot" style="color: var(--secondary);"></i>
                        {{ $package->main_destination }}
                    </div>
                </td>
                <td>
                    <span class="price-tag">${{ number_format($package->price) }}</span>
                </td>
                <td>
                    <div style="font-weight: 600; color: var(--gray);">
                        <i class="far fa-calendar-check" style="margin-right: 5px;"></i>
                        {{ $package->duration }} Days
                    </div>
                </td>
                <td>
                    <div class="actions-wrap" style="justify-content: center;">
                        <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn-circle btn-edit-light" title="Edit Package">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-circle btn-delete-light" onclick="return confirm('Are you sure you want to delete this package?')" title="Delete Package">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection