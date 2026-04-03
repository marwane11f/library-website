@extends('frontend.layouts.app')

@section('title', __('messages.book_packs'))

@section('content')
<div class="bg-navy text-white py-20" dir="{{ $direction }}">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="subtitle mb-4">{{ __('messages.limited_offer') }}</p>
        <h1 class="text-5xl font-serif font-bold mb-6">{{ __('messages.book_packs') }}</h1>
        <p class="text-xl text-gold-light max-w-2xl mx-auto">{{ __('messages.curated_packs') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-16" dir="{{ $direction }}">
    @if($packs->isEmpty())
        <div class="card rounded-3xl p-16 text-center">
            <div class="w-24 h-24 rounded-full bg-gold/10 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-boxes-stacked text-4xl text-gold"></i>
            </div>
            <h3 class="section-title text-2xl mb-3">{{ __('messages.cart_empty') }}</h3>
            <p class="text-warm-gray">{{ __('messages.check_faq') }}</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($packs as $pack)
            <div class="group card rounded-3xl overflow-hidden flex flex-col" style="border: 2px solid {{ $pack->theme_color }}20;">
                <div class="relative overflow-hidden" style="height: 200px; background: linear-gradient(135deg, {{ $pack->theme_color }}15 0%, {{ $pack->theme_color }}05 100%);">
                    @if($pack->image)
                        <img src="{{ asset('storage/' . $pack->image) }}" alt="{{ $pack->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-boxes-stacked text-5xl mb-3" style="color: {{ $pack->theme_color }};"></i>
                                <p class="text-lg font-bold" style="color: {{ $pack->theme_color }};">{{ $pack->books_count }} {{ __('messages.books') }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="absolute top-4 {{ $direction == 'rtl' ? 'right-4' : 'left-4' }} flex flex-col gap-2">
                        @if($pack->discount_percent > 0)
                            <span class="badge badge-sale">-{{ $pack->discount_percent }}%</span>
                        @endif
                        @if($pack->is_featured)
                            <span class="badge badge-new"><i class="fas fa-star {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.featured') }}</span>
                        @endif
                    </div>
                </div>
                <div class="p-8 flex-1 flex flex-col">
                    <h3 class="text-xl font-serif font-bold text-navy mb-3 group-hover:text-gold transition-colors duration-300">{{ $pack->name }}</h3>
                    @if($pack->description)
                        <p class="text-warm-gray mb-4 flex-1 line-clamp-3">{{ $pack->description }}</p>
                    @endif
                    
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-sm text-warm-gray">{{ $pack->books_count }} {{ __('messages.books') }}</span>
                    </div>
                    
                    <div class="flex items-center mb-4 -space-x-3">
                        @foreach($pack->books->take(4) as $book)
                            <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" 
                                class="w-12 h-16 object-cover rounded-lg border-2 border-white shadow-md transition-all duration-300 hover:scale-125 hover:z-20 hover:-translate-y-2 hover:shadow-xl hover:border-gold">
                        @endforeach
                        @if($pack->books_count > 4)
                            <div class="w-12 h-16 rounded-lg border-2 border-white shadow-md bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white text-xs font-bold transition-all duration-300 hover:scale-125 hover:z-20">
                                +{{ $pack->books_count - 4 }}
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="text-3xl font-bold" style="color: {{ $pack->theme_color }};">${{ number_format($pack->price, 2) }}</span>
                        @if($pack->original_price)
                            <span class="text-lg strike-price">${{ number_format($pack->original_price, 2) }}</span>
                        @else
                            <span class="text-lg strike-price">${{ number_format($pack->total_value, 2) }}</span>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('packs.show', $pack->slug) }}" class="flex-1 btn-secondary text-center rounded-full">
                            {{ __('messages.view_details') }}
                        </a>
                        <button type="button" onclick="addPackToCart({{ $pack->id }}, this)" class="flex-1 btn-primary rounded-full">
                            <i class="fas fa-shopping-bag {{ $direction == 'rtl' ? 'ml-2' : 'mr-2' }}"></i>{{ __('messages.add_to_cart') }}
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $packs->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function addPackToCart(packId, btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin {{ $direction == "rtl" ? "ml-2" : "mr-2" }}"></i>';
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: 'pack_id=' + packId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ route("cart.index") }}';
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-shopping-bag {{ $direction == "rtl" ? "ml-2" : "mr-2" }}"></i>{{ __("messages.add_to_cart") }}';
        console.error('Error:', error);
    });
    
    return false;
}
</script>
@endpush
