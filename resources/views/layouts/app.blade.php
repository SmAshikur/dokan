<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokan | Premium Ecommerce</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>
<body>
    <nav class="navbar glass">
        <div class="container nav-content">
            <a href="/" class="logo">DOKAN.</a>
            <div class="nav-links">
                <a href="#">New Arrivals</a>
                <a href="#">Collections</a>
                <a href="#">Categories</a>
                <a href="#">Sale</a>
            </div>
            <div class="nav-links">
                <a href="#"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></a>
                <a href="#"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer style="background: #0f172a; color: white; padding: 5rem 0; margin-top: 5rem;">
        <div class="container" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">
            <div>
                <h2 style="margin-bottom: 1.5rem;">DOKAN.</h2>
                <p style="color: #94a3b8;">Elevating your shopping experience with curated luxury and seamless service.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1.5rem;">Shop</h4>
                <ul style="list-style: none; color: #94a3b8; line-height: 2;">
                    <li>Women</li>
                    <li>Men</li>
                    <li>Accessories</li>
                    <li>Sales</li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 1.5rem;">Support</h4>
                <ul style="list-style: none; color: #94a3b8; line-height: 2;">
                    <li>Shipping</li>
                    <li>Returns</li>
                    <li>Privacy Policy</li>
                    <li>FAQ</li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 1.5rem;">Newsletter</h4>
                <p style="color: #94a3b8; margin-bottom: 1rem;">Join for exclusive early access.</p>
                <input type="text" placeholder="Email address" style="width: 100%; padding: 0.75rem; border-radius: 5px; border: none; background: #1e293b; color: white;">
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
