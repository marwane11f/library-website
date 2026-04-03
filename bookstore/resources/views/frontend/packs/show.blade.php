@extends('frontend.layouts.app')

@section('title', $pack->name)

@push('styles')
<style>
    #pack-hero {
        background: linear-gradient(135deg, {{ $pack->theme_color }} 0%, #0D1B2A 100%);
        position: relative;
        overflow: hidden;
    }
    #pack-hero::before {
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
</style>
@endpush

@section('content')
<div id="pack-hero" class="book-detail-hero" dir="{{ $direction }}">
    <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-10 flex-wrap">
            <a href="{{ route('home') }}" class="text-white/70 hover:text-white transition">{{ __('messages.home') }}</a>
            <i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-white/50"></i>
            <a href="{{ route('packs.index') }}" class="text-white/70 hover:text-white transition">{{ __('messages.book_packs') }}</a>
            <i class="fas fa-chevron-{{ $direction == 'rtl' ? 'left' : 'right' }} text-xs text-white/50"></i>
            <span class="text-white font-medium">{{ $pack->name }}</span>
        </nav>
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-64 h-80 rounded-3xl overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, {{ $pack->theme_color }}20 0%, {{ $pack->theme_color }}10 100%); border: 2px solid rgba(255,255,255,0.2);">
                @if($pack->image)
                    <img src="{{ asset('storage/' . $pack->image) }}" alt="{{ $pack->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-boxes-stacked text-6xl mb-4 text-white/80"></i>
                            <p class="text-2xl font-bold text-white">{{ $pack->books_count }} {{ __('messages.books') }}</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center md:text-left flex-1">
                <div class="flex items-center gap-3 mb-4">
                    @if($pack->is_featured)
                        <span class="badge badge-new"><i class="fas fa-star {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.featured') }}</span>
                    @endif
                    <span class="px-4 py-2 rounded-full text-white font-semibold text-sm" style="background: rgba(255,255,255,0.2);">
                        {{ $pack->books_count }} {{ __('messages.books') }}
                    </span>
                </div>
                <h1 class="text-4xl lg:text-5xl font-serif font-bold text-white mb-4">{{ $pack->name }}</h1>
                @if($pack->description)
                    <p class="text-xl text-white/80 mb-6 max-w-2xl">{{ $pack->description }}</p>
                @endif
                <div class="flex items-baseline gap-4 mb-8 flex-wrap">
                    <span class="text-5xl font-bold text-white">${{ number_format($pack->price, 2) }}</span>
                    @if($pack->original_price)
                        <span class="text-2xl text-white/60 line-through">${{ number_format($pack->original_price, 2) }}</span>
                    @else
                        <span class="text-2xl text-white/60 line-through">${{ number_format($pack->total_value, 2) }}</span>
                    @endif
                    @if($pack->discount_percent > 0)
                        <span class="badge badge-sale text-lg">{{ __('messages.save_amount', ['amount' => $pack->discount_percent . '%']) }}</span>
                    @endif
                </div>
                <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                    @csrf
                    <input type="hidden" name="pack_id" value="{{ $pack->id }}">
                    <button type="submit" class="px-12 py-5 rounded-full text-white font-bold text-lg flex items-center justify-center gap-3 transition hover:scale-105" style="background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%); color: #0D1B2A;">
                        <i class="fas fa-shopping-bag"></i>
                        {{ __('messages.add_to_cart') }}
                    </button>
                    <a href="{{ route('books.index') }}" class="px-12 py-5 rounded-full border-2 border-white/30 text-white font-bold text-lg flex items-center justify-center gap-3 transition hover:bg-white/10">
                        <i class="fas fa-plus"></i>
                        {{ __('messages.browse_books') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-16" dir="{{ $direction }}">
    <h2 class="section-title text-3xl mb-10 flex items-center gap-4">
        <div class="w-1 h-10 rounded" style="background: {{ $pack->theme_color }};"></div>
        {{ __('messages.books') }}
    </h2>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($pack->books as $book)
        <div class="group card rounded-2xl overflow-hidden flex flex-col">
            <div class="relative overflow-hidden flex-shrink-0" style="height: 220px; background: linear-gradient(145deg, #f8f8f8 0%, #f0f0f0 100%);">
                <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                    <a href="{{ route('books.show', $book->slug) }}" class="btn-primary text-xs py-2 px-4 rounded-full">
                        {{ __('messages.view_details') }}
                    </a>
                </div>
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <a href="{{ route('books.show', $book->slug) }}" class="section-title text-sm hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $book->title }}</a>
                <p class="text-xs text-warm-gray mb-2">{{ $book->author->name }}</p>
                <span class="price text-base">${{ number_format($book->price, 2) }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

@if($pack->discount_percent > 0)
<div class="max-w-7xl mx-auto px-6 pb-16" dir="{{ $direction }}">
    <div class="rounded-3xl p-10 text-center" style="background: linear-gradient(135deg, {{ $pack->theme_color }}15 0%, {{ $pack->theme_color }}05 100%); border: 2px solid {{ $pack->theme_color }}30;">
        <h3 class="text-2xl font-serif font-bold text-navy mb-4">{{ __('messages.save_amount', ['amount' => $pack->discount_percent . '%']) }}</h3>
        <div class="flex items-center justify-center gap-8 flex-wrap">
            <div>
                <p class="text-sm text-warm-gray mb-1">{{ __('messages.individual_price') }}</p>
                <p class="text-3xl font-bold text-warm-gray line-through">${{ number_format($pack->original_price ?? $pack->total_value, 2) }}</p>
            </div>
            <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }} text-3xl text-gold"></i>
            <div>
                <p class="text-sm text-warm-gray mb-1">{{ __('messages.pack_price') }}</p>
                <p class="text-3xl font-bold" style="color: {{ $pack->theme_color }};">${{ number_format($pack->price, 2) }}</p>
            </div>
            <div class="px-8 py-4 rounded-2xl" style="background: {{ $pack->theme_color }};">
                <p class="text-sm text-white mb-1">{{ __('messages.save_amount', ['amount' => '']) }}</p>
                <p class="text-2xl font-bold text-white">${{ number_format(($pack->original_price ?? $pack->total_value) - $pack->price, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
