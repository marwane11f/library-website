@extends('admin.layouts.app')

@section('title', 'Coupons - Admin')

@section('header', 'Coupons')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.coupons.create') }}" class="btn-primary inline-flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Coupon
    </a>
</div>

<div class="card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Code</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Type</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Value</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Usage</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Expires</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Status</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6 font-semibold" style="color: #C9A227;">{{ $coupon->code }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ ucfirst($coupon->type) }}</td>
                <td class="py-5 px-6">
                    @if($coupon->type == 'percentage')
                        <span class="font-bold text-navy">{{ $coupon->value }}%</span>
                    @else
                        <span class="font-bold text-navy">${{ number_format($coupon->value, 2) }}</span>
                    @endif
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $coupon->used_count }} {{ $coupon->usage_limit ? '/ ' . $coupon->usage_limit : '' }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $coupon->expires_at?->format('M d, Y') ?? 'Never' }}</td>
                <td class="py-5 px-6">
                    <span class="px-4 py-2 rounded-full text-xs font-semibold {{ $coupon->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="py-5 px-6">
                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg mr-2 transition hover:scale-110" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure?')" class="inline-flex items-center justify-center w-9 h-9 rounded-lg transition hover:scale-110" style="background: rgba(220, 38, 38, 0.1); color: #dc2626;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $coupons->links() }}
</div>
@endsection
