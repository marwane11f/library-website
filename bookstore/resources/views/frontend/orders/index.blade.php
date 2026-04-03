@extends('frontend.layouts.app')

@section('title', 'My Orders - BookStore')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-serif font-bold text-dark mb-8">My Orders</h1>
    
    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-6">
                        <div>
                            <p class="text-sm text-gray-500">Order Number</p>
                            <p class="font-bold">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Date</p>
                            <p class="font-medium">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total</p>
                            <p class="font-bold text-primary">${{ number_format($order->total, 2) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold 
                            @if($order->status == 'delivered') bg-green-100 text-green-700
                            @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
                            @elseif($order->status == 'processing') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        <a href="{{ route('orders.show', $order->id) }}" class="text-primary hover:text-accent transition font-semibold">
                            View Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex gap-4 overflow-x-auto pb-2">
                        @foreach($order->items->take(5) as $item)
                        <img src="{{ $item->book && $item->book->image ? asset('storage/' . $item->book->image) : 'https://via.placeholder.com/80x100?text=Book' }}" alt="{{ $item->title }}" class="w-16 h-20 object-cover rounded">
                        @endforeach
                        @if($order->items->count() > 5)
                            <div class="w-16 h-20 bg-gray-100 rounded flex items-center justify-center text-gray-500">
                                +{{ $order->items->count() - 5 }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fas fa-box text-8xl text-gray-300 mb-6"></i>
            <h2 class="text-2xl font-semibold text-gray-600 mb-4">No orders yet</h2>
            <p class="text-gray-500 mb-8">Start shopping to see your orders here!</p>
            <a href="{{ route('books.index') }}" class="inline-block bg-primary hover:bg-secondary text-white px-8 py-3 rounded-lg font-semibold transition">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
