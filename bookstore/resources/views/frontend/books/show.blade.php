@extends('frontend.layouts.app')

@section('title', $book->title . ' - BookStore')

@push('styles')
<style>
    #book-hero {
        background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 100%);
        position: relative;
        overflow: hidden;
        transition: background 0.3s ease;
    }
    #book-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: inherit;
        filter: blur(100px);
        opacity: 0.5;
    }
    #dominant-color-bar {
        background: #C9A227;
        transition: background 0.3s ease;
    }
    .dark #book-hero {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
    }
    .book-detail-card {
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
    }
    .dark .book-detail-card {
        background: #1a1a1a;
    }
    .book-info-text {
        color: var(--text-primary);
    }
    .dark .book-info-text {
        color: #e5e5e5;
    }
    .qty-btn {
        background: var(--bg-secondary);
        color: var(--text-secondary);
        border-color: var(--border-color);
    }
    .dark .qty-btn {
        background: #2a2a2a;
        color: #e5e5e5;
    }
    .qty-input {
        background: var(--bg-secondary);
        color: var(--text-primary);
    }
    .dark .qty-input {
        background: #2a2a2a;
        color: #e5e5e5;
    }
    .stock-in { color: #16a34a; }
    .stock-out { color: #dc2626; }
    .dark .stock-in { color: #4ade80; }
    .dark .stock-out { color: #f87171; }
</style>
@endpush

@section('content')
<div id="book-hero" class="book-detail-hero">
    <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-10 flex-wrap">
            <a href="{{ route('home') }}" class="text-white/70 hover:text-white transition">{{ __('messages.home') }}</a>
            <i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-white/50"></i>
            <a href="{{ route('books.index') }}" class="text-white/70 hover:text-white transition">{{ __('messages.books') }}</a>
            <i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-white/50"></i>
            <a href="{{ route('categories.show', $book->category->slug) }}" class="text-white/70 hover:text-white transition">{{ $book->category->localizedName }}</a>
            <i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-white/50"></i>
            <span class="text-white font-medium">{{ Str::limit($book->title, 30) }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 -mt-8 relative z-20 pb-12">
    <div class="book-detail-card card rounded-3xl overflow-hidden shadow-elegant">
        <div id="dominant-color-bar" class="h-2"></div>
        <div class="grid lg:grid-cols-2 gap-12 p-8 lg:p-16">
            <div class="relative">
                <div class="sticky top-28">
                    <div class="rounded-3xl p-10 relative overflow-hidden shadow-soft book-cover-container" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%); border: 2px solid rgba(201, 162, 39, 0.15);">
                        <img id="book-cover-image" src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="w-full max-h-[500px] object-contain mx-auto rounded-2xl" crossorigin="anonymous">
                        @if($book->sale_price)
                            <div class="absolute top-6 right-6 badge badge-sale shadow-xl">
                                -{{ $book->discount_percent }}% OFF
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center justify-center gap-4 mt-8">
                        @if($book->is_featured)
                            <span class="badge">
                                <i class="fas fa-star {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.featured') }}
                            </span>
                        @endif
                        @if($book->is_new)
                            <span class="badge badge-new">
                                <i class="fas fa-sparkles {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.new') }}
                            </span>
                        @endif
                        @if($book->is_bestseller)
                            <span class="badge" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                                <i class="fas fa-fire {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.bestseller') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div>
                <p class="subtitle mb-3">{{ $book->category->localizedName }}</p>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold book-info-text mb-4 leading-tight">{{ $book->title }}</h1>
                <p class="text-xl text-theme-secondary mb-6">
                    by <a href="{{ route('authors.show', $book->author->slug) }}" class="text-gold hover:text-gold-dark transition font-semibold">{{ $book->author->name }}</a>
                </p>
                
                <div class="flex items-center gap-4 mb-8">
                    <div class="flex items-center gap-1 text-gold text-xl">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($book->rating))
                                <i class="fas fa-star"></i>
                            @elseif($i - 0.5 <= $book->rating)
                                <i class="fas fa-star-half-alt"></i>
                            @else
                                <i class="far fa-star text-gray-400"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-theme-secondary">({{ $book->rating_count }} {{ __('messages.reviews') }})</span>
                </div>
                
                <div class="mb-10">
                    @if($book->sale_price)
                        <div class="flex items-baseline gap-4">
                            <span class="text-5xl font-bold stock-out">${{ number_format($book->sale_price, 2) }}</span>
                            <span class="text-2xl strike-price">${{ number_format($book->price, 2) }}</span>
                        </div>
                    @else
                        <span class="price text-5xl">${{ number_format($book->price, 2) }}</span>
                    @endif
                </div>
                
                <p class="text-theme-secondary leading-relaxed mb-10 text-lg">{{ $book->description }}</p>
                
                <div class="grid grid-cols-2 gap-5 mb-10 p-8 rounded-2xl" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.05) 0%, rgba(201, 162, 39, 0.02) 100%); border: 1px solid rgba(201, 162, 39, 0.15);">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-barcode text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.isbn') }}</p>
                            <p class="font-semibold book-info-text">{{ $book->isbn ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-building text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.publisher') }}</p>
                            <p class="font-semibold book-info-text">{{ $book->publisher ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-file text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.pages') }}</p>
                            <p class="font-semibold book-info-text">{{ $book->pages ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-language text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.language') }}</p>
                            <p class="font-semibold book-info-text">{{ $book->language }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-book text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.format') }}</p>
                            <p class="font-semibold book-info-text">{{ ucfirst($book->format) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-box text-gold"></i>
                        <div>
                            <p class="text-xs text-theme-secondary">{{ __('messages.in_stock') }}</p>
                            @if($book->stock > 0)
                                <p class="font-semibold stock-in">{{ __('messages.in_stock') }} ({{ $book->stock }})</p>
                            @else
                                <p class="font-semibold stock-out">{{ __('messages.out_of_stock') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                @if($book->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col sm:flex-row gap-4 mb-8">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <div class="flex items-center rounded-full overflow-hidden border-2" style="border-color: #E8D5A3;">
                            <button type="button" onclick="decrementQty()" class="qty-btn px-6 py-4 hover:bg-cream transition">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}" class="qty-input w-20 text-center py-4 focus:outline-none font-semibold text-lg">
                            <button type="button" onclick="incrementQty({{ $book->stock }})" class="qty-btn px-6 py-4 hover:bg-cream transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <button type="submit" class="flex-1 btn-primary rounded-full flex items-center justify-center gap-3">
                            <i class="fas fa-shopping-bag"></i>
                            {{ __('messages.add_to_cart') }}
                        </button>
                    </form>
                @else
                    <div class="rounded-2xl text-center font-semibold mb-8 p-6" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;">
                        <i class="fas fa-exclamation-circle {{ $direction == 'rtl' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('messages.out_of_stock') }}
                    </div>
                @endif
                
                <div class="flex items-center gap-8 text-sm text-theme-secondary border-t pt-8" style="border-color: var(--border-color);">
                    <a href="#" class="flex items-center gap-2 hover:text-gold transition">
                        <i class="far fa-heart"></i> {{ __('messages.add_to_wishlist') }}
                    </a>
                    <a href="#" class="flex items-center gap-2 hover:text-gold transition">
                        <i class="fas fa-share-alt"></i> {{ __('messages.contact') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-16">
        <h2 class="section-title text-3xl mb-8 flex items-center gap-4">
            <div class="w-1 h-10 bg-gold rounded"></div>
            {{ __('messages.reviews') }}
        </h2>
        
        <div class="space-y-6">
            @forelse($book->reviews->where('is_approved', true) as $review)
                <div class="card rounded-2xl p-8">
                    <div class="flex items-start justify-between mb-5">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white font-bold text-xl">
                                {{ $review->user ? substr($review->user->name, 0, 1) : 'G' }}
                            </div>
                            <div>
                                <p class="font-bold book-info-text text-lg">{{ $review->user->name ?? 'Guest' }}</p>
                                <p class="text-sm text-theme-secondary">{{ $review->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 text-gold">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star text-gray-400"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    @if($review->title)
                        <h4 class="font-bold book-info-text text-lg mb-3">{{ $review->title }}</h4>
                    @endif
                    <p class="text-theme-secondary leading-relaxed text-lg">{{ $review->content }}</p>
                </div>
            @empty
                <div class="card rounded-3xl p-16 text-center">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-gold/10 to-gold-light/30 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-star text-4xl text-gold"></i>
                    </div>
                    <h3 class="section-title text-2xl mb-3">No reviews yet</h3>
                    <p class="text-theme-secondary">Be the first to review this book!</p>
                </div>
            @endforelse
        </div>
    </div>
    
    @if($relatedBooks->count() > 0)
        <div class="mt-20">
            <h2 class="section-title text-3xl mb-10 flex items-center gap-4">
                <div class="w-1 h-10 bg-gold rounded"></div>
                {{ __('messages.related_books') }}
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach($relatedBooks as $relatedBook)
                    <div class="group book-card card rounded-2xl overflow-hidden flex flex-col border-2" style="border-color: #E8D5A3;">
                        <div class="relative overflow-hidden flex-shrink-0" style="height: 280px; border-bottom: 2px solid #E8D5A3;">
                            <img src="{{ book_cover($relatedBook->image, $relatedBook->title) }}" alt="{{ $relatedBook->title }}" class="book-card-cover w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" crossorigin="anonymous">
                            <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                            @if($relatedBook->sale_price)
                                <span class="absolute top-4 {{ $direction == 'rtl' ? 'right-4' : 'left-4' }} badge badge-sale">-{{ $relatedBook->discount_percent }}%</span>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-6">
                                <a href="{{ route('books.show', $relatedBook->slug) }}" class="btn-primary text-sm">
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <a href="{{ route('books.show', $relatedBook->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $relatedBook->title }}</a>
                            <p class="text-sm text-theme-secondary mb-3">{{ $relatedBook->author->name }}</p>
                            <span class="price mt-auto">${{ number_format($relatedBook->current_price, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.0/color-thief.umd.js"></script>
<script>
    function incrementQty(max) {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }
    
    function decrementQty() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b].map(x => {
            const hex = x.toString(16);
            return hex.length === 1 ? '0' + hex : hex;
        }).join('');
    }

    function adjustColorForBackground(hex) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        const brightness = (r * 299 + g * 587 + b * 114) / 1000;
        if (brightness > 180) {
            const factor = 0.4;
            return rgbToHex(
                Math.round(r * factor),
                Math.round(g * factor),
                Math.round(b * factor)
            );
        }
        return hex;
    }

    function extractBookColors() {
        const colorThief = new ColorThief();
        const img = document.getElementById('book-cover-image');
        const hero = document.getElementById('book-hero');
        const colorBar = document.getElementById('dominant-color-bar');
        const coverContainer = document.querySelector('.book-cover-container');
        const isDark = document.documentElement.classList.contains('dark');

        if (img.complete && img.naturalWidth > 0) {
            try {
                const dominantColor = colorThief.getColor(img);
                const hex = rgbToHex(dominantColor[0], dominantColor[1], dominantColor[2]);
                const adjustedHex = adjustColorForBackground(hex);

                if (isDark) {
                    hero.style.background = `linear-gradient(135deg, ${hex}88 0%, #1a1a1a88 50%, #0a0a0a 100%)`;
                } else {
                    hero.style.background = `linear-gradient(135deg, ${adjustedHex}dd 0%, #0D1B2Acc 50%, #0D1B2A 100%)`;
                }
                colorBar.style.background = `linear-gradient(90deg, ${hex} 0%, ${hex}cc 50%, ${hex}88 100%)`;
                coverContainer.style.borderColor = `${hex}40`;
                coverContainer.style.background = `linear-gradient(135deg, ${hex}15 0%, ${hex}05 100%)`;
            } catch (e) {
                console.log('Color extraction failed, using defaults');
            }
        } else {
            img.onload = function() {
                extractBookColors();
            };
        }
    }

    document.addEventListener('DOMContentLoaded', extractBookColors);
</script>
@endpush
@endsection
