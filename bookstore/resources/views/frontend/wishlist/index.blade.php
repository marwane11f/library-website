@extends('frontend.layouts.app')

@section('title', 'My Wishlist - BookStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="text-center mb-16">
        <p class="subtitle mb-4">Your Saved Books</p>
        <h1 class="section-title text-5xl mb-6">My Wishlist</h1>
        <div class="divider mx-auto"></div>
    </div>
    
    @if(session('success'))
        <div class="rounded-2xl p-5 mb-8 flex items-center gap-3" style="background: #dcfce7; border: 1px solid #86efac; color: #16a34a;">
            <i class="fas fa-check-circle text-xl"></i>
            {{ session('success') }}
        </div>
    @endif
    
    @if($wishlists->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($wishlists as $wishlist)
            @if($wishlist->book)
            <div class="group book-card card rounded-2xl overflow-hidden flex flex-col border-2" style="border-color: #E8D5A3;">
                <div class="relative overflow-hidden flex-shrink-0" style="height: 280px;">
                    <img src="{{ book_cover($wishlist->book->image, $wishlist->book->title) }}" alt="{{ $wishlist->book->title }}" class="book-card-cover w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" crossorigin="anonymous">
                    <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                    @if($wishlist->book->sale_price)
                        <span class="absolute top-4 left-4 badge badge-sale">-{{ $wishlist->book->discount_percent }}%</span>
                    @endif
                    @if($wishlist->book->is_new)
                        <span class="absolute top-4 right-4 badge badge-new">NEW</span>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-6">
                        <a href="{{ route('books.show', $wishlist->book->slug) }}" class="btn-primary text-sm">
                            View Details
                        </a>
                    </div>
                    <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition hover:scale-110 bg-white/90 text-red-500 hover:bg-red-500 hover:text-white shadow-lg">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </form>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <p class="subtitle text-xs mb-1">{{ $wishlist->book->category->name }}</p>
                    <a href="{{ route('books.show', $wishlist->book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $wishlist->book->title }}</a>
                    <p class="text-sm text-theme-secondary mb-3">{{ $wishlist->book->author->name }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        @if($wishlist->book->sale_price)
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold" style="color: #dc2626;">${{ number_format($wishlist->book->sale_price, 2) }}</span>
                                <span class="strike-price text-sm">${{ number_format($wishlist->book->price, 2) }}</span>
                            </div>
                        @else
                            <span class="price">${{ number_format($wishlist->book->current_price, 2) }}</span>
                        @endif
                        @if($wishlist->book->stock > 0)
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $wishlist->book->id }}">
                                <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition hover:scale-110 bg-gradient-to-br from-gold to-gold-dark text-white">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    @else
        <div class="card rounded-3xl p-20 text-center">
            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-gold/10 to-gold-light/30 flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-heart text-6xl text-gold"></i>
            </div>
            <h2 class="section-title text-3xl mb-4">Your wishlist is empty</h2>
            <p class="text-theme-secondary text-lg mb-10">Save your favorite books for later!</p>
            <a href="{{ route('books.index') }}" class="btn-primary rounded-full inline-flex items-center gap-2">
                <i class="fas fa-book-open"></i> Browse Books
            </a>
        </div>
    @endif
</div>
@endsection
