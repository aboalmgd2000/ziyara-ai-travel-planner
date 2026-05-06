<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>زيارة - Ziyara | @yield('title')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #085041; --secondary: #1D9E75; --accent: #FFD700;
            --bg: #F8FAFC; --text: #1A202C;
        }
        * { font-family: 'Cairo', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--bg); color: var(--text); line-height: 1.6; }
        
        /* Navbar */
        nav {
            background: #fff; padding: 20px 10%; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .logo { font-size: 24px; font-weight: 900; color: var(--primary); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .nav-links { display: flex; gap: 30px; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--text); font-weight: 600; transition: 0.3s; }
        .nav-links a:hover { color: var(--secondary); }
        .ai-btn { background: var(--primary); color: #fff !important; padding: 10px 20px; border-radius: 12px; }

        /* Footer */
        footer { background: #1A202C; color: #fff; padding: 50px 10%; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo"><i class="fas fa-leaf"></i> زيارة</a>
        <ul class="nav-links">
            <li><a href="/">الرئيسية</a></li>
            <li><a href="#">الوجهات</a></li>
            <li><a href="{{ route('ai.planner') }}" class="ai-btn"><i class="fas fa-robot"></i> مخطط الرحلات الذكي</a></li>
        </ul>
        <div class="auth-links">
            @auth
                <a href="{{ route('admin.dashboard') }}" style="text-decoration:none; color:var(--primary); font-weight:700;">لوحة التحكم</a>
            @else
                <a href="{{ route('login') }}" style="text-decoration:none; color:var(--gray);">تسجيل دخول</a>
            @endauth
        </div>
    </nav>

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    <footer>
        <p>© 2026 مشروع زيارة - جميع الحقوق محفوظة لأبو المجد</p>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        title: 'Excellent Choice!',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonColor: '#085041',
        confirmButtonText: 'Great!'
    });
</script>
@endif

</body>
</html>