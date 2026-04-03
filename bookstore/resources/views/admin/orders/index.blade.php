@extends('admin.layouts.app')

@section('title', 'Orders - Admin')

@section('header', 'Orders')

@section('content')
<div class="card rounded-2xl overflow-hidden mb-8">
    <div class="p-5 border-b flex flex-wrap gap-3" style="border-color: #E8D5A3;">
        <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-gradient-to-r from-gold to-gold-dark text-white' : 'bg-gray-100 text-warm-gray hover:bg-gold-light' }}">
            All
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition {{ request('status') == 'pending' ? 'bg-gradient-to-r from-yellow-500 to-yellow-600 text-white' : 'bg-gray-100 text-warm-gray hover:bg-gold-light' }}">
            Pending
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition {{ request('status') == 'processing' ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white' : 'bg-gray-100 text-warm-gray hover:bg-gold-light' }}">
            Processing
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition {{ request('status') == 'shipped' ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : 'bg-gray-100 text-warm-gray hover:bg-gold-light' }}">
            Shipped
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition {{ request('status') == 'delivered' ? 'bg-gradient-to-r from-green-500 to-green-600 text-white' : 'bg-gray-100 text-warm-gray hover:bg-gold-light' }}">
            Delivered
        </a>
    </div>
    
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Order</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Customer</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Items</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Status</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Total</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Date</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6 font-semibold text-navy">{{ $order->order_number }}</td>
                <td class="py-5 px-6">
                    <p class="font-medium text-navy">{{ $order->user->name }}</p>
                    <p class="text-sm text-warm-gray">{{ $order->shipping_email }}</p>
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $order->items->count() }} items</td>
                <td class="py-5 px-6">
                    <span class="px-4 py-2 rounded-full text-xs font-semibold 
                        @if($order->status == 'delivered') bg-green-100 text-green-700
                        @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
                        @elseif($order->status == 'processing') bg-yellow-100 text-yellow-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="py-5 px-6 font-semibold" style="color: #C9A227;">${{ number_format($order->total, 2) }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $order->created_at->format('M d, Y') }}</td>
                <td class="py-5 px-6">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg transition hover:scale-110" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $orders->appends(request()->query())->links() }}
</div>
@endsection
