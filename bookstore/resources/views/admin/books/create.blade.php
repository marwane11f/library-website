@extends('admin.layouts.app')

@section('title', 'Add Book - Admin')

@section('header', 'Add Book')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
@endpush

@section('content')
<div class="max-w-5xl">
    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" id="book-form">
        @csrf
        
        <div class="card rounded-2xl p-8 mb-6">
            <h2 class="section-title text-xl mb-6">Basic Information</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-navy mb-2">Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Category *</label>
                    <select name="category_id" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Author *</label>
                    <select name="author_id" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                        <option value="">Select Author</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-navy mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
        
        <div class="card rounded-2xl p-8 mb-6">
            <h2 class="section-title text-xl mb-6">Pricing & Stock</h2>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Price *</label>
                    <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Sale Price</label>
                    <input type="number" name="sale_price" value="{{ old('sale_price') }}" step="0.01" min="0" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Format</label>
                    <select name="format" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                        <option value="paperback" {{ old('format') == 'paperback' ? 'selected' : '' }}>Paperback</option>
                        <option value="hardcover" {{ old('format') == 'hardcover' ? 'selected' : '' }}>Hardcover</option>
                        <option value="ebook" {{ old('format') == 'ebook' ? 'selected' : '' }}>E-Book</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="card rounded-2xl p-8 mb-6">
            <h2 class="section-title text-xl mb-6">Book Details</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Pages</label>
                    <input type="number" name="pages" value="{{ old('pages') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Published Date</label>
                    <input type="date" name="published_date" value="{{ old('published_date') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-navy mb-2">Language</label>
                    <input type="text" name="language" value="{{ old('language', 'English') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
                </div>
            </div>
        </div>
        
        <div class="card rounded-2xl p-8 mb-6">
            <h2 class="section-title text-xl mb-6">Book Image</h2>
            
            <div class="space-y-4">
                <input type="file" name="image" id="image-input" accept="image/*" class="hidden" onchange="previewImage(this)">
                
                <div class="border-2 border-dashed rounded-2xl p-12 text-center cursor-pointer hover:border-gold transition" style="border-color: #E8D5A3;" onclick="document.getElementById('image-input').click()" id="upload-zone">
                    <i class="fas fa-cloud-upload-alt text-5xl text-gold mb-4"></i>
                    <p class="text-navy font-medium text-lg mb-2">Click to upload book cover</p>
                    <p class="text-warm-gray text-sm">PNG, JPG up to 5MB (Recommended: 600x900)</p>
                </div>
                
                <div id="image-preview-container" class="hidden">
                    <div class="rounded-2xl overflow-hidden p-4" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%); border: 2px solid #E8D5A3;">
                        <img id="image-preview" class="max-h-96 mx-auto object-contain rounded-lg">
                    </div>
                    
                    <div class="flex items-center justify-center gap-4 mt-4">
                        <button type="button" onclick="removeImage()" class="btn-secondary !py-2 !px-4 text-sm">
                            <i class="fas fa-trash mr-2"></i> Remove
                        </button>
                        <label class="btn-primary !py-2 !px-4 text-sm cursor-pointer">
                            <i class="fas fa-exchange-alt mr-2"></i> Change
                            <input type="file" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card rounded-2xl p-8 mb-6">
            <h2 class="section-title text-xl mb-6">Status</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <label class="flex items-center gap-3 p-4 rounded-xl transition cursor-pointer" style="border: 2px solid #E8D5A3; background: white;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
                    <span class="font-medium text-navy">Featured</span>
                </label>
                <label class="flex items-center gap-3 p-4 rounded-xl transition cursor-pointer" style="border: 2px solid #E8D5A3; background: white;">
                    <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller') ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
                    <span class="font-medium text-navy">Bestseller</span>
                </label>
                <label class="flex items-center gap-3 p-4 rounded-xl transition cursor-pointer" style="border: 2px solid #E8D5A3; background: white;">
                    <input type="checkbox" name="is_new" value="1" {{ old('is_new') ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
                    <span class="font-medium text-navy">New</span>
                </label>
                <label class="flex items-center gap-3 p-4 rounded-xl transition cursor-pointer" style="border: 2px solid #E8D5A3; background: white;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
                    <span class="font-medium text-navy">Active</span>
                </label>
            </div>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i> Save Book
            </button>
            <a href="{{ route('admin.books.index') }}" class="btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('image-preview').src = e.target.result;
            document.getElementById('image-preview-container').classList.remove('hidden');
            document.getElementById('upload-zone').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('image-input').value = '';
    document.getElementById('image-preview').src = '';
    document.getElementById('image-preview-container').classList.add('hidden');
    document.getElementById('upload-zone').classList.remove('hidden');
}
</script>
@endpush
@endsection
