<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - BookStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: '#C9A227',
                        'gold-light': '#E8D5A3',
                        'gold-dark': '#8B7020',
                        navy: '#0D1B2A',
                        cream: '#FDFBF7',
                        'warm-gray': '#6B6B6B',
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        elegant: ['Cormorant Garamond', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'premium': '0 25px 50px -12px rgba(0, 0, 0, 0.15)',
                        'soft': '0 4px 20px rgba(0, 0, 0, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        
        :root {
            --bg-primary: #FDFBF7;
            --bg-secondary: #ffffff;
            --bg-navy: #0D1B2A;
            --text-primary: #1a1a1a;
            --text-secondary: #6B6B6B;
            --border-color: #E8D5A3;
        }
        
        .dark {
            --bg-primary: #0f0f0f;
            --bg-secondary: #1a1a1a;
            --bg-navy: #050505;
            --text-primary: #e5e5e5;
            --text-secondary: #9ca3af;
            --border-color: #2a2a2a;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .bg-theme { background-color: var(--bg-primary); }
        .bg-theme-secondary { background-color: var(--bg-secondary); }
        .bg-navy-theme { background-color: var(--bg-navy); }
        .text-theme { color: var(--text-primary); }
        .text-theme-secondary { color: var(--text-secondary); }
        .border-theme { border-color: var(--border-color); }
        
        .card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A227, #E8D5A3, #C9A227);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .card:hover::before {
            opacity: 1;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(201, 162, 39, 0.15);
            border-color: #C9A227;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
            color: white;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(201, 162, 39, 0.3);
            text-transform: uppercase;
            font-size: 13px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #8B7020 0%, #C9A227 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201, 162, 39, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: #C9A227;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            border: 2px solid #C9A227;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 13px;
        }
        
        .btn-secondary:hover {
            background: #C9A227;
            color: white;
            transform: translateY(-2px);
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .subtitle {
            font-family: 'Cormorant Garamond', serif;
            color: #C9A227;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 13px;
        }
        
        .price {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            color: #C9A227;
            font-size: 1.5rem;
        }
        
        .gold-text {
            background: linear-gradient(135deg, #C9A227 0%, #E8D5A3 50%, #C9A227 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gold-border {
            border: 1px solid #E8D5A3;
        }
        
        .badge {
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .nav-link {
            position: relative;
            color: #9ca3af;
            font-weight: 500;
            padding: 8px 0;
            transition: all 0.3s ease;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: linear-gradient(180deg, #C9A227, #E8D5A3);
            border-radius: 2px;
            transition: height 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #C9A227;
            padding-left: 12px;
        }
        
        .nav-link:hover::before, .nav-link.active::before {
            height: 100%;
        }
        
        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .table-header {
            background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%);
        }
        
        .dark .table-header {
            background: linear-gradient(135deg, rgba(201, 162, 39, 0.15) 0%, rgba(201, 162, 39, 0.05) 100%);
        }
        
        .table-row:hover {
            background: rgba(201, 162, 39, 0.03);
        }
        
        .dark .table-row:hover {
            background: rgba(201, 162, 39, 0.08);
        }
        
        /* Dark Mode Toggle Button */
        .theme-toggle {
            position: relative;
            width: 52px;
            height: 28px;
            background: var(--border-color);
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            padding: 0;
        }
        
        .theme-toggle::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 22px;
            height: 22px;
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
            border-radius: 50%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .dark .theme-toggle {
            background: rgba(201, 162, 39, 0.3);
        }
        
        .dark .theme-toggle::before {
            left: 27px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }
        
        .theme-toggle .sun-icon,
        .theme-toggle .moon-icon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            transition: all 0.3s ease;
        }
        
        .theme-toggle .sun-icon {
            left: 8px;
            color: var(--text-secondary);
        }
        
        .theme-toggle .moon-icon {
            right: 8px;
            color: #fbbf24;
            opacity: 0;
        }
        
        .dark .theme-toggle .sun-icon {
            opacity: 0;
        }
        
        .dark .theme-toggle .moon-icon {
            opacity: 1;
        }
        
        /* Admin sidebar dark mode */
        .admin-sidebar {
            background: linear-gradient(180deg, #0D1B2A 0%, #1a3a5c 100%);
        }
        
        .dark .admin-sidebar {
            background: linear-gradient(180deg, #0a0a0a 0%, #1a1a1a 100%);
        }
    </style>
</head>
<body class="font-sans">
    <div class="flex h-screen">
        <aside class="admin-sidebar w-72 text-white flex-shrink-0 flex flex-col">
            <div class="p-8 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center shadow-lg">
                        <i class="fas fa-book-open text-white text-lg"></i>
                    </div>
                    <div>
                        <span class="text-xl font-serif font-bold tracking-wide">BookStore</span>
                        <p class="text-xs text-gold/70">Admin Panel</p>
                    </div>
                </a>
            </div>
            <nav class="flex-1 py-6">
                <div class="px-5 mb-6">
                    <p class="subtitle text-xs tracking-widest text-white/40 uppercase mb-4">Main</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5 text-gold"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.slider.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.slider.*') ? 'active' : '' }}">
                    <i class="fas fa-images w-5 text-gold"></i>
                    <span>Hero Slider</span>
                </a>
                <a href="{{ route('admin.books.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                    <i class="fas fa-book w-5 text-gold"></i>
                    <span>Books</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-folder w-5 text-gold"></i>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.authors.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.authors.*') ? 'active' : '' }}">
                    <i class="fas fa-pen-fancy w-5 text-gold"></i>
                    <span>Authors</span>
                </a>
                <a href="{{ route('admin.packs.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.packs.*') ? 'active' : '' }}">
                    <i class="fas fa-boxes-stacked w-5 text-gold"></i>
                    <span>Packs</span>
                </a>
                <a href="{{ route('admin.pick-your-pack-configs.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.pick-your-pack-configs.*') ? 'active' : '' }}">
                    <i class="fas fa-hand-holding-heart w-5 text-gold"></i>
                    <span>Build Your Pack</span>
                </a>
                
                <div class="px-5 my-6">
                    <p class="subtitle text-xs tracking-widest text-white/40 uppercase mb-4">Commerce</p>
                </div>
                
                <a href="{{ route('admin.orders.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag w-5 text-gold"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.coupons.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <i class="fas fa-tag w-5 text-gold"></i>
                    <span>Coupons</span>
                </a>
                
                <div class="px-5 my-6">
                    <p class="subtitle text-xs tracking-widest text-white/40 uppercase mb-4">Community</p>
                </div>
                
                <a href="{{ route('admin.reviews.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="fas fa-star w-5 text-gold"></i>
                    <span>Reviews</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link flex items-center gap-4 px-8 py-4 transition {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users w-5 text-gold"></i>
                    <span>Users</span>
                </a>
            </nav>
            <div class="p-6 border-t border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-white/50 hover:text-gold transition">
                    <i class="fas fa-external-link-alt"></i>
                    <span class="text-sm">View Website</span>
                </a>
            </div>
        </aside>
        
        <main class="flex-1 overflow-y-auto bg-theme">
            <header class="bg-theme-secondary px-10 py-6 flex justify-between items-center border-b border-theme">
                <h1 class="section-title text-2xl">@yield('header', 'Dashboard')</h1>
                <div class="flex items-center gap-4">
                    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">
                        <i class="fas fa-sun sun-icon"></i>
                        <i class="fas fa-moon moon-icon"></i>
                    </button>
                    <button class="p-3 rounded-xl hover:bg-theme transition relative">
                        <i class="fas fa-bell text-theme-secondary"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full" style="background: #C9A227;"></span>
                    </button>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        A
                    </div>
                    <div>
                        <p class="font-semibold text-theme">Admin</p>
                        <p class="text-xs text-theme-secondary">Administrator</p>
                    </div>
                </div>
            </header>
            
            <div class="p-10">
                @if(session('success'))
                    <div class="rounded-2xl p-5 mb-8 flex items-center gap-3 dark:bg-green-900/30 bg-green-100 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300">
                        <i class="fas fa-check-circle text-xl"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="rounded-2xl p-5 mb-8 flex items-center gap-3 dark:bg-red-900/30 bg-red-100 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300">
                        <i class="fas fa-exclamation-circle text-xl"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>
    
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;
        
        // Check for saved theme preference
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        }
        
        themeToggle.addEventListener('click', function() {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>
    @stack('scripts')
</body>
</html>
