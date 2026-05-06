@extends('layouts.frontend')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=DM+Serif+Display&display=swap');

    * { box-sizing: border-box; }

    body, .mm-root { font-family: 'DM Sans', sans-serif; }

    /* ===== Layout ===== */
    .mm-root {
        background: #f5f5f3;
        min-height: 100vh;
    }

    /* ===== Header ===== */
    .mm-header {
        background: #0f0f0f;
        padding: 32px 40px 28px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }
    .mm-hotel-name {
        font-family: 'DM Serif Display', serif;
        font-size: 26px;
        font-weight: 400;
        color: #fff;
        letter-spacing: 0.2px;
        margin-bottom: 6px;
    }
    .mm-hotel-sub {
        font-size: 12px;
        color: #888;
        font-weight: 300;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }
    .mm-counter {
        background: #1a1a1a;
        border: 1px solid #2a2a2a;
        border-radius: 10px;
        padding: 12px 20px;
        text-align: right;
    }
    .mm-counter-num {
        font-size: 28px;
        font-weight: 500;
        color: #fff;
        line-height: 1;
    }
    .mm-counter-label {
        font-size: 10px;
        color: #666;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-top: 4px;
    }

    /* ===== Stats bar ===== */
    .mm-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1px;
        background: #e8e8e6;
        border-bottom: 1px solid #e8e8e6;
    }
    .mm-stat {
        background: #f5f5f3;
        padding: 18px 24px;
    }
    .mm-stat-value {
        font-size: 22px;
        font-weight: 500;
        color: #0f0f0f;
        line-height: 1;
    }
    .mm-stat-label {
        font-size: 11px;
        color: #999;
        margin-top: 5px;
        letter-spacing: 0.3px;
    }

    /* ===== Body ===== */
    .mm-body {
        padding: 28px 40px 40px;
    }
    .mm-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .mm-section-title {
        font-size: 11px;
        font-weight: 500;
        color: #0f0f0f;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .mm-refresh-btn {
        background: #0f0f0f;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 11.5px;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        letter-spacing: 0.3px;
        transition: background 0.15s;
    }
    .mm-refresh-btn:hover { background: #333; }

    /* ===== Table card ===== */
    .mm-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e8e8e6;
        overflow: hidden;
    }
    .mm-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .mm-table thead tr {
        border-bottom: 1px solid #f0f0ee;
    }
    .mm-table th {
        padding: 13px 16px;
        text-align: left;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #aaa;
        font-weight: 400;
    }
    .mm-table tbody tr {
        border-bottom: 1px solid #f7f7f6;
        transition: background 0.1s;
    }
    .mm-table tbody tr:last-child { border-bottom: none; }
    .mm-table tbody tr:hover { background: #fafaf9; }
    .mm-table td {
        padding: 14px 16px;
        vertical-align: middle;
        color: #222;
    }

    /* ===== Guest cell ===== */
    .mm-guest-wrap {
        display: flex;
        align-items: center;
        gap: 11px;
    }
    .mm-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #0f0f0f;
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mm-guest-name {
        font-weight: 500;
        font-size: 13.5px;
        color: #0f0f0f;
    }
    .mm-guest-email {
        font-size: 11.5px;
        color: #aaa;
        margin-top: 1px;
    }

    /* ===== Date cell ===== */
    .mm-date { font-weight: 500; color: #0f0f0f; }
    .mm-date-sub { font-size: 11px; color: #bbb; margin-top: 2px; }

    /* ===== Guests pill ===== */
    .mm-guests-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f5f5f3;
        border-radius: 20px;
        padding: 4px 11px;
        font-size: 12px;
        color: #444;
    }

    /* ===== Notes ===== */
    .mm-note {
        font-size: 12px;
        color: #555;
        line-height: 1.55;
        border-left: 2px solid #e0e0e0;
        padding-left: 9px;
        max-height: 54px;
        overflow-y: auto;
    }

    /* ===== Status badges ===== */
    .mm-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 4px 11px;
        font-size: 11.5px;
        font-weight: 500;
        white-space: nowrap;
    }
    .mm-badge-confirmed {
        background: #f0faf5;
        color: #1a7a45;
    }
    .mm-badge-pending {
        background: #fafafa;
        color: #888;
        border: 1px solid #ebebeb;
    }
    .mm-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    /* ===== Action buttons ===== */
    .mm-actions { display: flex; gap: 6px; justify-content: center; }
    .mm-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        border: 1px solid #ebebeb;
        background: #fff;
        color: #666;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: all 0.1s;
        text-decoration: none;
    }
    .mm-action-btn:hover {
        background: #f5f5f3;
        border-color: #d0d0ce;
        color: #0f0f0f;
    }

    /* ===== Empty state ===== */
    .mm-empty {
        text-align: center;
        padding: 60px 20px;
        color: #bbb;
    }
    .mm-empty-icon {
        font-size: 32px;
        margin-bottom: 14px;
        opacity: 0.35;
    }
    .mm-empty h5 { color: #888; font-weight: 400; font-size: 15px; margin-bottom: 6px; }
    .mm-empty p  { font-size: 12px; color: #bbb; }
</style>

<div class="mm-root">

    {{-- ===== Header ===== --}}
    <div class="mm-header">
        <div>
            <div class="mm-hotel-name">{{ $hotel->name }}</div>
            <div class="mm-hotel-sub">
                {{ $hotel->destination->name }} &nbsp;·&nbsp; Hotel Management Portal
            </div>
        </div>
        <div class="mm-counter">
            <div class="mm-counter-num">{{ $bookings->count() }}</div>
            <div class="mm-counter-label">Active Bookings</div>
        </div>
    </div>

    {{-- ===== Stats bar ===== --}}
    <div class="mm-stats">
        <div class="mm-stat">
            <div class="mm-stat-value">{{ $bookings->where('status', 'Confirmed')->count() }}</div>
            <div class="mm-stat-label">Confirmed</div>
        </div>
        <div class="mm-stat">
            <div class="mm-stat-value">{{ $bookings->where('status', '!=', 'Confirmed')->count() }}</div>
            <div class="mm-stat-label">Pending</div>
        </div>
        <div class="mm-stat">
            <div class="mm-stat-value">{{ $bookings->sum('guests_count') }}</div>
            <div class="mm-stat-label">Total Guests</div>
        </div>
    </div>

    {{-- ===== Body ===== --}}
    <div class="mm-body">
        <div class="mm-toolbar">
            <span class="mm-section-title">Reservation Requests</span>
            <button class="mm-refresh-btn">Refresh</button>
        </div>

        <div class="mm-card">
            <table class="mm-table">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Check-in</th>
                        <th>Guests</th>
                        <th>Tourist Notes</th>
                        <th>Status</th>
                        <th style="text-align:center">—</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        {{-- Guest --}}
                        <td>
                            <div class="mm-guest-wrap">
                                <div class="mm-avatar">
                                    {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="mm-guest-name">{{ $booking->user->name }}</div>
                                    <div class="mm-guest-email">{{ $booking->user->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Date --}}
                        <td>
                            <div class="mm-date">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</div>
                            <div class="mm-date-sub">Check-in</div>
                        </td>

                        {{-- Guests count --}}
                        <td>
                            <span class="mm-guests-pill">{{ $booking->guests_count }} persons</span>
                        </td>

                        {{-- Notes --}}
                        <td style="max-width: 240px;">
                            <div class="mm-note">{{ $booking->notes }}</div>
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($booking->status == 'Confirmed')
                                <span class="mm-badge mm-badge-confirmed">
                                    <span class="mm-badge-dot" style="background:#1a7a45"></span>
                                    Confirmed
                                </span>
                            @else
                                <span class="mm-badge mm-badge-pending">
                                    <span class="mm-badge-dot" style="background:#ccc"></span>
                                    {{ $booking->status }}
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="mm-actions">
                                <a href="mailto:{{ $booking->user->email }}" class="mm-action-btn" title="Email Guest">✉</a>
                                <button class="mm-action-btn" title="View Details">◎</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="mm-empty">
                                <div class="mm-empty-icon">⬜</div>
                                <h5>No reservations yet</h5>
                                <p>New requests from the AI trip planner will appear here.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection