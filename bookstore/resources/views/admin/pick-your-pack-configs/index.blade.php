@extends('admin.layouts.app')

@section('title', 'Pick Your Pack Configs')

@section('header', 'Pick Your Pack Configs')

@section('content')
<div class="flex justify-between items-center mb-8">
    <p class="text-theme-secondary">Configure pick-your-own pack options for customers.</p>
    <a href="{{ route('admin.pick-your-pack-configs.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Add New Config
    </a>
</div>

<div class="card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Name</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Books</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Price</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-theme">Status</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-theme">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($configs as $config)
                <tr class="table-row border-b border-theme/10">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #C9A227 0%, #8B7020 100%);">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-theme">{{ $config->name }}</p>
                                @if($config->description)
                                    <p class="text-sm text-theme-secondary">{{ Str::limit($config->description, 50) }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="badge">{{ $config->book_count }} books</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xl font-bold text-gold">${{ number_format($config->price, 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($config->is_active)
                            <span class="inline-flex items-center gap-1 text-sm text-green-600">
                                <i class="fas fa-check-circle"></i> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-sm text-red-500">
                                <i class="fas fa-times-circle"></i> Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.pick-your-pack-configs.edit', $config->id) }}" class="p-2 rounded-lg hover:bg-gold/10 transition text-gold" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pick-your-pack-configs.destroy', $config->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this config?');">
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
                        <p>No configurations found. Create your first pick-your-pack option!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
