<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokan | Dark Edition Management</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>
    <div class="ambient-glow" style="top: -100px; right: -100px;"></div>
    <div class="ambient-glow" style="bottom: -100px; left: -100px; filter: hue-rotate(45deg);"></div>

    @include('admin.partials.sidebar')

    <div class="sidebar-overlay" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <main class="wrapper" id="main-wrapper">
        @include('admin.partials.header')

        @yield('content')

        @include('admin.partials.footer')
    </main>

    <script>
        // Theme Initialization
        const savedTheme = localStorage.getItem('dokan_theme') || 'dark';
        document.body.className = `theme-${savedTheme}`;

        function setTheme(themeName) {
            document.body.className = `theme-${themeName}`;
            localStorage.setItem('dokan_theme', themeName);
            
            if (typeof renderChart === 'function') {
                renderChart();
            }
        }

        // Sidebar Toggle Logic
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const wrapper = document.getElementById('main-wrapper');
            const icon = document.getElementById('toggle-icon');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (window.innerWidth <= 1024) {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                
                if(sidebar.classList.contains('active')) {
                    icon.classList.replace('fa-bars-staggered', 'fa-xmark');
                } else {
                    icon.classList.replace('fa-xmark', 'fa-bars-staggered');
                }
            } else {
                sidebar.classList.toggle('minimized');
                wrapper.classList.toggle('full');
                
                if(sidebar.classList.contains('minimized')) {
                    icon.classList.replace('fa-bars-staggered', 'fa-indent');
                } else {
                    icon.classList.replace('fa-indent', 'fa-bars-staggered');
                }
            }
        }

        function closeSidebarOnMobile() {
            if (window.innerWidth <= 1024) {
                toggleSidebar();
            }
        }

        // Dropdown Logics
        function toggleProfileDropdown(event) {
            event.stopPropagation();
            document.getElementById('theme-dropdown').style.display = 'none';
            const dropdown = document.getElementById('profile-dropdown');
            const isVisible = dropdown.style.display === 'block';
            dropdown.style.display = isVisible ? 'none' : 'block';
        }

        function toggleThemeDropdown(event) {
            event.stopPropagation();
            document.getElementById('profile-dropdown').style.display = 'none';
            const dropdown = document.getElementById('theme-dropdown');
            const isVisible = dropdown.style.display === 'block';
            dropdown.style.display = isVisible ? 'none' : 'block';
        }

        window.addEventListener('click', () => {
            const dropdown = document.getElementById('profile-dropdown');
            const themeDropdown = document.getElementById('theme-dropdown');
            if (dropdown) dropdown.style.display = 'none';
            if (themeDropdown) themeDropdown.style.display = 'none';
        });
    </script>
    @yield('scripts')
</body>
</html>
