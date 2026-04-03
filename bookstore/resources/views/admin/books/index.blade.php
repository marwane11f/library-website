@extends('admin.layouts.app')

@section('title', 'Books - Admin')

@section('header', 'Books')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.books.create') }}" class="btn-primary inline-flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Book
    </a>
</div>

<div class="card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Book</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Category</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Author</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Price</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Stock</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Status</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-20 rounded-xl flex-shrink-0 flex items-center justify-center" style="background: linear-gradient(145deg, #f8f8f8 0%, #f0f0f0 100%);">
                            <img src="{{ $book->image ? asset('storage/' . $book->image) : 'https://placehold.co/60x80/C9A227/white?text=B' }}" alt="{{ $book->title }}" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <p class="font-bold text-navy">{{ $book->title }}</p>
                            <p class="text-xs flex items-center gap-2 mt-1">
                                @if($book->is_featured) <span class="px-2 py-0.5 rounded-full text-xs font-medium" style="background: #fef3c7; color: #d97706;">Featured</span> @endif
                                @if($book->is_bestseller) <span class="px-2 py-0.5 rounded-full text-xs font-medium" style="background: #ffedd5; color: #ea580c;">Bestseller</span> @endif
                                @if($book->is_new) <span class="badge">New</span> @endif
                            </p>
                        </div>
                    </div>
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $book->category->name }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $book->author->name }}</td>
                <td class="py-5 px-6">
                    @if($book->sale_price)
                        <span class="font-bold" style="color: #dc2626;">${{ number_format($book->sale_price, 2) }}</span>
                        <span class="text-gray-400 line-through text-sm ml-1">${{ number_format($book->price, 2) }}</span>
                    @else
                        <span class="font-bold text-navy">${{ number_format($book->price, 2) }}</span>
                    @endif
                </td>
                <td class="py-5 px-6">
                    <span class="font-semibold {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $book->stock }}</span>
                </td>
                <td class="py-5 px-6">
                    <span class="px-4 py-2 rounded-full text-xs font-semibold {{ $book->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $book->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="py-5 px-6">
                    <a href="{{ route('admin.books.edit', $book->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg mr-2 transition hover:scale-110" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline">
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
    {{ $books->links() }}
</div>
@endsection
