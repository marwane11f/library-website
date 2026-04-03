@extends('frontend.layouts.app')

@section('title', $author->name . ' - BookStore')

@section('content')
<div class="bg-navy text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-48 h-48 rounded-full flex items-center justify-center overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, #C9A227 0%, #E8D5A3 100%);">
                @if($author->image)
                    <img src="{{ asset('storage/' . $author->image) }}" alt="{{ $author->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-7xl font-serif font-bold text-navy">{{ substr($author->name, 0, 1) }}</span>
                @endif
            </div>
            <div class="text-center md:text-left flex-1">
                <p class="subtitle mb-3">Author</p>
                <h1 class="text-5xl font-serif font-bold mb-4">{{ $author->name }}</h1>
                <p class="text-xl text-gold mb-6 flex items-center justify-center md:justify-start gap-2">
                    <i class="fas fa-book"></i>
                    {{ $author->books_count }} books published
                </p>
                @if($author->website)
                    <a href="{{ $author->website }}" class="text-gold hover:text-gold-light transition inline-flex items-center gap-2">
                        <i class="fas fa-globe"></i> {{ $author->website }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-16">
    @if($author->bio)
    <div class="card rounded-3xl p-10 mb-16">
        <h2 class="section-title text-3xl mb-6 flex items-center gap-4">
            <div class="w-1 h-8 bg-gold rounded"></div>
            About the Author
        </h2>
        <p class="text-warm-gray leading-relaxed text-lg">{{ $author->bio }}</p>
    </div>
    @endif
    
    <h2 class="section-title text-3xl mb-10 flex items-center gap-4">
        <div class="w-1 h-8 bg-gold rounded"></div>
        Books by {{ $author->name }}
    </h2>
    
    @if($books->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($books as $book)
            <div class="group book-card card rounded-2xl overflow-hidden flex flex-col border-2" style="border-color: #E8D5A3;">
                <div class="relative overflow-hidden flex-shrink-0" style="height: 280px; border-bottom: 2px solid #E8D5A3;">
                    <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" crossorigin="anonymous">
                    <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                    @if($book->sale_price)
                        <span class="absolute top-4 left-4 badge badge-sale">-{{ $book->discount_percent }}%</span>
                    @endif
                    @if($book->is_new)
                        <span class="absolute top-4 right-4 badge badge-new">NEW</span>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-6">
                        <a href="{{ route('books.show', $book->slug) }}" class="btn-primary text-sm">
                            View Details
                        </a>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $book->title }}</a>
                    <p class="text-sm text-warm-gray mb-3">{{ $book->category->localizedName }}</p>
                    <span class="price mt-auto">${{ number_format($book->current_price, 2) }}</span>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-12">
            {{ $books->links() }}
        </div>
    @else
        <div class="card rounded-2xl p-16 text-center">
            <div class="w-20 h-20 rounded-full bg-gold/10 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-book text-3xl text-gold"></i>
            </div>
            <p class="text-warm-gray text-lg">No books found for this author.</p>
        </div>
    @endif
</div>
@endsection
