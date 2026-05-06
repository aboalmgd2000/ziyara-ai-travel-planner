<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ziyara Admin | @yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #085041; --secondary: #1D9E75; --bg: #F4F7F6;
            --sidebar: #ffffff; --text: #1A202C; --gray: #718096;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--bg); display: flex; color: var(--text); min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 280px; height: 100vh; background: var(--sidebar); border-right: 1px solid #E2E8F0; position: fixed; padding: 30px 20px; overflow-y: auto; }
        .logo { font-size: 26px; font-weight: 800; color: var(--primary); margin-bottom: 50px; display: flex; align-items: center; gap: 12px; }
        .nav-group { margin-bottom: 30px; }
        .nav-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--gray); letter-spacing: 1px; margin-bottom: 15px; display: block; }
        .nav-link { display: flex; align-items: center; padding: 14px 18px; color: var(--gray); text-decoration: none; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; font-weight: 600; border: none; background: none; width: 100%; text-align: left; cursor: pointer; }
        
        /* Active State */
        .nav-link:hover, .nav-link.active { background: #E1F5EE; color: var(--primary); }
        .nav-link i { margin-right: 15px; font-size: 18px; width: 20px; text-align: center; }

        /* Main Content */
        .main { margin-left: 280px; width: calc(100% - 280px); padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .user-card { display: flex; align-items: center; gap: 15px; background: #fff; padding: 8px 20px; border-radius: 50px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .avatar { width: 35px; height: 35px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        
        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-leaf"></i> Ziyara</div>
        
        <div class="nav-group">
            <span class="nav-label">Main Menu</span>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.packages.index') }}" class="nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
        <i class="fas fa-box-archive"></i> Ready Packages
    </a>
            
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Tourism Types
            </a>
            
            <a href="{{ route('admin.destinations.index') }}" class="nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i> Destinations
            </a>
            
            <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Bookings
            </a>
        </div>

        <div class="nav-group">
            <span class="nav-label">Partners & Logistics</span>
            <a href="{{ route('admin.hotels.index') }}" class="nav-link {{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}">
                <i class="fas fa-hotel"></i> Hotels & Resorts
            </a>
            
            <a href="{{ route('admin.guides.index') }}" class="nav-link {{ request()->routeIs('admin.guides.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Tour Guides
            </a>
        </div>

        <div class="nav-group">
            <span class="nav-label">Management</span>
            <a href="{{ route('admin.travelers.index') }}" class="nav-link {{ request()->routeIs('admin.travelers.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Travelers
            </a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf 
                <button type="submit" class="nav-link" style="color:#E53E3E; margin-top: 20px;">
                    <i class="fas fa-power-off"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="header">
            <div>
                <h1 style="font-size: 28px; font-weight: 800;">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h1>
                <p style="color: var(--gray);">Here's what's happening with Ziyara today.</p>
            </div>
            <div class="user-profile">
                <div class="user-card">
                    <div class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span style="font-weight: 600;">Admin</span>
                </div>
            </div>
        </div>
        
        @if(session('success'))
            <div style="background: #C6F6D5; color: #22543D; padding: 15px; border-radius: 12px; margin-bottom: 25px; font-weight: 600;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>