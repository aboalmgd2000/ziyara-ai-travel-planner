@extends('layouts.admin')
@section('title', 'All Travelers')

@section('content')
<div style="background: #fff; border-radius: 24px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <h2 style="font-weight: 700; margin-bottom: 25px;">👥 Travelers (Registered Users)</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: #718096; font-size: 14px; border-bottom: 1px solid #EDF2F7;">
                <th style="padding: 15px;">Name</th>
                <th style="padding: 15px;">Email</th>
                <th style="padding: 15px;">Joined Date</th>
                <th style="padding: 15px; text-align: center;">Status</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($travelers as $user)
            <tr style="border-bottom: 1px solid #F7FAFC;">
                <td style="padding: 15px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 35px; height: 35px; background: #E2E8F0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #4A5568;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <span style="font-weight: 600;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="padding: 15px; color: #4A5568;">{{ $user->email }}</td>
                <td style="padding: 15px; color: #718096;">{{ $user->created_at->format('d M, Y') }}</td>
                <td style="padding: 15px; text-align: center;">
                    <span style="background: #E1F5EE; color: #085041; padding: 4px 12px; border-radius: 20px; font-size: 12px;">Active</span>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <form action="{{ route('admin.travelers.destroy', $user->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;">
                            <i class="fas fa-user-slash"></i> Ban
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection