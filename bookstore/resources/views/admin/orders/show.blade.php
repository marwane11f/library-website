@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number . ' - Admin')

@section('header', 'Order ' . $order->order_number)

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Order Items</h2>
            </div>
            
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Book</th>
                        <th class="text-center py-2">Price</th>
                        <th class="text-center py-2">Qty</th>
                        <th class="text-right py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-b">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->book && $item->book->image ? asset('storage/' . $item->book->image) : 'https://placehold.co/50x70/1a365d/white?text=B' }}" class="w-12 h-16 object-cover rounded">
                                <span>{{ $item->title }}</span>
                            </div>
                        </td>
                        <td class="py-3 text-center">${{ number_format($item->price, 2) }}</td>
                        <td class="py-3 text-center">{{ $item->quantity }}</td>
                        <td class="py-3 text-right font-semibold">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="mt-4 space-y-2 text-sm">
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
                <div class="flex justify-between font-bold text-lg pt-2 border-t">
                    <span>Total</span>
                    <span class="text-primary">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold mb-4">Shipping Address</h2>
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
    
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold mb-4">Order Status</h2>
            
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="mb-4">
                @csrf
                @method('PATCH')
                <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                <select name="status" onchange="this.form.submit()" class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-2">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>
            
            <hr class="my-4">
            
            <h3 class="font-semibold mb-2">Payment Status</h3>
            <form action="{{ route('admin.orders.payment-status', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="payment_status" onchange="this.form.submit()" class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-2">
                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </form>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold mb-4">Order Details</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="text-gray-500">Order Number</span>
                    <p class="font-semibold">{{ $order->order_number }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Customer</span>
                    <p class="font-semibold">{{ $order->user->name }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Date</span>
                    <p class="font-semibold">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Payment Method</span>
                    <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
