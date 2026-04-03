@extends('admin.layouts.app')

@section('title', 'Manage Packs')

@section('header', 'Book Packs')

@section('content')
<div class="flex justify-between items-center mb-8">
    <p class="text-theme-secondary">Manage your curated book collections and bundles.</p>
    <a href="{{ route('admin.packs.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Create New Pack
    </a>
</div>

<div class="card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Pack</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Books</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Price</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Status</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-theme">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packs as $pack)
                <tr class="table-row border-b border-theme/10">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0" style="background: {{ $pack->theme_color }}20;">
                                @if($pack->image)
                                    <img src="{{ asset('storage/' . $pack->image) }}" alt="{{ $pack->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-boxes-stacked" style="color: {{ $pack->theme_color }};"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-theme">{{ $pack->name }}</p>
                                <p class="text-sm text-theme-secondary">{{ Str::limit($pack->description, 50) ?? 'No description' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge">{{ $pack->books_count }} books</span>
                    </td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-bold text-lg" style="color: {{ $pack->theme_color }};">${{ number_format($pack->price, 2) }}</p>
                            @if($pack->original_price)
                                <p class="text-sm text-theme-secondary line-through">${{ number_format($pack->original_price, 2) }}</p>
                            @else
                                <p class="text-sm text-theme-secondary">Value: ${{ number_format($pack->total_value, 2) }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-2">
                            @if($pack->is_active)
                                <span class="inline-flex items-center gap-1 text-sm text-green-600">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-sm text-red-500">
                                    <i class="fas fa-times-circle"></i> Inactive
                                </span>
                            @endif
                            @if($pack->is_featured)
                                <span class="inline-flex items-center gap-1 text-sm text-gold">
                                    <i class="fas fa-star"></i> Featured
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.packs.edit', $pack->id) }}" class="p-2 rounded-lg hover:bg-gold/10 transition text-gold" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.packs.destroy', $pack->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this pack?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg hover:bg-red-100 transition text-red-500" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-theme-secondary">
                        <i class="fas fa-boxes-stacked text-4xl mb-4 text-gold/30"></i>
                        <p>No packs found. Create your first book pack!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($packs->hasPages())
    <div class="px-6 py-4 border-t border-theme">
        {{ $packs->links() }}
    </div>
    @endif
</div>
@endsection
