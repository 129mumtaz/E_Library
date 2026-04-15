<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Scuba - Premium E-Library')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('css')
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container flex items-center justify-between">
            <a href="{{ route('home') }}" class="nav-brand">SCUBA Library</a>
            
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('books.index') }}" class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">Catalog</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.*') ? 'active' : '' }}">Dashboard</a>
                    @endif
                @endauth
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="menu-toggle" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="auth-buttons">
                <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
                    <i class="fa-solid fa-moon" id="theme-icon"></i>
                </button>
                
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @else
                    <div class="dropdown">
                        <button class="dropdown-toggle">
                            <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=3b82f6&color=fff' }}" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%;">
                            {{ explode(' ', auth()->user()->name)[0] }}
                            <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                        </button>
                        <div class="dropdown-menu">
                            <div style="padding: 10px 16px; margin-bottom: 5px;">
                                <strong style="display: block; font-size: 15px;">{{ auth()->user()->name }}</strong>
                                <small style="color: #94a3b8; font-size: 12px;">{{ auth()->user()->email }}</small>
                            </div>
                            <div class="dropdown-divider"></div>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                    <i class="fa-solid fa-chart-pie" style="width: 20px;"></i> Admin Dashboard
                                </a>
                                <a href="{{ route('admin.books.index') }}" class="dropdown-item">
                                    <i class="fa-solid fa-book" style="width: 20px;"></i> Manage Books
                                </a>
                                <a href="{{ route('admin.categories.index') }}" class="dropdown-item">
                                    <i class="fa-solid fa-tags" style="width: 20px;"></i> Manage Categories
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif
                            <a href="{{ route('user.dashboard') }}" class="dropdown-item">
                                <i class="fa-solid fa-chart-line" style="width: 20px;"></i> Dashboard
                            </a>
                            <a href="{{ route('user.profile') }}" class="dropdown-item">
                                <i class="fa-solid fa-user" style="width: 20px;"></i> Profile Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer; color: var(--danger-color);">
                                    <i class="fa-solid fa-arrow-right-from-bracket" style="width: 20px;"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" style="display: block;">
                <div style="font-weight: 700; margin-bottom: 5px;"><i class="fa-solid fa-triangle-exclamation"></i> Please fix the following errors:</div>
                <ul style="margin-left: 20px; font-size: 14px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="container text-center mt-4 mb-4" style="color: #64748b; font-size: 14px; padding-top: 40px;">
        &copy; {{ date('Y') }} SCUBA Library. All rights reserved.
    </footer>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-menu-backdrop" id="menu-backdrop"></div>
    <div class="mobile-menu-overlay" id="mobile-menu">
        <div class="mobile-menu-header">
            <span class="nav-brand">SCUBA Library</span>
            <button class="mobile-menu-close" id="menu-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="mobile-menu-links">
            <a href="{{ route('home') }}" class="mobile-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="{{ route('books.index') }}" class="mobile-menu-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open"></i> Catalog
            </a>
            <div class="dropdown-divider" style="margin: 20px 0; opacity: 0.1;"></div>
            @guest
                <a href="{{ route('login') }}" class="mobile-menu-item"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                <a href="{{ route('register') }}" class="mobile-menu-item"><i class="fa-solid fa-user-plus"></i> Register</a>
            @else
                <div class="mobile-user-info">
                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=3b82f6&color=fff' }}" alt="Avatar">
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                </div>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mobile-menu-item"><i class="fa-solid fa-chart-pie"></i> Admin Dashboard</a>
                @endif
                <a href="{{ route('user.dashboard') }}" class="mobile-menu-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="mobile-menu-item" style="color: var(--danger-color); background: none; border: none; width: 100%; text-align: left;"><i class="fa-solid fa-power-off"></i> Logout</button>
                </form>
            @endguest
        </div>
    </div>

    <!-- Theme Toggle Script & Interactivity -->
    <script>
        const htmlEl = document.documentElement;
        const themeIcon = document.getElementById('theme-icon');
        
        if(localStorage.getItem('theme') === 'light') {
            htmlEl.setAttribute('data-theme', 'light');
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        }

        function toggleTheme() {
            if(htmlEl.getAttribute('data-theme') === 'dark') {
                htmlEl.setAttribute('data-theme', 'light');
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                localStorage.setItem('theme', 'light');
            } else {
                htmlEl.setAttribute('data-theme', 'dark');
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                localStorage.setItem('theme', 'dark');
            }
        }

        // Portal & Dropdown Logic
        const dropdownPortals = document.querySelectorAll('.dropdown');
        
        dropdownPortals.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            const menu = dropdown.querySelector('.dropdown-menu');
            
            if (!toggle || !menu) return;

            // Move menu to body to escape clipping
            document.body.appendChild(menu);

            function updateDropdownPosition() {
                if (!dropdown.classList.contains('open')) return;
                const rect = toggle.getBoundingClientRect();
                menu.style.top = `${rect.bottom + 10}px`;
                menu.style.right = `${window.innerWidth - rect.right}px`;
            }

            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // Close others
                dropdownPortals.forEach(d => {
                    if (d !== dropdown) d.classList.remove('open');
                });
                
                const isOpen = dropdown.classList.toggle('open');
                menu.classList.toggle('open'); // Toggle open on the menu itself
                if (isOpen) updateDropdownPosition();
            });

            // Close on outside click
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target) && !menu.contains(e.target)) {
                    dropdown.classList.remove('open');
                    menu.classList.remove('open'); // Close the menu too
                }
            });

            window.addEventListener('scroll', updateDropdownPosition, true);
            window.addEventListener('resize', updateDropdownPosition);
        });

        // Mobile Menu Logic
        const menuToggle = document.getElementById('menu-toggle');
        const menuClose = document.getElementById('menu-close');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuBackdrop = document.getElementById('menu-backdrop');
        const body = document.body;

        function openMenu() {
            mobileMenu.classList.add('open');
            menuBackdrop.classList.add('active');
            body.style.overflow = 'hidden';
        }

        function closeMenu() {
            mobileMenu.classList.remove('open');
            menuBackdrop.classList.remove('active');
            body.style.overflow = '';
        }

        menuToggle.addEventListener('click', openMenu);
        menuClose.addEventListener('click', closeMenu);
        menuBackdrop.addEventListener('click', closeMenu);

        // Live Search Autocomplete UI Logic
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    // Subtle interaction logic can be added here if needed
                });
            }
        });
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !form.dataset.processing) {
                form.dataset.processing = true;
                const originalText = btn.innerHTML;
                btn.classList.add('loading');
                btn.innerHTML = `<span class="btn-text">${originalText}</span>`;
            }
        });

        // --- INTERACTION DEBUGGER (Run this in console if issues persist) ---
        window.debugNavbar = function() {
            const btn = document.querySelector('.dropdown-toggle');
            if (!btn) return console.log("Button not found");
            const rect = btn.getBoundingClientRect();
            const center_x = rect.left + rect.width / 2;
            const center_y = rect.top + rect.height / 2;
            const blocker = document.elementFromPoint(center_x, center_y);
            console.log("%c--- NAVBAR INTERACTION DEBUG ---", "color: #6366f1; font-weight: bold; font-size: 14px;");
            console.log("Target Button:", btn);
            console.log("Element at button position:", blocker);
            if (blocker !== btn && !btn.contains(blocker)) {
                console.warn("BLOCKER DETECTED! Use the element above and check its CSS (pointer-events/z-index).");
                blocker.style.outline = "2px dashed red";
                blocker.style.backgroundColor = "rgba(255, 0, 0, 0.1)";
            } else {
                console.log("No blocking overlay detected. The button is physically reachable.");
            }
        };
    </script>

    <style>
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            right: -100%;
            width: 85%;
            max-width: 400px;
            height: 100vh;
            background: #0f172a;
            z-index: 99999;
            padding: 30px;
            box-shadow: -10px 0 50px rgba(0, 0, 0, 0.5);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            visibility: hidden;
            pointer-events: none;
        }

        .mobile-menu-overlay.open {
            right: 0;
            visibility: visible;
            pointer-events: auto;
        }
    </style>

    @yield('scripts')
</body>
</html>
