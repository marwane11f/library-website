@extends('admin.layouts.app')

@section('title', $user->name . ' - Admin')

@section('header', $user->name)

@section('content')
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-lg font-bold mb-4">User Information</h2>
        <div class="space-y-3">
            <div>
                <span class="text-gray-500">Name</span>
                <p class="font-semibold">{{ $user->name }}</p>
            </div>
            <div>
                <span class="text-gray-500">Email</span>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>
            <div>
                <span class="text-gray-500">Phone</span>
                <p class="font-semibold">{{ $user->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <span class="text-gray-500">Joined</span>
                <p class="font-semibold">{{ $user->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-lg font-bold mb-4">Order Statistics</h2>
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $user->orders->count() }}</p>
                <p class="text-sm text-gray-600">Total Orders</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-3xl font-bold text-green-600">${{ number_format($user->orders->where('payment_status', 'paid')->sum('total'), 2) }}</p>
                <p class="text-sm text-gray-600">Total Spent</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-6">
    <h2 class="text-lg font-bold mb-4">Recent Orders</h2>
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-4 font-semibold">Order</th>
                    <th class="text-left p-4 font-semibold">Status</th>
                    <th class="text-left p-4 font-semibold">Total</th>
                    <th class="text-left p-4 font-semibold">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($user->orders->take(5) as $order)
                <tr class="border-t">
                    <td class="p-4">{{ $order->order_number }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            @if($order->status == 'delivered') bg-green-100 text-green-700
                            @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="p-4 font-semibold">${{ number_format($order->total, 2) }}</td>
                    <td class="p-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">No orders yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
