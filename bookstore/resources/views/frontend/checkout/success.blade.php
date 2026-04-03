@extends('frontend.layouts.app')

@section('title', 'Order Confirmed - BookStore')

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto text-center">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>
        
        <h1 class="text-3xl font-serif font-bold text-dark mb-4">Thank You for Your Order!</h1>
        <p class="text-gray-600 mb-2">Your order has been placed successfully.</p>
        <p class="text-lg mb-8">Order Number: <span class="font-bold text-primary">{{ $order->order_number }}</span></p>
        
        <div class="bg-white rounded-xl shadow-md p-6 text-left mb-8">
            <h3 class="font-bold text-lg mb-4">Order Details</h3>
            
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Order Date</p>
                    <p class="font-medium">{{ $order->created_at->format('F d, Y h:i A') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-block bg-yellow-100 text-yellow-700 text-sm font-semibold px-3 py-1 rounded-full">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Payment Method</p>
                    <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Payment Status</p>
                    <span class="inline-block bg-yellow-100 text-yellow-700 text-sm font-semibold px-3 py-1 rounded-full">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
            
            <hr class="my-4">
            
            <h4 class="font-semibold mb-3">Items</h4>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center py-2 border-b">
                    <div>
                        <p class="font-medium">{{ $item->title }}</p>
                        <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                    </div>
                    <span class="font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                </div>
                @endforeach
            </div>
            
            <hr class="my-4">
            
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Shipping</span>
                    <span>${{ number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tax</span>
                    <span>${{ number_format($order->tax, 2) }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-2 border-t">
                    <span>Total</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
            
            <hr class="my-4">
            
            <h4 class="font-semibold mb-2">Shipping Address</h4>
            <p class="text-gray-600 text-sm">
                {{ $order->shipping_name }}<br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                {{ $order->shipping_country }}
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('orders.show', $order->id) }}" class="bg-primary hover:bg-secondary text-white px-8 py-3 rounded-lg font-semibold transition">
                View Order Details
            </a>
            <a href="{{ route('home') }}" class="border-2 border-primary text-primary hover:bg-primary hover:text-white px-8 py-3 rounded-lg font-semibold transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
