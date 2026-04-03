@extends('frontend.layouts.app')

@section('title', 'Checkout - BookStore')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="section-title text-4xl mb-2">Checkout</h1>
    <p class="subtitle mb-10">Complete your order</p>
    
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        
        <div class="grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-8">
                <div class="card rounded-2xl p-8">
                    <h2 class="section-title text-2xl mb-8 flex items-center gap-4">
                        <span class="w-10 h-10 bg-gradient-to-br from-gold to-gold-dark text-white rounded-full flex items-center justify-center text-base font-bold">1</span>
                        Shipping Information
                    </h2>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-theme mb-2">Full Name *</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">Email *</label>
                            <input type="email" name="shipping_email" value="{{ old('shipping_email') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">Phone *</label>
                            <input type="tel" name="shipping_phone" value="{{ old('shipping_phone') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-theme mb-2">Address *</label>
                            <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">City *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">State *</label>
                            <input type="text" name="shipping_state" value="{{ old('shipping_state') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">ZIP Code *</label>
                            <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-theme mb-2">Country *</label>
                            <input type="text" name="shipping_country" value="{{ old('shipping_country') ?? 'United States' }}" required class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-theme mb-2">Order Notes (optional)</label>
                            <textarea name="notes" rows="3" class="w-full rounded-xl px-5 py-4 text-theme" style="border: 2px solid var(--border-color); background: var(--bg-secondary);" placeholder="Special instructions for your order..."></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card rounded-2xl p-8">
                    <h2 class="section-title text-2xl mb-8 flex items-center gap-4">
                        <span class="w-10 h-10 bg-gradient-to-br from-gold to-gold-dark text-white rounded-full flex items-center justify-center text-base font-bold">2</span>
                        Payment Method
                    </h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center gap-4 p-5 rounded-xl cursor-pointer transition" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                            <input type="radio" name="payment_method" value="credit_card" checked class="w-5 h-5 text-gold">
                            <i class="fab fa-cc-visa text-2xl" style="color: #1a1f71;"></i>
                            <i class="fab fa-cc-mastercard text-2xl" style="color: #eb001b;"></i>
                            <i class="fab fa-cc-amex text-2xl" style="color: #006fcf;"></i>
                            <span class="font-semibold text-theme">Credit / Debit Card</span>
                        </label>
                        
                        <label class="flex items-center gap-4 p-5 rounded-xl cursor-pointer transition" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                            <input type="radio" name="payment_method" value="paypal" class="w-5 h-5 text-gold">
                            <i class="fab fa-paypal text-2xl" style="color: #003087;"></i>
                            <span class="font-semibold text-theme">PayPal</span>
                        </label>
                        
                        <label class="flex items-center gap-4 p-5 rounded-xl cursor-pointer transition" style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                            <input type="radio" name="payment_method" value="cod" class="w-5 h-5 text-gold">
                            <i class="fas fa-money-bill-wave text-2xl" style="color: #16a34a;"></i>
                            <span class="font-semibold text-theme">Cash on Delivery</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div>
                <div class="card rounded-2xl p-8 sticky top-28">
                    <h3 class="section-title text-2xl mb-8">Order Summary</h3>
                    
                    <div class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2">
                        @foreach($cartItems as $item)
                        <div class="flex gap-4">
                            <img src="{{ book_cover($item['image'] ?? null, $item['title']) }}" alt="{{ $item['title'] }}" class="w-14 h-18 object-contain rounded-lg" style="background: var(--bg-primary);">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm line-clamp-2 text-theme">{{ $item['title'] }}</p>
                                <p class="text-theme-secondary text-sm">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <span class="font-semibold text-sm text-theme">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    
                    <hr class="my-6 border-theme">
                    
                    <div class="space-y-3 mb-8">
                        <div class="flex justify-between text-theme-secondary">
                            <span>Subtotal</span>
                            <span class="font-semibold text-theme">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        
                        @if($couponDiscount > 0)
                            <div class="flex justify-between" style="color: #16a34a;">
                                <span>Discount</span>
                                <span class="font-semibold">-${{ number_format($couponDiscount, 2) }}</span>
                            </div>
                        @endif
                        
                        <div class="flex justify-between text-theme-secondary">
                            <span>Shipping</span>
                            <span>
                                @if($shippingCost == 0)
                                    <span class="font-semibold" style="color: #16a34a;">FREE</span>
                                @else
                                    ${{ number_format($shippingCost, 2) }}
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between text-theme-secondary">
                            <span>Tax</span>
                            <span class="font-semibold text-theme">${{ number_format($tax, 2) }}</span>
                        </div>
                        
                        <hr class="border-theme">
                        
                        <div class="flex justify-between text-2xl font-bold text-theme pt-2">
                            <span>Total</span>
                            <span class="price">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary rounded-full w-full flex items-center justify-center gap-2 text-lg !py-4">
                        <i class="fas fa-lock"></i>
                        Place Order
                    </button>
                    
                    <p class="text-center text-sm text-warm-gray mt-6 flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt text-gold"></i>
                        Your payment information is secure
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
