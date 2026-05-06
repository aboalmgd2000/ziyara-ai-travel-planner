<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ziyara — Discover Egypt')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Volkhov:wght@700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">  
    <link rel="stylesheet" href="{{ asset('assets/css/hotel_details.css') }}">
    <style>
        :root { --gold: #F1A501; --dark: #181E4B; --text: #5E6282; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background: #fff; }
        
        /* Noise Texture Effect */
        body::before {
            content: ''; position: fixed; inset: 0; z-index: 9999; pointer-events: none; opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* تصحيح شكل البوت لضمان الظهور */
        .ziyara-bot-toggle {
            transition: all 0.3s ease;
        }
        .ziyara-bot-toggle:hover {
            transform: scale(1.1);
        }
    </style>

    @yield('styles')
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <div class="ziyara-bot-toggle" onclick="toggleChat()" style="position:fixed; bottom:30px; left:30px; width:60px; height:60px; background:#0A6E5A; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px; cursor:pointer; z-index:10000; border:2px solid #B5852A; box-shadow:0 10px 20px rgba(0,0,0,0.2);">
        <i class="fas fa-robot"></i>
    </div>

    <div id="chatWindow" style="position:fixed; bottom:100px; left:30px; width:350px; height:450px; background:rgba(255,255,255,0.95); backdrop-filter:blur(10px); border:1px solid #B5852A; border-radius:20px; display:none; flex-direction:column; z-index:10000; box-shadow:0 15px 40px rgba(0,0,0,0.2); overflow:hidden;">
        <div style="background:#1A2744; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;">
            <span>Ziyara AI Guide</span>
            <button onclick="toggleChat()" style="background:none; border:none; color:white; cursor:pointer; font-size:20px;">&times;</button>
        </div>
        <div id="chatMessages" style="flex:1; padding:15px; overflow-y:auto; display:flex; flex-direction:column; gap:10px;">
            <div style="background:#f0f0f0; padding:10px; border-radius:10px; align-self:flex-start; font-size:14px;">Welcome to Egypt! How can I help you?</div>
        </div>
        <div style="padding:15px; border-top:1px solid #eee; display:flex; gap:10px;">
            <input type="text" id="userInput" placeholder="Ask me anything..." style="flex:1; border:1px solid #ddd; padding:8px; border-radius:20px; outline:none;" onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()" style="background:#B5852A; color:white; border:none; width:35px; height:35px; border-radius:50%; cursor:pointer;"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // 1. Initialize AOS Animations
        AOS.init({ duration: 1000, once: true });

        // 2. Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if(nav) {
                nav.classList.toggle('scrolled', window.scrollY > 40);
            }
        });

        // 3. Reveal on Scroll Logic
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => observer.observe(el));

        // 4. Chatbot Logic (تم تصحيح التداخل هنا)
        function toggleChat() {
            console.log("Toggle clicked"); // للتأكد في الـ Console
            const win = document.getElementById('chatWindow');
            if (win.style.display === 'none' || win.style.display === '') {
                win.style.display = 'flex';
            } else {
                win.style.display = 'none';
            }
        }

        async function sendMessage() {
            const input = document.getElementById('userInput');
            const chatMessages = document.getElementById('chatMessages');
            const msg = input.value.trim();
            if (!msg) return;

            // إضافة رسالة المستخدم
            chatMessages.innerHTML += `<div style="background:#0A6E5A; color:white; padding:10px; border-radius:10px; align-self:flex-end; font-size:14px;">${msg}</div>`;
            input.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // علامة انتظار الرد
            const loadingId = "loading-" + Date.now();
            chatMessages.innerHTML += `<div id="${loadingId}" style="background:#f0f0f0; padding:10px; border-radius:10px; align-self:flex-start; font-size:14px;">...</div>`;

            try {
                const response = await fetch('{{ route("ai.chat") }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                    },
                    body: JSON.stringify({ message: msg })
                });
                const data = await response.json();
                
                // مسح علامة الانتظار وإضافة رد الـ AI
                document.getElementById(loadingId).remove();
                chatMessages.innerHTML += `<div style="background:#f0f0f0; padding:10px; border-radius:10px; align-self:flex-start; font-size:14px;">${data.reply}</div>`;
                chatMessages.scrollTop = chatMessages.scrollHeight;
            } catch (e) {
                document.getElementById(loadingId).innerHTML = "Error connecting to AI";
            }
        }
    </script>

    @yield('scripts')
</body>
</html>