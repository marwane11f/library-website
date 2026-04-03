@extends('frontend.layouts.app')

@section('title', 'Authors - BookStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="text-center mb-16">
        <p class="subtitle mb-4">Meet Our Writers</p>
        <h1 class="section-title text-5xl mb-6">Our Authors</h1>
        <div class="divider mx-auto"></div>
        <p class="text-warm-gray text-lg mt-6 max-w-2xl mx-auto">Discover the talented writers behind our exceptional collection of books. Each author brings their unique vision and storytelling prowess.</p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($authors as $author)
        <a href="{{ route('authors.show', $author->slug) }}" class="group card rounded-2xl overflow-hidden">
            <div class="aspect-square flex items-center justify-center overflow-hidden p-6" style="background: linear-gradient(145deg, rgba(201, 162, 39, 0.05) 0%, rgba(201, 162, 39, 0.02) 100%);">
                @if($author->image)
                    <img src="{{ asset('storage/' . $author->image) }}" alt="{{ $author->name }}" class="w-full h-full object-cover rounded-full group-hover:scale-105 transition duration-500 shadow-soft">
                @else
                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white text-5xl font-serif font-bold shadow-lg">
                        {{ substr($author->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div class="p-6 text-center">
                <h3 class="font-serif font-bold text-navy text-xl group-hover:text-gold transition mb-2">{{ $author->name }}</h3>
                <p class="text-warm-gray flex items-center justify-center gap-2">
                    <i class="fas fa-book text-gold text-sm"></i>
                    {{ $author->books_count }} books
                </p>
            </div>
        </a>
        @endforeach
    </div>
    
    <div class="mt-12">
        {{ $authors->links() }}
    </div>
</div>
@endsection
