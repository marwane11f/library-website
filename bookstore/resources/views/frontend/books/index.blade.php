@extends('frontend.layouts.app')

@section('title', __('messages.all_books'))

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12" dir="{{ $direction }}">
    <div class="flex flex-col lg:flex-row gap-10">
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="card p-6 sticky top-28">
                <h3 class="section-title text-xl mb-6 flex items-center gap-3">
                    <div class="w-1 h-6 bg-gold rounded"></div>
                    {{ __('messages.categories') }}
                </h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('books.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ !request('category') ? 'bg-gradient-to-r from-gold/10 to-gold-light/10 text-gold font-semibold' : 'text-theme-secondary hover:bg-gold/10 hover:text-gold' }}">
                            <i class="fas fa-th-large text-sm"></i>
                            {{ __('messages.all_books') }}
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('books.index', ['category' => $category->slug]) }}" class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request('category') == $category->slug ? 'bg-gradient-to-r from-gold/10 to-gold-light/10 text-gold font-semibold' : 'text-theme-secondary hover:bg-gold/10 hover:text-gold' }}">
                            <span class="flex items-center gap-3">
                                <i class="fas fa-folder text-sm"></i>
                                {{ $category->localizedName }}
                            </span>
                            <span class="text-xs bg-gold/10 text-gold px-2 py-1 rounded-full">{{ $category->books_count }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
                
                <h3 class="section-title text-xl mt-10 mb-6 flex items-center gap-3">
                    <div class="w-1 h-6 bg-gold rounded"></div>
                    {{ __('messages.authors') }}
                </h3>
                <ul class="space-y-2 max-h-80 overflow-y-auto {{ $direction == 'rtl' ? 'pl-2' : 'pr-2' }}">
                    @foreach($authors as $author)
                    <li>
                        <a href="{{ route('books.index', ['author' => $author->slug]) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request('author') == $author->slug ? 'bg-gradient-to-r from-gold/10 to-gold-light/10 text-gold font-semibold' : 'text-theme-secondary hover:bg-gold/10 hover:text-gold' }}">
                            <i class="fas fa-user-pen text-sm"></i>
                            {{ $author->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>
        
        <main class="flex-1">
            <div class="card p-6 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="section-title text-3xl mb-1">
                            @if(request('category'))
                                {{ $categories->where('slug', request('category'))->first()->name ?? __('messages.books') }}
                            @elseif(request('author'))
                                {{ $authors->where('slug', request('author'))->first()->name ?? __('messages.authors') }}
                            @elseif(request('search'))
                                {{ __('messages.search') }}
                            @else
                                {{ __('messages.all_books') }}
                            @endif
                        </h1>
                        <p class="text-theme-secondary mt-1">{{ $books->total() }} {{ __('messages.books') }}</p>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <select onchange="window.location.href=this.value" class="appearance-none bg-theme border-gold/20 border px-5 py-3 pr-10 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold text-sm font-medium cursor-pointer text-theme">
                                <option value="{{ route('books.index', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>{{ __('messages.newest_first') }}</option>
                                <option value="{{ route('books.index', array_merge(request()->except('sort'), ['sort' => 'price_low'])) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>{{ __('messages.price_low_high') }}</option>
                                <option value="{{ route('books.index', array_merge(request()->except('sort'), ['sort' => 'price_high'])) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>{{ __('messages.price_high_low') }}</option>
                                <option value="{{ route('books.index', array_merge(request()->except('sort'), ['sort' => 'rating'])) }}" {{ request('sort') == 'rating' ? 'selected' : '' }}>{{ __('messages.highest_rated') }}</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gold text-sm pointer-events-none"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            @if($books->isEmpty())
                <div class="card p-16 text-center">
                    <div class="w-24 h-24 rounded-full bg-gold/10 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-4xl text-gold"></i>
                    </div>
                    <h3 class="section-title text-2xl mb-3">{{ __('messages.cart_empty') }}</h3>
                    <p class="text-theme-secondary">{{ __('messages.check_faq') }}</p>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    @foreach($books as $book)
                    <div class="group book-card card rounded-2xl overflow-hidden transition-all duration-500 flex flex-col border-2" style="border-color: #E8D5A3;">
                        <div class="relative overflow-hidden flex-shrink-0" style="height: 280px; border-bottom: 2px solid #E8D5A3;">
                            <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="book-card-cover w-full h-full object-contain" crossorigin="anonymous">
                            <div class="book-card-accent absolute top-0 left-0 right-0 h-1"></div>
                            @if($book->sale_price)
                                <div class="absolute top-4 {{ $direction == 'rtl' ? 'right-4' : 'left-4' }} badge badge-sale">
                                    -{{ $book->discount_percent }}%
                                </div>
                            @endif
                            @if($book->is_new)
                                <div class="absolute top-4 {{ $direction == 'rtl' ? 'left-4' : 'right-4' }} badge badge-new">
                                    {{ __('messages.new') }}
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-6">
                                <a href="{{ route('books.show', $book->slug) }}" class="btn-primary text-sm">
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <p class="subtitle text-xs mb-1">{{ $book->category->localizedName }}</p>
                            <a href="{{ route('books.show', $book->slug) }}" class="section-title text-base hover:text-gold transition line-clamp-2 mb-1 flex-1">{{ $book->title }}</a>
                            <p class="text-sm text-warm-gray mb-3">{{ $book->author->name }}</p>
                            <div class="flex items-center gap-1 text-gold text-sm mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($book->rating))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $book->rating)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star text-gray-300"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="flex items-center justify-between mt-auto">
                                @if($book->sale_price)
                                    <div class="flex items-center gap-2">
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
                
                <div class="mt-12 flex justify-center">
                    {{ $books->appends(request()->query())->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
