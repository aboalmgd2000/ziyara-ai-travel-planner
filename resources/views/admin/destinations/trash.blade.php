@extends('layouts.admin')
@section('title', 'Trash Bin')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="font-weight: 700; color: #ef4444;">🗑️ Trash Bin (Archived)</h2>
        <a href="{{ route('admin.destinations.index') }}" style="background: #4A5568; color: #fff; padding: 12px 24px; border-radius: 12px; text-decoration: none;">Back to List</a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: var(--gray); font-size: 14px; border-bottom: 1px solid #EDF2F7;">
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Deleted At</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($destinations as $dest)
            <tr style="border-bottom: 1px solid #F7FAFC;">
                <td style="padding: 15px; font-weight: 600;">{{ $dest->name }}</td>
                <td style="padding: 15px;">{{ $dest->deleted_at->format('d M, Y') }}</td>
                <td style="padding: 15px; text-align: center;">
                    <form action="{{ route('admin.destinations.restore', $dest->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" style="background:#E1F5EE; color:var(--primary); border:none; padding:8px 15px; border-radius:8px; cursor:pointer; font-weight:600;">
                           🔄 Restore
                        </button>
                    </form>

                    <form action="{{ route('admin.destinations.forceDelete', $dest->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هذا الإجراء لا يمكن التراجع عنه. هل تريد المسح النهائي؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:#fee2e2; color:#ef4444; border:none; padding:8px 15px; border-radius:8px; cursor:pointer; font-weight:600; margin-left:10px;">
                           🛑 Final Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection