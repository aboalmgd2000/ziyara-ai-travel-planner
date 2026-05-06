@extends('layouts.admin')
@section('title', 'Tourism Categories')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin: auto; max-width: 900px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-weight: 800; color: #085041; margin: 0; display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-th-large"></i> Tourism Categories
        </h2>
        <a href="{{ route('admin.categories.create') }}" style="background: #085041; color: #fff; padding: 12px 25px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s; box-shadow: 0 4px 15px rgba(8,80,65,0.2);">
            <i class="fas fa-plus"></i> New Category
        </a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0;">
                    <th style="padding: 15px; font-weight: 700; color: #64748B;">Icon</th>
                    <th style="padding: 15px; font-weight: 700; color: #64748B;">Category Name</th>
                    <th style="padding: 15px; font-weight: 700; color: #64748B;">Total Destinations</th>
                    <th style="padding: 15px; font-weight: 700; color: #64748B;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr style="border-bottom: 1px solid #F1F5F9; transition: 0.3s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 15px;">
                        <div style="width: 45px; height: 45px; background: #FFF9EE; color: #F1A501; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                            <i class="{{ $category->icon ?? 'fas fa-tag' }}"></i>
                        </div>
                    </td>
                    <td style="padding: 15px;">
                        <div style="font-weight: 700; color: #0f172a; font-size: 1.1rem;">{{ $category->name }}</div>
                        <small style="color: #94a3b8;">/{{ $category->slug }}</small>
                    </td>
                    <td style="padding: 15px; font-weight: 600; color: #64748b;">
                        {{ $category->destinations_count ?? $category->destinations->count() }} places
                    </td>
                    <td style="padding: 15px;">
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" style="color: #F1A501; background: #FFF9EE; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 10px; text-decoration: none;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Deleting this category will affect linked destinations. Proceed?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="color: #EF4444; background: #FEF2F2; width: 35px; height: 35px; border: none; display: flex; align-items: center; justify-content: center; border-radius: 10px; cursor: pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection