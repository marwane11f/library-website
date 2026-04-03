@extends('frontend.layouts.app')

@section('title', __('messages.build_your_own_pack'))

@section('content')
<div class="bg-navy text-white py-16" dir="{{ $direction }}">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="subtitle mb-4">{{ __('messages.limited_offer') }}</p>
        <h1 class="text-5xl font-serif font-bold mb-4">{{ __('messages.build_your_own_pack') }}</h1>
        <p class="text-xl text-gold-light max-w-2xl mx-auto">{{ __('messages.pick_your_books') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-12" dir="{{ $direction }}">
    @if(session('error'))
        <div class="rounded-2xl p-5 mb-8 flex items-center gap-3" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;">
            <i class="fas fa-exclamation-circle text-xl"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($configs->isEmpty())
        <div class="card rounded-3xl p-16 text-center">
            <div class="w-24 h-24 rounded-full bg-gold/10 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-boxes-stacked text-4xl text-gold"></i>
            </div>
            <h3 class="section-title text-2xl mb-3">{{ __('messages.cart_empty') }}</h3>
            <p class="text-warm-gray">{{ __('messages.check_faq') }}</p>
        </div>
    @else
        @if(!$currentConfig)
            <div class="mb-12">
                <h2 class="section-title text-2xl mb-6 text-center">{{ __('messages.choose_from_collection') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($configs as $config)
                    <form action="{{ route('pick-your-pack.select-config') }}" method="POST">
                        @csrf
                        <input type="hidden" name="config_id" value="{{ $config->id }}">
                        <button type="submit" class="card rounded-3xl overflow-hidden w-full text-left hover:border-gold transition-all hover:scale-105">
                            @if($config->banner_image)
                                <div class="relative h-48 overflow-hidden">
                                    <img src="{{ asset($config->banner_image) }}" alt="{{ $config->name }}" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-navy/80 to-transparent"></div>
                                    <div class="absolute bottom-4 {{ $direction == 'rtl' ? 'right-4' : 'left-4' }}">
                                        <span class="text-3xl font-bold text-white">${{ number_format($config->price, 0) }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center justify-between p-8">
                                    @if($config->image)
                                        <img src="{{ asset($config->image) }}" alt="{{ $config->name }}" class="w-16 h-16 rounded-2xl object-cover">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);">
                                            <i class="fas fa-box text-3xl text-white"></i>
                                        </div>
                                    @endif
                                    <span class="text-3xl font-bold text-gold">${{ number_format($config->price, 0) }}</span>
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-xl font-serif font-bold text-navy mb-2">{{ $config->name }}</h3>
                                <p class="text-warm-gray mb-4">{{ __('messages.select_books_count', ['count' => $config->book_count]) }}</p>
                                @if($config->description)
                                    <p class="text-sm text-gold">{{ $config->description }}</p>
                                @endif
                                <div class="mt-4 btn-primary rounded-full text-center">
                                    {{ __('messages.build_your_pack') }}
                                </div>
                            </div>
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
        @else
            @if($currentConfig->banner_image)
                <div class="mb-8 rounded-3xl overflow-hidden">
                    <img src="{{ asset($currentConfig->banner_image) }}" alt="{{ $currentConfig->name }}" class="w-full h-64 md:h-80 object-cover">
                </div>
            @endif
            <div class="mb-8">
                <div class="card rounded-3xl p-6 flex flex-col md:flex-row items-center justify-between gap-4" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%); border: 2px solid #C9A227;">
                    <div class="flex items-center gap-4">
                        @if($currentConfig->image)
                            <img src="{{ asset($currentConfig->image) }}" alt="{{ $currentConfig->name }}" class="w-14 h-14 rounded-2xl object-cover">
                        @else
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);">
                                <i class="fas fa-box text-2xl text-white"></i>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-xl font-serif font-bold text-navy">{{ $currentConfig->name }}</h3>
                            <p class="text-warm-gray">{{ __('messages.select_books_count', ['count' => $currentConfig->book_count]) }} - ${{ number_format($currentConfig->price, 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-warm-gray">{{ __('messages.books_selected', ['selected' => count($currentSelection), 'total' => $currentConfig->book_count]) }}</span>
                        </div>
                        @if(count($currentSelection) == $currentConfig->book_count)
                            <form action="{{ route('pick-your-pack.add-to-cart') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary rounded-full">
                                    <i class="fas fa-shopping-bag {{ $direction == 'rtl' ? 'ml-2' : 'mr-2' }}"></i>{{ __('messages.add_to_cart') }}
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('pick-your-pack.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full border border-warm-gray/30 text-warm-gray hover:border-red-500 hover:text-red-500 transition">
                                <i class="fas fa-times {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.cancel') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if(count($currentSelection) > 0)
                <div class="mb-8">
                    <h3 class="section-title text-xl mb-4">{{ __('messages.books_selected', ['selected' => count($currentSelection), 'total' => $currentConfig->book_count]) }}</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        @foreach($currentSelection as $bookId)
                            @php
                                $book = \App\Models\Book::find($bookId);
                            @endphp
                            @if($book)
                                <div class="card rounded-xl p-3 relative" id="selected-book-{{ $bookId }}">
                                    <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="w-full h-32 object-contain rounded-lg mb-2" style="background: #f5f5f5;">
                                    <p class="text-xs font-medium line-clamp-2 text-navy">{{ $book->title }}</p>
                                    <button type="button" onclick="removeBook({{ $bookId }})" class="absolute -top-2 {{ $direction == 'rtl' ? '-left-2' : '-right-2' }} w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <h3 class="section-title text-2xl mb-6">{{ __('messages.pick_your_books') }} ({{ $currentConfig->book_count - count($currentSelection) }} {{ __('messages.remaining') }})</h3>
            
            <!-- Search Bar -->
            <div class="mb-8">
                <div class="relative">
                    <i class="fas fa-search absolute {{ $direction == 'rtl' ? 'right-6' : 'left-6' }} top-1/2 -translate-y-1/2 text-theme-secondary"></i>
                    <input type="text" id="bookSearch" placeholder="{{ __('messages.search_placeholder') }}" 
                        class="w-full {{ $direction == 'rtl' ? 'pr-14 pl-6' : 'pl-14 pr-6' }} py-4 bg-theme border-2 border-gold/20 rounded-2xl focus:outline-none focus:border-gold text-theme text-lg transition-colors"
                        oninput="filterBooks()">
                    <button onclick="clearSearch()" class="absolute {{ $direction == 'rtl' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 px-4 py-2 text-sm text-theme-secondary hover:text-gold transition hidden" id="clearSearchBtn">
                        <i class="fas fa-times"></i> {{ __('messages.close') }}
                    </button>
                </div>
                <div class="flex items-center gap-4 mt-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="filterSale" onchange="filterBooks()" class="w-5 h-5 text-gold rounded">
                        <span class="text-theme-secondary">{{ __('messages.on_sale') }}</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="filterNew" onchange="filterBooks()" class="w-5 h-5 text-gold rounded">
                        <span class="text-theme-secondary">{{ __('messages.new') }}</span>
                    </label>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6" id="booksGrid">
                @foreach($books as $book)
                    @if(!in_array($book->id, $currentSelection))
                        <div class="group card rounded-2xl overflow-hidden flex flex-col book-item" 
                            data-book-id="{{ $book->id }}"
                            data-title="{{ strtolower($book->title) }}"
                            data-author="{{ strtolower($book->author->name ?? '') }}"
                            data-category="{{ strtolower($book->category->name ?? '') }}"
                            data-has-sale="{{ $book->sale_price ? '1' : '0' }}"
                            data-is-new="{{ $book->is_new ? '1' : '0' }}">
                            <div class="relative overflow-hidden flex-shrink-0" style="height: 220px;">
                                <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                                @if($book->sale_price)
                                    <span class="absolute top-3 {{ $direction == 'rtl' ? 'right-3' : 'left-3' }} badge badge-sale">-{{ $book->discount_percent }}%</span>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                    <button type="button" onclick="addBook({{ $book->id }})" class="btn-primary text-sm py-2 px-4 rounded-full">
                                        <i class="fas fa-plus {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.add_to_pack') }}
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col">
                                <p class="text-xs text-warm-gray mb-1">{{ $book->category->localizedName ?? '' }}</p>
                                <p class="font-semibold text-sm text-navy line-clamp-2 mb-1 flex-1">{{ $book->title }}</p>
                                <p class="text-xs text-warm-gray mb-2">{{ $book->author->name ?? '' }}</p>
                                <span class="price text-base">${{ number_format($book->current_price, 2) }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    @endif
</div>

@push('scripts')
<script>
function addBook(bookId) {
    $.ajax({
        url: '{{ route("pick-your-pack.add-book") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            book_id: bookId
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.error || 'An error occurred');
        }
    });
}

function removeBook(bookId) {
    $.ajax({
        url: '{{ route("pick-your-pack.remove-book") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            book_id: bookId
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON.error || 'An error occurred');
        }
    });
}

function filterBooks() {
    const searchTerm = document.getElementById('bookSearch').value.toLowerCase().trim();
    const filterSale = document.getElementById('filterSale').checked;
    const filterNew = document.getElementById('filterNew').checked;
    const books = document.querySelectorAll('.book-item');
    const clearBtn = document.getElementById('clearSearchBtn');
    
    // Show/hide clear button
    if (searchTerm) {
        clearBtn.classList.remove('hidden');
    } else {
        clearBtn.classList.add('hidden');
    }
    
    let visibleCount = 0;
    
    books.forEach(book => {
        const title = book.dataset.title || '';
        const author = book.dataset.author || '';
        const category = book.dataset.category || '';
        const hasSale = book.dataset.hasSale === '1';
        const isNew = book.dataset.isNew === '1';
        
        let matchesSearch = true;
        let matchesFilters = true;
        
        // Search filter
        if (searchTerm) {
            matchesSearch = title.includes(searchTerm) || 
                           author.includes(searchTerm) || 
                           category.includes(searchTerm);
        }
        
        // Sale filter
        if (filterSale && !hasSale) {
            matchesFilters = false;
        }
        
        // New filter
        if (filterNew && !isNew) {
            matchesFilters = false;
        }
        
        if (matchesSearch && matchesFilters) {
            book.style.display = 'flex';
            visibleCount++;
        } else {
            book.style.display = 'none';
        }
    });
    
    // Show no results message
    let noResults = document.getElementById('noResults');
    if (!noResults) {
        noResults = document.createElement('div');
        noResults.id = 'noResults';
        noResults.className = 'col-span-full text-center py-12';
        noResults.innerHTML = '<i class="fas fa-search text-4xl text-gold mb-4"></i><p class="text-theme-secondary">{{ __("messages.search") }}</p>';
        document.getElementById('booksGrid').appendChild(noResults);
    }
    
    if (visibleCount === 0) {
        noResults.style.display = 'block';
    } else {
        noResults.style.display = 'none';
    }
}

function clearSearch() {
    document.getElementById('bookSearch').value = '';
    document.getElementById('filterSale').checked = false;
    document.getElementById('filterNew').checked = false;
    filterBooks();
}
</script>
@endpush
@endsection
