@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-warm-gray text-sm font-medium">Total Orders</p>
                <p class="text-4xl font-bold text-navy mt-2">{{ $stats['totalOrders'] }}</p>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);">
                <i class="fas fa-shopping-bag" style="color: #2563eb; font-size: 24px;"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm" style="color: #16a34a;">
            <i class="fas fa-check-circle mr-2"></i>
            <span class="font-medium">All time</span>
        </div>
    </div>
    
    <div class="card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-warm-gray text-sm font-medium">Pending Orders</p>
                <p class="text-4xl font-bold text-navy mt-2">{{ $stats['pendingOrders'] }}</p>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                <i class="fas fa-clock" style="color: #d97706; font-size: 24px;"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm" style="color: #d97706;">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span class="font-medium">Needs attention</span>
        </div>
    </div>
    
    <div class="card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-warm-gray text-sm font-medium">Total Books</p>
                <p class="text-4xl font-bold text-navy mt-2">{{ $stats['totalBooks'] }}</p>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);">
                <i class="fas fa-book" style="color: #16a34a; font-size: 24px;"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm" style="color: #16a34a;">
            <i class="fas fa-check-circle mr-2"></i>
            <span class="font-medium">In inventory</span>
        </div>
    </div>
    
    <div class="card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-warm-gray text-sm font-medium">Total Revenue</p>
                <p class="text-4xl font-bold mt-2" style="color: #C9A227;">${{ number_format($stats['totalRevenue'], 2) }}</p>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.15) 0%, rgba(201, 162, 39, 0.08) 100%);">
                <i class="fas fa-dollar-sign" style="color: #C9A227; font-size: 24px;"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm" style="color: #C9A227;">
            <i class="fas fa-chart-line mr-2"></i>
            <span class="font-medium">All time earnings</span>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-8">
    <div class="card rounded-2xl p-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="section-title text-xl">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium flex items-center gap-2 hover:text-gold transition" style="color: #C9A227;">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="text-left py-4 px-4 text-sm font-semibold text-warm-gray">Order</th>
                        <th class="text-left py-4 px-4 text-sm font-semibold text-warm-gray">Customer</th>
                        <th class="text-left py-4 px-4 text-sm font-semibold text-warm-gray">Status</th>
                        <th class="text-right py-4 px-4 text-sm font-semibold text-warm-gray">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['recentOrders'] as $order)
                    <tr class="table-row border-b transition" style="border-color: #E8D5A3;">
                        <td class="py-5 px-4">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="font-semibold hover:text-gold transition" style="color: #C9A227;">{{ $order->order_number }}</a>
                        </td>
                        <td class="py-5 px-4 text-navy">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="py-5 px-4">
                            <span class="px-4 py-2 rounded-full text-xs font-semibold 
                                @if($order->status == 'delivered') bg-green-100 text-green-700
                                @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
                                @elseif($order->status == 'processing') bg-yellow-100 text-yellow-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-4 text-right font-bold text-navy">${{ number_format($order->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card rounded-2xl p-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="section-title text-xl">Top Selling Books</h2>
            <a href="{{ route('admin.books.index') }}" class="text-sm font-medium flex items-center gap-2 hover:text-gold transition" style="color: #C9A227;">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="space-y-4">
            @foreach($stats['topSellingBooks'] as $book)
            <div class="flex items-center gap-5 py-4 border-b transition" style="border-color: #E8D5A3;">
                <div class="w-14 h-20 rounded-xl flex-shrink-0 flex items-center justify-center" style="background: linear-gradient(145deg, #f8f8f8 0%, #f0f0f0 100%);">
                    <img src="{{ $book->image ? asset('storage/' . $book->image) : 'https://placehold.co/60x80/C9A227/white?text=B' }}" alt="{{ $book->title }}" class="w-full h-full object-contain">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-navy truncate">{{ $book->title }}</p>
                    <p class="text-sm text-warm-gray">{{ $book->author->name ?? 'Unknown' }}</p>
                </div>
                <div class="text-right">
                    <span class="font-bold" style="color: #C9A227;">{{ $book->order_items_count ?? 0 }}</span>
                    <p class="text-xs text-warm-gray">sold</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
