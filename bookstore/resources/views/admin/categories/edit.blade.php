@extends('admin.layouts.app')

@section('title', 'Edit Category - Admin')

@section('header', 'Edit Category')

@section('content')
<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
    @csrf
    @method('PUT')
    
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">English</h3>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description', $category->description) }}</textarea>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Arabic</h3>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Name (Arabic)</label>
            <input type="text" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" dir="rtl" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description (Arabic)</label>
            <textarea name="description_ar" rows="3" dir="rtl" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description_ar', $category->description_ar) }}</textarea>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
            <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" class="mt-2 w-20 h-20 object-cover rounded">
            @endif
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="w-5 h-5 text-primary">
            <span>Active</span>
        </label>
    </div>
    
    <div class="flex gap-4">
        <button type="submit" class="bg-primary hover:bg-secondary text-white px-6 py-2 rounded-lg transition">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50 transition">Cancel</a>
    </div>
</form>
@endsection
