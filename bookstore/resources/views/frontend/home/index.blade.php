@extends('frontend.layouts.app')

@section('title', 'BookStore')

@push('styles')
<style>
    .hero-slider {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #C9A227 0%, #E8D5A3 50%, #C9A227 100%);
        min-height: 600px;
    }
    
    .hero-slider::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23000' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        z-index: 1;
    }
    
    .slide {
        display: none;
        animation: fadeIn 0.5s ease-in-out;
    }
    
    .slide.active {
        display: block;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .book-shadow {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3), 0 0 40px rgba(255, 255, 255, 0.3);
    }
    
    .slider-dots .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(13, 27, 42, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .slider-dots .dot.active {
        background: #0D1B2A;
        width: 32px;
        border-radius: 6px;
    }
    
    .slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        color: #0D1B2A;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
    }
    
    .slider-nav:hover {
        background: #0D1B2A;
        color: white;
        transform: translateY(-50%) scale(1.1);
    }
    
    .slider-nav.prev { left: 20px; }
    .slider-nav.next { right: 20px; }
    
    .slide-content {
        position: relative;
        z-index: 5;
    }
    
    .slide-image-overlay {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 100%);
        border: 3px solid rgba(255, 255, 255, 0.8);
    }
</style>
@endpush

@section('content')
<section class="hero-slider relative min-h-[600px]">
    <div id="hero-slides" class="relative z-10">
        @forelse($sliderBooks as $index => $slide)
        <div class="slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
            <div class="max-w-7xl mx-auto px-6 py-16">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="slide-content text-navy">
                        @if($slide->book_id)
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-navy/10 rounded-full mb-6">
                                <i class="fas fa-star text-navy"></i>
                                <span class="text-navy text-sm font-semibold">{{ __('messages.featured') }}</span>
                            </div>
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-4 leading-tight text-navy">
                                {{ $slide->display_title }}
                            </h2>
                            <p class="text-xl text-navy/70 mb-2">
                                by <span class="text-navy font-semibold">{{ $slide->display_author }}</span>
                            </p>
                            <p class="text-navy/60 mb-6 line-clamp-3 max-w-lg">
                                {{ Str::limit($slide->display_description, 150) }}
                            </p>
                            <div class="flex items-center gap-1 text-navy text-lg mb-6">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($slide->book->rating ?? 0))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= ($slide->book->rating ?? 0))
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                                <span class="text-navy/50 text-sm ml-2">({{ $slide->book->rating_count ?? 0 }} reviews)</span>
                            </div>
                            <div class="flex items-center gap-6 mb-8">
                                @if($slide->book->sale_price)
                                    <div class="flex items-baseline gap-3">
                                        <span class="text-4xl font-bold text-navy">${{ number_format($slide->book->sale_price, 2) }}</span>
                                        <span class="text-xl text-navy/50 line-through">${{ number_format($slide->book->price, 2) }}</span>
                                    </div>
                                @else
                                    <span class="text-4xl font-bold text-navy">${{ number_format($slide->display_price, 2) }}</span>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('books.show', $slide->display_slug) }}" class="px-8 py-4 bg-navy text-white rounded-full font-semibold inline-flex items-center gap-2 hover:shadow-lg transition-all hover:-translate-y-0.5">
                                    <span>{{ __('messages.view_details') }}</span>
                                    <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }}"></i>
                                </a>
                                <form action="{{ route('cart.add') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $slide->book_id }}">
                                    <button type="submit" class="px-8 py-4 border-2 border-navy/30 text-navy rounded-full font-semibold inline-flex items-center gap-2 hover:bg-navy hover:text-white transition-all">
                                        <i class="fas fa-shopping-bag"></i>
                                        <span>{{ __('messages.add_to_cart') }}</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-navy/10 rounded-full mb-6">
                                <i class="fas fa-image text-navy"></i>
                                <span class="text-navy text-sm font-semibold">{{ $slide->custom_title ? __('messages.limited_offer') : __('messages.featured') }}</span>
                            </div>
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-4 leading-tight text-navy">
                                {{ $slide->display_title }}
                            </h2>
                            @if($slide->display_description)
                                <p class="text-xl text-navy/70 mb-8">
                                    {{ $slide->display_description }}
                                </p>
                            @endif
                            @if($slide->custom_link)
                                <a href="{{ $slide->custom_link }}" class="px-8 py-4 bg-navy text-white rounded-full font-semibold inline-flex items-center gap-2 hover:shadow-lg transition-all hover:-translate-y-0.5">
                                    <span>{{ __('messages.learn_more') }}</span>
                                    <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }}"></i>
                                </a>
                            @endif
                        @endif
                    </div>
                    <div class="relative flex justify-center">
                        <div class="relative">
                            <div class="book-shadow slide-image-overlay rounded-2xl overflow-hidden transform rotate-3 hover:rotate-0 transition-transform duration-500" style="height: 400px; width: 280px;">
                                <img src="{{ slider_image($slide->display_image, $slide->display_title) }}" 
                                     alt="{{ $slide->display_title }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            @if($slide->book?->sale_price)
                                <div class="absolute -top-4 -right-4 w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center shadow-lg">
                                    <span class="text-white font-bold text-sm">-{{ $slide->book->discount_percent }}%</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="slide active" data-slide="0">
            <div class="max-w-7xl mx-auto px-6 py-16">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="slide-content text-navy">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-navy/10 rounded-full mb-6">
                            <i class="fas fa-book text-navy"></i>
                            <span class="text-navy text-sm font-semibold">{{ __('messages.hero_subtitle') }}</span>
                        </div>
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-4 leading-tight text-navy">
                            {{ __('messages.hero_title') }}
                        </h2>
                        <p class="text-xl text-navy/70 mb-8">
                            {{ __('messages.hero_description') }}
                        </p>
                        <a href="{{ route('books.index') }}" class="px-8 py-4 bg-navy text-white rounded-full font-semibold inline-flex items-center gap-2 hover:shadow-lg transition-all">
                            <span>{{ __('messages.shop_now') }}</span>
                            <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }}"></i>
                        </a>
                    </div>
                    <div class="relative flex justify-center">
                        <div class="book-shadow slide-image-overlay rounded-2xl overflow-hidden transform rotate-3 hover:rotate-0 transition-transform duration-500" style="height: 400px; width: 280px;">
                            <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(145deg, #E8D5A3 0%, #C9A227 100%);">
                                <i class="fas fa-book-open text-8xl text-navy/20"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
    
    @if($sliderBooks->count() > 1)
    <button class="slider-nav prev" onclick="changeSlide(-1)">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="slider-nav next" onclick="changeSlide(1)">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
        <div class="slider-dots flex items-center gap-3">
            @foreach($sliderBooks as $index => $slide)
            <div class="dot {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></div>
            @endforeach
        </div>
    </div>
    @endif
    
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent z-20"></div>
</section>

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    let slideInterval;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            dots[i]?.classList.remove('active');
        });
        slides[index].classList.add('active');
        dots[index]?.classList.add('active');
        currentSlide = index;
    }
    
    function changeSlide(direction) {
        let newIndex = currentSlide + direction;
        if (newIndex < 0) newIndex = slides.length - 1;
        if (newIndex >= slides.length) newIndex = 0;
        showSlide(newIndex);
        resetInterval();
    }
    
    function goToSlide(index) {
        showSlide(index);
        resetInterval();
    }
    
    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(() => changeSlide(1), 5000);
    }
    
    if (slides.length > 1) {
        slideInterval = setInterval(() => changeSlide(1), 5000);
    }
</script>
@endpush

@if($packConfigs->count() > 0)
<section class="bg-gradient-to-r from-gold via-gold-light to-gold py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-10">
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 rounded-full text-navy text-sm font-semibold mb-4">
                <i class="fas fa-hand-holding-heart"></i>
                {{ __('messages.limited_offer') }}
            </span>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-navy mb-2">{{ __('messages.build_your_own_pack') }}</h2>
            <p class="text-navy/70">{{ __('messages.pick_your_books') }}</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-{{ $packConfigs->count() > 2 ? 3 : $packConfigs->count() }} gap-6 max-w-4xl mx-auto">
            @foreach($packConfigs as $config)
            <div class="bg-white rounded-2xl p-6 text-center shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1 group">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-box text-white text-2xl"></i>
                </div>
                <h3 class="font-serif text-xl font-bold text-navy mb-1">{{ $config->name }}</h3>
                <p class="text-navy/60 text-sm mb-3">{{ $config->book_count }} {{ __('messages.books') }}</p>
                <div class="text-3xl font-bold text-gold mb-4">${{ number_format($config->price, 0) }}</div>
                @if($config->description)
                    <p class="text-xs text-navy/50 mb-4">{{ $config->description }}</p>
                @endif
                <a href="{{ route('pick-your-pack.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gold to-gold-dark text-white rounded-full font-semibold text-sm hover:shadow-lg transition-all">
                    <i class="fas fa-hand-pointer"></i>
                    {{ __('messages.build_your_pack') }}
                </a>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('pick-your-pack.index') }}" class="inline-flex items-center gap-2 text-navy font-semibold hover:text-navy/70 transition">
                {{ __('messages.view_all') }} {{ __('messages.book_packs') }}
                <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }}"></i>
            </a>
        </div>
    </div>
</section>
@endif

<section class="max-w-7xl mx-auto px-6 -mt-8 relative z-10">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <div class="feature-card flex items-center gap-5 animate-in stagger-1">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/5 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-truck text-gold text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-theme">{{ __('messages.fast_delivery') }}</h4>
                <p class="text-sm text-theme-secondary">{{ __('messages.fast_delivery_text') }}</p>
            </div>
        </div>
        
        <div class="feature-card flex items-center gap-5 animate-in stagger-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/5 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shield-alt text-gold text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-theme">{{ __('messages.secure_payments') }}</h4>
                <p class="text-sm text-theme-secondary">{{ __('messages.secure_payments_text') }}</p>
            </div>
        </div>
        
        <div class="feature-card flex items-center gap-5 animate-in stagger-3">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/5 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-undo text-gold text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-theme">{{ __('messages.returns_refunds') }}</h4>
                <p class="text-sm text-theme-secondary">{{ __('messages.returns_refunds') }}</p>
            </div>
        </div>
        
        <div class="feature-card flex items-center gap-5 animate-in stagger-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/5 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-headset text-gold text-xl"></i>
            </div>
            <div>
                <h4 class="font-semibold text-theme">{{ __('messages.support_247') }}</h4>
                <p class="text-sm text-theme-secondary">{{ __('messages.support_247_text') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="text-center mb-16">
        <span class="subtitle">{{ __('messages.curated_for_you') }}</span>
        <h2 class="section-title text-4xl md:text-5xl mt-4">{{ __('messages.featured_books') }}</h2>
        <div class="divider mx-auto mt-6"></div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        @foreach($featuredBooks as $book)
        <div class="card book-card rounded-2xl overflow-hidden transition-all duration-500 animate-in flex flex-col border-2" style="border-color: #E8D5A3;">
            <div class="relative overflow-hidden flex-shrink-0" style="height: 280px;">
                <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain" crossorigin="anonymous">
                <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                @if($book->sale_price)
                    <div class="absolute top-4 left-4 badge badge-sale">
                        -{{ $book->discount_percent }}%
                    </div>
                @endif
                @if($book->is_new)
                    <div class="absolute top-4 right-4 badge badge-new">
                        {{ __('messages.new') }}
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-0 hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                    <a href="{{ route('books.show', $book->slug) }}" class="btn-primary text-sm">
                        {{ __('messages.view_details') }}
                    </a>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <p class="subtitle text-xs mb-1">{{ $book->category->localizedName }}</p>
                <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 block flex-1">{{ $book->title }}</a>
                <p class="text-theme-secondary text-sm mb-3">{{ $book->author->name }}</p>
                <div class="flex items-center justify-between mt-auto">
                    @if($book->sale_price)
                        <div class="flex items-baseline gap-2">
                            <span class="text-lg font-bold" style="color: #dc2626;">${{ number_format($book->sale_price, 2) }}</span>
                            <span class="strike-price text-sm">${{ number_format($book->price, 2) }}</span>
                        </div>
                    @else
                        <span class="price">${{ number_format($book->price, 2) }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="text-center mt-12">
        <a href="{{ route('books.index') }}" class="btn-secondary inline-flex items-center gap-3">
            {{ __('messages.view_all') }} {{ __('messages.books') }}
            <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }}"></i>
        </a>
    </div>
</section>

<section class="bg-gradient-to-b from-cream to-white py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="subtitle">{{ __('messages.popular_picks') }}</span>
            <h2 class="section-title text-4xl md:text-5xl mt-4">{{ __('messages.bestsellers') }}</h2>
            <div class="divider mx-auto mt-6"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($bestsellers as $book)
            <div class="card book-card rounded-2xl overflow-hidden transition-all duration-500 flex flex-col border-2" style="border-color: #E8D5A3;">
                <div class="relative overflow-hidden flex-shrink-0" style="height: 280px;">
                    <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain" crossorigin="anonymous">
                    <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                    <div class="absolute top-4 left-4 badge flex items-center gap-1">
                        <i class="fas fa-fire"></i> {{ __('messages.bestseller') }}
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 block flex-1">{{ $book->title }}</a>
                    <p class="text-theme-secondary text-sm mb-3">{{ $book->author->name }}</p>
                    <span class="price">${{ number_format($book->current_price, 2) }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="text-center mb-16">
        <span class="subtitle">{{ __('messages.explore_new') }}</span>
        <h2 class="section-title text-4xl md:text-5xl mt-4">{{ __('messages.new_arrivals') }}</h2>
        <div class="divider mx-auto mt-6"></div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        @foreach($newArrivals as $book)
        <div class="card book-card rounded-2xl overflow-hidden transition-all duration-500 flex flex-col border-2" style="border-color: #E8D5A3;">
            <div class="relative overflow-hidden flex-shrink-0" style="height: 280px;">
                <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain" crossorigin="anonymous">
                <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                <div class="absolute top-4 right-4 badge badge-new flex items-center gap-1">
                    <i class="fas fa-sparkles"></i> {{ __('messages.new') }}
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 block flex-1">{{ $book->title }}</a>
                <p class="text-theme-secondary text-sm mb-3">{{ $book->author->name }}</p>
                <span class="price">${{ number_format($book->current_price, 2) }}</span>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="bg-gradient-to-r from-gold via-gold-light to-gold py-24">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="font-serif text-4xl md:text-5xl font-bold text-navy mb-4">{{ __('messages.categories') }}</h2>
        <p class="text-navy/70 text-lg mb-12 max-w-2xl mx-auto">{{ __('messages.curated_for_you') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 max-w-4xl mx-auto">
            @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="bg-white/20 backdrop-blur-sm hover:bg-white px-8 py-8 rounded-2xl transition group text-center">
                <i class="fas fa-book text-4xl text-navy mb-4 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold text-navy text-lg">{{ $category->localizedName }}</p>
                <p class="text-sm text-navy/60 mt-1">{{ $category->books_count }} {{ __('messages.books') }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="bg-gradient-to-br from-navy to-[#1a2a3a] rounded-3xl p-12 md:p-20 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-gold/10 via-transparent to-transparent"></div>
        <div class="relative">
            <div class="w-20 h-20 rounded-full bg-gold/20 flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-envelope text-gold text-3xl"></i>
            </div>
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mb-4">{{ __('messages.newsletter') }}</h2>
            <p class="text-gray-300 text-lg mb-10 max-w-xl mx-auto">{{ __('messages.newsletter_text') }}</p>
            <form class="flex flex-col sm:flex-row gap-4 justify-center max-w-lg mx-auto">
                <input type="email" placeholder="{{ __('messages.your_email') }}" class="flex-1 px-8 py-5 bg-white/10 border border-white/20 rounded-full text-white placeholder-gray-400 focus:outline-none focus:border-gold">
                <button type="submit" class="btn-primary whitespace-nowrap">
                    {{ __('messages.subscribe') }}
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
