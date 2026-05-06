    <!-- ====== FOOTER ====== -->
    <footer>
        <div class="footer-inner">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="/" class="nav-logo">
                        <div class="nav-logo-icon">✈️</div>
                        Zi<span>yara</span>
                    </a>
                    <p class="footer-desc">Egypt's premier AI-powered travel platform. Discover ancient wonders, pristine beaches, and timeless culture — crafted just for you.</p>
                    <div class="footer-socials">
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Explore</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('trips.index') }}">All Packages</a></li>
                        <li><a href="{{ route('ai.planner') }}">AI Planner</a></li>
                        <li><a href="#destinations">Destinations</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Account</h4>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul class="footer-links">
                        <li><a href="#">📧 hello@ziyara.eg</a></li>
                        <li><a href="#">📞 +20 100 000 0000</a></li>
                        <li><a href="#">📍 Cairo, Egypt</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>© 2025 <a href="/">Ziyara</a>. All rights reserved.</div>
                <div>Made with ❤️ for Egypt 🇪🇬</div>
            </div>
        </div>
    </footer>