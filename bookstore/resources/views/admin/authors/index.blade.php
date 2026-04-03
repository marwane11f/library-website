@extends('admin.layouts.app')

@section('title', 'Authors - Admin')

@section('header', 'Authors')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.authors.create') }}" class="btn-primary inline-flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Author
    </a>
</div>

<div class="card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Name</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Email</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Books</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Status</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($authors as $author)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6">
                    <div class="flex items-center gap-3">
                        @if($author->image)
                            <img src="{{ asset('storage/' . $author->image) }}" alt="{{ $author->name }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-gold-light">
                        @else
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white font-bold text-lg">{{ substr($author->name, 0, 1) }}</div>
                        @endif
                        <span class="font-semibold text-navy">{{ $author->name }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $author->email ?? 'N/A' }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $author->books_count }}</td>
                <td class="py-5 px-6">
                    <span class="px-4 py-2 rounded-full text-xs font-semibold {{ $author->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $author->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="py-5 px-6">
                    <a href="{{ route('admin.authors.edit', $author->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg mr-2 transition hover:scale-110" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" class="inline">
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
    {{ $authors->links() }}
</div>
@endsection
