@extends('layouts.admin')
@section('title', 'All Destinations')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="font-weight: 700;">Destinations List</h2>
        
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.destinations.trash') }}" style="background: #edf2f7; color: #4a5568; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-trash"></i> Trash Bin
            </a>

            <a href="{{ route('admin.destinations.create') }}" style="background: #085041; color: #fff; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #718096; font-size: 14px; border-bottom: 1px solid #EDF2F7;">
                <th style="padding: 15px;">Image</th>
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Location</th>
                <th style="padding: 15px;">Category</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($destinations as $dest)
            <tr style="border-bottom: 1px solid #F7FAFC; transition: 0.3s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px;">
                    <img src="{{ asset('storage/'.$dest->image) }}" style="width:60px; height:45px; border-radius:8px; object-fit:cover; border: 1px solid #eee;">
                </td>
                <td style="padding: 15px; font-weight: 600; color: #2d3748;">{{ $dest->name }}</td>
                <td style="padding: 15px; color: #4a5568;">{{ $dest->location }}</td>
                <td style="padding: 15px;">
                    <span style="background:#E1F5EE; color:#085041; padding:4px 12px; border-radius:20px; font-size:12px; font-weight: 600;">
                        {{ $dest->category }}
                    </span>
                </td>
                
                <td style="padding: 15px;">
                    <div style="display: flex; justify-content: center; gap: 8px; align-items: center;">
                        <a href="{{ route('admin.destinations.show', $dest->id) }}" style="background: #f7fafc; color: #2d3748; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 8px; text-decoration: none; transition: 0.3s;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('admin.destinations.edit', $dest->id) }}" style="background: #edf2f7; color: #4a5568; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 8px; text-decoration: none; transition: 0.3s;" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('admin.destinations.destroy', $dest->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من نقل هذه الوجهة لسلة المهملات؟')" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #fff5f5; color: #ef4444; border: 1px solid #feb2b2; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.3s;" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($destinations->isEmpty())
        <div style="text-align: center; padding: 40px; color: #a0aec0;">
            <i class="fas fa-map-marked-alt" style="font-size: 3rem; margin-bottom: 10px; opacity: 0.3;"></i>
            <p>No destinations found. Start by adding one!</p>
        </div>
    @endif
</div>
@endsection