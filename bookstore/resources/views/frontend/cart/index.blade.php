@extends('frontend.layouts.app')

@section('title', 'Shopping Cart - BookStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="section-title text-4xl mb-2">{{ __('messages.cart') }}</h1>
    <p class="subtitle mb-10">{{ __('messages.add_items') }}</p>
    
    @if(session('success'))
        <div class="rounded-2xl p-5 mb-8 flex items-center gap-3" style="background: #dcfce7; border: 1px solid #86efac; color: #16a34a;">
            <i class="fas fa-check-circle text-xl"></i>
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="rounded-2xl p-5 mb-8 flex items-center gap-3" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;">
            <i class="fas fa-exclamation-circle text-xl"></i>
            {{ session('error') }}
        </div>
    @endif
    
    @if(count($cartItems) > 0)
        <div class="grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                <div class="card rounded-2xl overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%);">
                                <th class="text-left p-5 font-semibold text-theme">{{ __('messages.books') }}</th>
                                <th class="text-center p-5 font-semibold text-theme">{{ __('messages.price') }}</th>
                                <th class="text-center p-5 font-semibold text-theme">{{ __('messages.subtotal') }}</th>
                                <th class="text-center p-5 font-semibold text-theme">{{ __('messages.total') }}</th>
                                <th class="p-5"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $key => $item)
                            <tr class="border-t border-theme/10">
                                <td class="p-5">
                                    <div class="flex items-center gap-5">
                                        @if($item['type'] === 'pick_your_pack')
                                            <div class="w-20 h-24 rounded-xl overflow-hidden relative" style="background: linear-gradient(145deg, #C9A22720 0%, #C9A22710 100%); border: 2px solid #C9A22740;">
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i class="fas fa-hand-holding-heart text-2xl text-gold"></i>
                                                </div>
                                                <span class="absolute -bottom-1 -right-1 bg-gold text-white text-xs px-2 py-0.5 rounded-full">{{ count($item['books']) }}</span>
                                            </div>
                                            <div>
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                                                    <i class="fas fa-hand-holding-heart {{ $direction == 'rtl' ? 'ml-1' : 'mr-1' }}"></i> {{ __('messages.build_your_pack') }}
                                                </span>
                                                <h3 class="font-semibold text-theme text-lg">{{ $item['title'] }}</h3>
                                                <p class="text-sm text-theme-secondary mt-1">
                                                    {{ $item['book_count'] ?? count($item['books']) }} books selected
                                                </p>
                                                @if(count($item['books']) > 0)
                                                    <details class="mt-2">
                                                        <summary class="cursor-pointer text-xs text-gold hover:underline">View books</summary>
                                                        <div class="grid grid-cols-4 gap-2 mt-2 p-2 bg-theme rounded-lg">
                                                            @foreach($item['books']->take(6) as $book)
                                                                <img src="{{ book_cover($book->image, $book->title) }}" alt="{{ $book->title }}" class="w-full h-12 object-contain rounded">
                                                            @endforeach
                                                            @if(count($item['books']) > 6)
                                                                <div class="w-full h-12 flex items-center justify-center bg-gold/10 rounded text-xs text-gold">
                                                                    +{{ count($item['books']) - 6 }} more
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </details>
                                                @endif
                                            </div>
                                        @elseif($item['type'] === 'pack')
                                            <div class="w-20 h-24 rounded-xl overflow-hidden relative" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%);">
                                                @if($item['image'])
                                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <i class="fas fa-boxes-stacked text-2xl text-gold"></i>
                                                    </div>
                                                @endif
                                                <span class="absolute -bottom-1 -right-1 bg-gold text-white text-xs px-2 py-0.5 rounded-full">{{ count($item['books']) }}</span>
                                            </div>
                                            <div>
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                                                    <i class="fas fa-boxes-stacked mr-1"></i> Book Pack
                                                </span>
                                                <h3 class="font-semibold text-theme text-lg">{{ $item['title'] }}</h3>
                                                <p class="text-sm text-theme-secondary mt-1">
                                                    {{ count($item['books']) }} books included
                                                </p>
                                            </div>
                                        @else
                                            <img src="{{ book_cover($item['image'] ?? null, $item['title']) }}" alt="{{ $item['title'] }}" class="w-20 h-24 object-contain rounded-xl" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%);">
                                            <div>
                                                <h3 class="font-semibold text-theme text-lg">{{ $item['title'] }}</h3>
                                                <p class="text-sm text-theme-secondary flex items-center gap-1 mt-1">
                                                    <i class="fas fa-check-circle" style="color: #16a34a;"></i> In Stock
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-5 text-center">
                                    <span class="price text-lg">${{ number_format($item['price'], 2) }}</span>
                                </td>
                                <td class="p-5 text-center">
                                    @if($item['type'] === 'pack' || $item['type'] === 'pick_your_pack')
                                        <span class="text-theme-secondary">Bundle</span>
                                    @else
                                        <form action="{{ route('cart.update') }}" method="POST" class="inline-flex items-center">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $item['book_id'] }}">
                                            <select name="quantity" onchange="this.form.submit()" class="rounded-lg px-3 py-2 text-sm font-medium" style="border: 2px solid #E8D5A3; background: var(--bg-secondary); color: var(--text-primary);">
                                                @for($i = 1; $i <= min($item['stock'], 10); $i++)
                                                    <option value="{{ $i }}" {{ $item['quantity'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td class="p-5 text-center">
                                    <span class="price text-lg">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </td>
                                <td class="p-5 text-center">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        @if($item['type'] === 'pack')
                                            <input type="hidden" name="pack_id" value="{{ $item['pack_id'] }}">
                                        @elseif($item['type'] === 'pick_your_pack')
                                            <input type="hidden" name="pick_pack_key" value="{{ $key }}">
                                        @else
                                            <input type="hidden" name="book_id" value="{{ $item['book_id'] }}">
                                        @endif
                                        <button type="submit" class="p-3 rounded-full hover:bg-red-50 transition" style="color: #dc2626;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('books.index') }}" class="btn-secondary rounded-full !py-3 !px-6 inline-flex items-center gap-2">
                        <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'right' : 'left' }}"></i> {{ __('messages.continue_shopping') }}
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 font-semibold transition" style="color: #dc2626;">
                            <i class="fas fa-trash-alt"></i> {{ __('messages.delete') }}
                        </button>
                    </form>
                </div>
            </div>
            
            <div>
                <div class="card rounded-2xl p-8 sticky top-28">
                    <h3 class="section-title text-2xl mb-8">{{ __('messages.order_summary') }}</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-theme-secondary">
                            <span>{{ __('messages.subtotal') }}</span>
                            <span class="font-semibold text-theme">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        
                        @if($couponDiscount > 0)
                            <div class="flex justify-between" style="color: #16a34a;">
                                <span>{{ __('messages.remove_coupon') }}</span>
                                <span class="font-semibold">-${{ number_format($couponDiscount, 2) }}</span>
                            </div>
                        @endif
                        
                        <div class="flex justify-between text-theme-secondary">
                            <span>{{ __('messages.shipping') }}</span>
                            <span>
                                @if($shippingCost == 0)
                                    <span class="font-semibold" style="color: #16a34a;">{{ __('messages.free') }}</span>
                                @else
                                    ${{ number_format($shippingCost, 2) }}
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between text-theme-secondary">
                            <span>{{ __('messages.tax') }} (8%)</span>
                            <span class="font-semibold text-theme">${{ number_format($tax, 2) }}</span>
                        </div>
                        
                        <hr style="border-color: var(--border-color);">
                        
                        <div class="flex justify-between text-2xl font-bold text-theme pt-2">
                            <span>{{ __('messages.total') }}</span>
                            <span class="price">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    
                    @if($subtotal >= 50)
                        <div class="rounded-xl p-4 mb-6 flex items-center gap-3" style="background: #dcfce7; border: 1px solid #86efac; color: #16a34a;">
                            <i class="fas fa-check-circle"></i>
                            <span class="font-medium">{{ __('messages.free') }} {{ __('messages.shipping') }}</span>
                        </div>
                    @else
                        <div class="rounded-xl p-4 mb-6" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb;">
                            <i class="fas fa-info-circle {{ $direction == 'rtl' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('messages.free') }} {{ __('messages.shipping') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('cart.apply-coupon') }}" method="POST" class="mb-8">
                        @csrf
                        <label class="block text-sm font-medium text-theme mb-2">{{ __('messages.coupon_code') }}</label>
                        <div class="flex gap-3">
                            <input type="text" name="code" placeholder="..." class="flex-1 rounded-full px-5 py-3 text-sm" style="border: 2px solid #E8D5A3; background: var(--bg-secondary);">
                            <button type="submit" class="btn-secondary rounded-full !py-3 !px-5 text-sm">
                                {{ __('messages.apply_coupon') }}
                            </button>
                        </div>
                    </form>
                    
                    <a href="{{ route('checkout.index') }}" class="btn-primary rounded-full w-full text-center">
                        {{ __('messages.checkout') }} <i class="fas fa-arrow-{{ $direction == 'rtl' ? 'left' : 'right' }} {{ $direction == 'rtl' ? 'mr-2' : 'ml-2' }}"></i>
                    </a>
                    
                    <div class="mt-8 flex items-center justify-center gap-5 text-theme-secondary">
                        <span class="text-sm">{{ __('messages.secure_payment') }}</span>
                        <i class="fab fa-cc-visa text-2xl"></i>
                        <i class="fab fa-cc-mastercard text-2xl"></i>
                        <i class="fab fa-cc-paypal text-2xl"></i>
                        <i class="fab fa-cc-stripe text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card rounded-3xl p-20 text-center">
            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-gold/10 to-gold-light/30 flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-shopping-bag text-6xl text-gold"></i>
            </div>
            <h2 class="section-title text-3xl mb-4">{{ __('messages.cart_empty') }}</h2>
            <p class="text-theme-secondary text-lg mb-10">{{ __('messages.add_items') }}</p>
            <a href="{{ route('books.index') }}" class="btn-primary rounded-full inline-flex items-center gap-2">
                <i class="fas fa-book-open"></i> {{ __('messages.continue_shopping') }}
            </a>
        </div>
    @endif
</div>
@endsection
