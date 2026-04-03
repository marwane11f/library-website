@extends('frontend.layouts.app')

@section('title', $category->localizedName)

@section('content')
<div class="bg-navy-theme text-white py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="subtitle mb-4">{{ __('messages.choose_from_collection') }}</p>
        <h1 class="text-5xl font-serif font-bold mb-4">{{ $category->localizedName }}</h1>
        <p class="text-xl text-gold">{{ $books->total() }} books in this category</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-16">
    @if($category->description)
        <p class="text-theme-secondary text-lg mb-12 max-w-3xl mx-auto text-center">{{ $category->description }}</p>
    @endif
    
    @if($books->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($books as $book)
            <div class="group book-card card rounded-2xl overflow-hidden flex flex-col border-2" style="border-color: #E8D5A3;">
                <div class="relative overflow-hidden flex-shrink-0" style="height: 280px;">
                    <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" crossorigin="anonymous">
                    <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                    @if($book->sale_price)
                        <span class="absolute top-4 left-4 badge badge-sale">-{{ $book->discount_percent }}%</span>
                    @endif
                    @if($book->is_new)
                        <span class="absolute top-4 right-4 badge badge-new">NEW</span>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-6">
                        <a href="{{ route('books.show', $book->slug) }}" class="btn-primary text-sm">
                            View Details
                        </a>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $book->title }}</a>
                    <p class="text-sm text-theme-secondary mb-3">{{ $book->author->name }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="price">${{ number_format($book->current_price, 2) }}</span>
                        @if($book->stock > 0)
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition hover:scale-110 bg-gradient-to-br from-gold to-gold-dark text-white">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 flex justify-center">
            {{ $books->links() }}
        </div>
    @else
        <div class="card rounded-2xl p-20 text-center">
            <div class="w-20 h-20 rounded-full bg-gold/10 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-book text-3xl text-gold"></i>
            </div>
            <p class="text-theme-secondary text-lg mb-6">No books found in this category.</p>
            <a href="{{ route('books.index') }}" class="btn-secondary rounded-full inline-flex items-center gap-2">
                <i class="fas fa-book-open"></i> Browse all books
            </a>
        </div>
    @endif
</div>
@endsection
