@extends('frontend.layouts.app')

@section('title', 'Order ' . $order->order_number . ' - BookStore')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-primary transition text-sm mb-2 inline-block">
                <i class="fas fa-arrow-left mr-2"></i> Back to Orders
            </a>
            <h1 class="text-3xl font-serif font-bold text-dark">Order {{ $order->order_number }}</h1>
        </div>
        <span class="px-4 py-2 rounded-full text-sm font-semibold 
            @if($order->status == 'delivered') bg-green-100 text-green-700
            @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
            @elseif($order->status == 'processing') bg-yellow-100 text-yellow-700
            @else bg-gray-100 text-gray-700 @endif">
            {{ ucfirst($order->status) }}
        </span>
    </div>
    
    <div class="grid md:grid-cols-3 gap-8">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="font-bold text-lg mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 py-4 border-b last:border-0">
                        <img src="{{ $item->book && $item->book->image ? asset('storage/' . $item->book->image) : 'https://via.placeholder.com/100x130?text=Book' }}" alt="{{ $item->title }}" class="w-20 h-26 object-cover rounded">
                        <div class="flex-1">
                            <h3 class="font-semibold">{{ $item->title }}</h3>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                        </div>
                        <span class="font-bold">${{ number_format($item->subtotal, 2) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="font-bold text-lg mb-4">Shipping Address</h2>
                <p class="text-gray-600">
                    {{ $order->shipping_name }}<br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                    {{ $order->shipping_country }}
                </p>
                <p class="text-gray-600 mt-2">
                    <i class="fas fa-phone mr-2"></i>{{ $order->shipping_phone }}<br>
                    <i class="fas fa-envelope mr-2"></i>{{ $order->shipping_email }}
                </p>
            </div>
        </div>
        
        <div>
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h2 class="font-bold text-lg mb-4">Order Summary</h2>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order Date</span>
                        <span>{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Method</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Status</span>
                        <span class="capitalize">{{ $order->payment_status }}</span>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span>${{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span>${{ number_format($order->tax, 2) }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between font-bold text-lg pt-2">
                        <span>Total</span>
                        <span class="text-primary">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
                
                @if($order->notes)
                <hr class="my-4">
                <h3 class="font-semibold mb-2">Order Notes</h3>
                <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
