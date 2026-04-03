<!DOCTYPE html>
<html lang="{{ $locale ?? 'en' }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BookStore - Premium Books')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        'navy': '#0D1B2A',
                        'cream': '#FDFBF7',
                        'warm-gray': '#6B6B6B',
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        elegant: ['Cormorant Garamond', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'premium': '0 25px 50px -12px rgba(0, 0, 0, 0.15)',
                        'elegant': '0 10px 40px -10px rgba(201, 162, 39, 0.2)',
                        'soft': '0 4px 20px rgba(0, 0, 0, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        
        :root {
            --bg-primary: #FAFAFA;
            --bg-secondary: #FFFFFF;
            --bg-cream: #FDFBF7;
            --bg-navy: #0D1B2A;
            --text-primary: #1a1a1a;
            --text-secondary: #6B6B6B;
            --border-color: #E8D5A3;
            --border-light: #F5F0E6;
        }
        
        .dark {
            --bg-primary: #0a0a0a;
            --bg-secondary: #141414;
            --bg-cream: #1a1a18;
            --bg-navy: #050505;
            --text-primary: #f5f5f5;
            --text-secondary: #a1a1a1;
            --border-color: #2a2a2a;
            --border-light: #222222;
        }
        
        body {
            font-family: {{ $locale == 'ar' ? "'Noto Kufi Arabic', sans-serif" : "'Inter', sans-serif" }};
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: background-color 0.4s ease, color 0.4s ease;
            letter-spacing: 0.01em;
            line-height: 1.7;
        }
        
        .bg-theme { background-color: var(--bg-primary); }
        .bg-theme-secondary { background-color: var(--bg-secondary); }
        .bg-cream { background-color: var(--bg-cream); }
        .bg-navy-theme { background-color: var(--bg-navy); }
        .text-theme { color: var(--text-primary); }
        .text-theme-secondary { color: var(--text-secondary); }
        .border-theme { border-color: var(--border-color); }
        .border-light { border-color: var(--border-light); }
        
        /* Elegant Card Design */
        .card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #C9A227, transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .card:hover::before {
            opacity: 1;
        }
        
        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px -15px rgba(201, 162, 39, 0.25);
            border-color: #C9A227;
        }
        
        /* Premium Typography */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }
        
        .subtitle {
            font-family: 'Cormorant Garamond', serif;
            color: #C9A227;
            font-weight: 500;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-size: 12px;
        }
        
        .elegant-title {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            font-style: italic;
        }
        
        /* Elegant Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #C9A227 0%, #A8871F 50%, #8B7020 100%);
            color: white;
            padding: 16px 40px;
            border-radius: 60px;
            font-weight: 500;
            letter-spacing: 1.5px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(201, 162, 39, 0.3);
            text-transform: uppercase;
            font-size: 11px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(201, 162, 39, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: #C9A227;
            padding: 16px 40px;
            border-radius: 60px;
            font-weight: 500;
            letter-spacing: 1.5px;
            border: 1.5px solid #C9A227;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            font-size: 11px;
        }
        
        .btn-secondary:hover {
            background: #C9A227;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(201, 162, 39, 0.3);
        }
        
        /* Premium Badge */
        .badge {
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        .badge-new {
            background: linear-gradient(135deg, #0D1B2A 0%, #1a3a5c 100%);
            color: #C9A227;
        }
        
        .badge-sale {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }
        
        /* Price Styling */
        .price {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            color: #C9A227;
            font-size: 1.6rem;
            letter-spacing: -0.02em;
        }
        
        .strike-price {
            font-family: 'Cormorant Garamond', serif;
            color: var(--text-secondary);
            text-decoration: line-through;
            font-size: 1.1rem;
        }
        
        /* Elegant Navigation */
        .nav-link {
            position: relative;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 8px 0;
            transition: color 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 1.5px;
            background: linear-gradient(90deg, #C9A227, #E8D5A3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link:hover {
            color: #C9A227;
        }
        
        /* Elegant Search */
        .search-input {
            background: var(--bg-secondary);
            border: 1px solid var(--border-light);
            border-radius: 60px;
            padding: 14px 24px 14px 52px;
            transition: all 0.4s ease;
            width: 280px;
            color: var(--text-primary);
            font-size: 13px;
        }
        
        .search-input::placeholder {
            color: var(--text-secondary);
        }
        
        .search-input:focus {
            outline: none;
            border-color: #C9A227;
            box-shadow: 0 0 0 4px rgba(201, 162, 39, 0.1);
        }
        
        /* Elegant Divider */
        .divider {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, #C9A227, #E8D5A3);
            border-radius: 2px;
        }
        
        .divider-center {
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Premium Feature Card */
        .feature-card {
            background: var(--bg-secondary);
            border-radius: 24px;
            padding: 32px;
            border: 1px solid var(--border-light);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
        }
        
        .feature-card:hover {
            border-color: #C9A227;
            transform: translateY(-8px);
            box-shadow: 0 20px 50px -20px rgba(201, 162, 39, 0.2);
        }
        
        .feature-icon {
            width: 72px;
            height: 72px;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
        }
        
        .feature-card:hover .feature-icon i {
            color: white;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-in {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        
        /* Elegant Gold Text */
        .gold-text {
            background: linear-gradient(135deg, #C9A227 0%, #E8D5A3 25%, #C9A227 50%, #E8D5A3 75%, #C9A227 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gold-shine 3s linear infinite;
        }
        
        @keyframes gold-shine {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        
        /* Dark Mode Toggle - Elegant */
        .theme-toggle {
            position: relative;
            width: 56px;
            height: 30px;
            background: var(--border-light);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.4s ease;
            border: none;
            padding: 0;
        }
        
        .theme-toggle::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);
            border-radius: 50%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        .dark .theme-toggle {
            background: rgba(201, 162, 39, 0.3);
        }
        
        .dark .theme-toggle::before {
            left: 29px;
        }
        
        /* Premium Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #C9A227, #8B7020);
            border-radius: 4px;
        }
        
        /* Elegant Footer */
        .footer-heading {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            font-size: 18px;
            letter-spacing: 0.02em;
        }
        
        .footer-link {
            color: rgba(255,255,255,0.6);
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .footer-link:hover {
            color: #C9A227;
            padding-left: 8px;
        }
        
        /* Logo Styling */
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            letter-spacing: -0.02em;
        }
        
        .logo-subtitle {
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 10px;
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            background: var(--bg-secondary);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            box-shadow: 0 20px 50px -20px rgba(0, 0, 0, 0.15);
        }
        
        .dropdown-item {
            padding: 12px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Elegant Header -->
    <header class="sticky top-0 z-50 transition-all duration-500" style="background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(20px); border-bottom: 1px solid var(--border-light);">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex items-center justify-between h-24">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold via-gold-dark to-gold flex items-center justify-center shadow-lg transition-all duration-300 group-hover:shadow-xl group-hover:scale-105">
                        <i class="fas fa-crown text-white text-xl"></i>
                    </div>
                    <div>
                        <span class="logo-text text-2xl text-theme">BookStore</span>
                        <p class="logo-subtitle text-gold">Premium Books</p>
                    </div>
                </a>
                
                <!-- Navigation -->
                <nav class="hidden lg:flex items-center gap-10">
                    <a href="{{ route('home') }}" class="nav-link">{{ __('messages.home') }}</a>
                    <a href="{{ route('books.index') }}" class="nav-link">{{ __('messages.shop') }}</a>
                    <a href="{{ route('pick-your-pack.index') }}" class="nav-link" style="color: #C9A227;">
                        <i class="fas fa-gift {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.build_your_pack') }}
                    </a>
                    <a href="{{ route('packs.index') }}" class="nav-link">{{ __('messages.collections') }}</a>
                    <a href="{{ route('authors.index') }}" class="nav-link">{{ __('messages.authors') }}</a>
                    <div class="relative group">
                        <a href="#" class="nav-link flex items-center gap-1">
                            More
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300 group-hover:rotate-180"></i>
                        </a>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-500 z-50">
                            <div class="dropdown-menu p-4 min-w-[220px]">
                                @foreach(\App\Models\Category::active()->take(6)->get() as $category)
                                    <a href="{{ route('categories.show', $category->slug) }}" class="dropdown-item flex items-center gap-3 text-theme-secondary hover:text-gold">
                                        <i class="fas fa-bookmark text-gold text-sm"></i>
                                        {{ $category->localizedName }}
                                    </a>
                                @endforeach
                                <div class="border-t border-gold/20 my-2 pt-2">
                                    <a href="{{ route('about') }}" class="dropdown-item flex items-center gap-3 text-theme-secondary hover:text-gold">
                                        <i class="fas fa-info-circle text-gold text-sm"></i>
                                        About Us
                                    </a>
                                    <a href="{{ route('contact') }}" class="dropdown-item flex items-center gap-3 text-theme-secondary hover:text-gold">
                                        <i class="fas fa-envelope text-gold text-sm"></i>
                                        Contact
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
                
                <!-- Right Section -->
                <div class="flex items-center gap-6">
                    <!-- Search -->
                    <div class="relative hidden xl:block">
                        <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-theme-secondary text-sm"></i>
                        <form action="{{ route('search') }}" method="GET">
                            <input type="text" name="search" placeholder="{{ __('messages.search_placeholder') }}" class="search-input">
                        </form>
                    </div>
                    
                    <!-- Language Switcher -->
                    <div class="relative group">
                        <button class="flex items-center gap-2 px-4 py-2 rounded-full border border-gold/30 hover:border-gold transition-colors text-sm">
                            <i class="fas fa-globe text-gold"></i>
                            <span class="hidden md:inline">
                                @if($locale == 'ar') العربية
                                @elseif($locale == 'fr') FR
                                @elseif($locale == 'es') ES
                                @else EN
                                @endif
                            </span>
                        </button>
                        <div class="absolute top-full right-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <div class="dropdown-menu p-2 min-w-[140px]">
                                <form action="{{ route('language.switch', 'en') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left {{ $locale == 'en' ? 'text-gold font-semibold' : 'text-theme-secondary hover:text-gold' }}">
                                        🇺🇸 English
                                    </button>
                                </form>
                                <form action="{{ route('language.switch', 'ar') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left {{ $locale == 'ar' ? 'text-gold font-semibold' : 'text-theme-secondary hover:text-gold' }}">
                                        🇸🇦 العربية
                                    </button>
                                </form>
                                <form action="{{ route('language.switch', 'fr') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left {{ $locale == 'fr' ? 'text-gold font-semibold' : 'text-theme-secondary hover:text-gold' }}">
                                        🇫🇷 Français
                                    </button>
                                </form>
                                <form action="{{ route('language.switch', 'es') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left {{ $locale == 'es' ? 'text-gold font-semibold' : 'text-theme-secondary hover:text-gold' }}">
                                        🇪🇸 Español
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode"></button>
                    
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative group">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 hover:bg-gold/10">
                            <i class="fas fa-shopping-bag text-lg text-theme group-hover:text-gold transition-colors"></i>
                        </div>
                        <span id="cart-count" class="absolute -top-1 {{ $direction == 'rtl' ? '-left-1' : '-right-1' }} w-6 h-6 bg-gradient-to-br from-gold to-gold-dark text-white text-xs rounded-full flex items-center justify-center font-semibold shadow-lg">{{ session('cart') ? count(session('cart')) : 0 }}</span>
                    </a>
                    
                    <!-- Admin Link -->
                    <a href="{{ route('admin.dashboard') }}" class="hidden md:flex items-center gap-2 px-6 py-3 rounded-full border-2 border-gold/40 hover:border-gold hover:bg-gradient-to-r hover:from-gold hover:to-gold-dark hover:text-white transition-all duration-300 text-sm font-semibold text-gold">
                        <i class="fas fa-crown"></i>
                        <span>Admin</span>
                    </a>
                    
                    <!-- Mobile Menu -->
                    <button class="lg:hidden w-12 h-12 rounded-full flex items-center justify-center hover:bg-gold/10 transition-colors" id="mobile-menu-btn">
                        <i class="fas fa-bars text-lg text-theme"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div class="lg:hidden hidden" id="mobile-menu" style="background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); border-top: 1px solid var(--border-light);">
            <div class="max-w-7xl mx-auto px-6 py-8 space-y-4">
                <form action="{{ route('search') }}" method="GET" class="relative">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-theme-secondary"></i>
                    <input type="text" name="search" placeholder="Search books..." class="w-full pl-14 pr-6 py-4 bg-theme border border-gold/20 rounded-full focus:outline-none focus:border-gold text-theme">
                </form>
                <a href="{{ route('home') }}" class="block py-4 text-lg font-medium text-theme border-b border-theme/10">Home</a>
                <a href="{{ route('books.index') }}" class="block py-4 text-lg font-medium text-theme border-b border-theme/10">Shop</a>
                <a href="{{ route('pick-your-pack.index') }}" class="block py-4 text-lg font-medium text-gold border-b border-theme/10">Build Your Pack</a>
                <a href="{{ route('packs.index') }}" class="block py-4 text-lg font-medium text-theme border-b border-theme/10">Collections</a>
                <a href="{{ route('authors.index') }}" class="block py-4 text-lg font-medium text-theme border-b border-theme/10">Authors</a>
                <a href="{{ route('about') }}" class="block py-4 text-lg font-medium text-theme border-b border-theme/10">About Us</a>
                <a href="{{ route('contact') }}" class="block py-4 text-lg font-medium text-theme">Contact</a>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Elegant Footer -->
    <footer class="relative overflow-hidden" style="background: linear-gradient(180deg, #0D1B2A 0%, #050A12 100%);">
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-8 py-24">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-20">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center shadow-lg">
                            <i class="fas fa-crown text-white text-xl"></i>
                        </div>
                        <div>
                            <span class="logo-text text-2xl text-white">BookStore</span>
                            <p class="logo-subtitle text-gold/70">Premium Books</p>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-8 text-sm">Your destination for exceptional literature. Discover timeless classics and contemporary masterpieces.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-11 h-11 rounded-xl bg-white/5 flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-11 h-11 rounded-xl bg-white/5 flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-11 h-11 rounded-xl bg-white/5 flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-11 h-11 rounded-xl bg-white/5 flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="footer-heading text-white mb-8 flex items-center gap-3">
                        <div class="w-8 h-0.5 bg-gradient-to-r from-gold to-transparent rounded"></div>
                        {{ __('messages.quick_links') }}
                    </h4>
                    <ul class="space-y-4">
                        <li><a href="{{ route('home') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.home') }}</a></li>
                        <li><a href="{{ route('books.index') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.shop') }}</a></li>
                        <li><a href="{{ route('pick-your-pack.index') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.build_your_pack') }}</a></li>
                        <li><a href="{{ route('authors.index') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.authors') }}</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.about') }}</a></li>
                    </ul>
                </div>
                
                <!-- Support -->
                <div>
                    <h4 class="footer-heading text-white mb-8 flex items-center gap-3">
                        <div class="w-8 h-0.5 bg-gradient-to-r from-gold to-transparent rounded"></div>
                        {{ __('messages.support') }}
                    </h4>
                    <ul class="space-y-4">
                        <li><a href="{{ route('contact') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.contact') }}</a></li>
                        <li><a href="#" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> FAQ</a></li>
                        <li><a href="#" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.shipping') }}</a></li>
                        <li><a href="{{ route('terms') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.terms_of_service') }}</a></li>
                        <li><a href="{{ route('privacy') }}" class="footer-link flex items-center gap-2"><i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-gold/50"></i> {{ __('messages.privacy_policy') }}</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="footer-heading text-white mb-8 flex items-center gap-3">
                        <div class="w-8 h-0.5 bg-gradient-to-r from-gold to-transparent rounded"></div>
                        {{ __('messages.newsletter') }}
                    </h4>
                    <p class="text-gray-400 mb-6 text-sm">{{ __('messages.newsletter_text') }}</p>
                    <form class="space-y-4">
                        <input type="email" placeholder="{{ __('messages.your_email') }}" class="w-full px-6 py-4 bg-white/5 border border-white/10 rounded-xl focus:outline-none focus:border-gold text-white placeholder-gray-500 text-sm">
                        <button type="submit" class="w-full btn-primary rounded-xl">
                            {{ __('messages.subscribe') }} <i class="fas fa-paper-plane {{ $direction == 'rtl' ? 'mr-2' : 'ml-2' }}"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="pt-10 border-t border-white/10">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex flex-col md:flex-row items-center gap-4">
                        <p class="text-gray-500 text-sm">© {{ date('Y') }} BookStore. Crafted with <i class="fas fa-heart text-gold"></i></p>
                        <div class="flex items-center gap-4 text-sm">
                            <a href="{{ route('terms') }}" class="text-gray-500 hover:text-gold transition">{{ __('messages.terms_of_service') }}</a>
                            <span class="text-gray-600">|</span>
                            <a href="{{ route('privacy') }}" class="text-gray-500 hover:text-gold transition">{{ __('messages.privacy_policy') }}</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <span class="text-sm text-gray-500">Secure Payment</span>
                        <div class="flex items-center gap-4 opacity-60">
                            <i class="fab fa-cc-visa text-3xl"></i>
                            <i class="fab fa-cc-mastercard text-3xl"></i>
                            <i class="fab fa-cc-paypal text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.0/color-thief.umd.js"></script>
    <script>
        $(document).ready(function() {
            // Dark Mode Toggle
            const themeToggle = document.getElementById('theme-toggle');
            const html = document.documentElement;
            
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                html.classList.add('dark');
            }
            
            themeToggle.addEventListener('click', function() {
                html.classList.toggle('dark');
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            });
            
            // Mobile menu
            $('#mobile-menu-btn').click(function() {
                $('#mobile-menu').toggleClass('hidden');
            });
            
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });
            
            // Dynamic book colors
            function rgbToHex(r, g, b) {
                return '#' + [r, g, b].map(x => {
                    const hex = x.toString(16);
                    return hex.length === 1 ? '0' + hex : hex;
                }).join('');
            }
            
            function adjustColor(hex, percent) {
                const num = parseInt(hex.slice(1), 16);
                const r = Math.min(255, Math.max(0, (num >> 16) + percent));
                const g = Math.min(255, Math.max(0, ((num >> 8) & 0x00FF) + percent));
                const b = Math.min(255, Math.max(0, (num & 0x0000FF) + percent));
                return rgbToHex(r, g, b);
            }
            
            const colorThief = new ColorThief();
            
            document.querySelectorAll('.book-card-cover').forEach(function(img) {
                if (img.complete) applyDynamicColor(img);
                else img.addEventListener('load', function() { applyDynamicColor(img); });
            });
            
            function applyDynamicColor(img) {
                const card = img.closest('.book-card');
                if (!card || card.dataset.colorApplied) return;
                try {
                    const dominantColor = colorThief.getColor(img);
                    const hex = rgbToHex(dominantColor[0], dominantColor[1], dominantColor[2]);
                    const lighterHex = adjustColor(hex, 40);
                    const darkerHex = adjustColor(hex, -20);
                    card.style.background = `linear-gradient(145deg, ${lighterHex}22 0%, ${hex}11 50%, ${darkerHex}08 100%)`;
                    const overlay = card.querySelector('.book-card-accent');
                    if (overlay) overlay.style.background = `linear-gradient(135deg, ${hex} 0%, ${lighterHex} 100%)`;
                    card.dataset.colorApplied = 'true';
                } catch (e) {}
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
