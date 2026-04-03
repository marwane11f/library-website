@extends('admin.layouts.app')

@section('title', 'Create Pick Your Pack Config')

@section('header', 'Create Pick Your Pack Config')

@section('content')
<form action="{{ route('admin.pick-your-pack-configs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card rounded-2xl p-8">
            <h3 class="section-title text-xl mb-6">Basic Information</h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Bundle Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('name') border-red-500 @enderror"
                        placeholder="e.g., Mystery Box, Summer Reading Bundle">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('description') border-red-500 @enderror"
                        placeholder="e.g., Perfect for mystery lovers!">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Bundle Image (Icon)</label>
                    <div class="border-2 border-dashed border-theme rounded-xl p-6 text-center cursor-pointer hover:border-gold transition-colors" id="dropzone">
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <label for="image" class="cursor-pointer">
                            <div id="preview-container">
                                <i class="fas fa-cloud-upload-alt text-4xl text-theme-secondary mb-3"></i>
                                <p class="text-theme-secondary">Click to upload small image</p>
                                <p class="text-xs text-theme-secondary mt-1">PNG, JPG, WEBP (max 2MB)</p>
                            </div>
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Banner Image (Full Width)</label>
                    <div class="border-2 border-dashed border-theme rounded-xl p-6 text-center cursor-pointer hover:border-gold transition-colors" id="dropzone-banner">
                        <input type="file" name="banner_image" id="banner_image" accept="image/*" class="hidden" onchange="previewBannerImage(this)">
                        <label for="banner_image" class="cursor-pointer">
                            <div id="preview-container-banner">
                                <i class="fas fa-cloud-upload-alt text-4xl text-theme-secondary mb-3"></i>
                                <p class="text-theme-secondary">Click to upload banner image</p>
                                <p class="text-xs text-theme-secondary mt-1">PNG, JPG, WEBP (max 4MB) - Recommended: 1200x400</p>
                            </div>
                        </label>
                    </div>
                    @error('banner_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="card rounded-2xl p-8">
            <h3 class="section-title text-xl mb-6">Pricing & Configuration</h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Number of Books *</label>
                    <input type="number" name="book_count" value="{{ old('book_count', 7) }}" required min="1" max="50"
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('book_count') border-red-500 @enderror"
                        placeholder="e.g., 7">
                    <p class="text-xs text-theme-secondary mt-1">How many books customers can pick</p>
                    @error('book_count')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Bundle Price ($) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required step="0.01" min="0"
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('price') border-red-500 @enderror"
                        placeholder="e.g., 49.99">
                    <p class="text-xs text-theme-secondary mt-1">The fixed price for the entire bundle</p>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="pt-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gold text-gold focus:ring-gold">
                        <span class="text-sm font-medium text-theme">Active (Visible to customers)</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 p-8 rounded-2xl" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%); border: 1px solid rgba(201, 162, 39, 0.2);">
        <h3 class="section-title text-xl mb-4">Example Preview</h3>
        <p class="text-theme-secondary">Customers will see: "Pick X books for $Y" where X is the number of books and Y is the bundle price.</p>
    </div>
    
    <div class="mt-8 flex gap-4 justify-end">
        <a href="{{ route('admin.pick-your-pack-configs.index') }}" class="btn-secondary">
            Cancel
        </a>
        <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i>Create Config
        </button>
    </div>
</form>

@push('scripts')
<script>
function previewImage(input) {
    const container = document.getElementById('preview-container');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            container.innerHTML = `
                <img src="${e.target.result}" class="max-h-32 mx-auto rounded-lg">
                <p class="text-xs text-theme-secondary mt-2">Click to change</p>
            `;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewBannerImage(input) {
    const container = document.getElementById('preview-container-banner');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            container.innerHTML = `
                <img src="${e.target.result}" class="max-h-40 mx-auto rounded-lg">
                <p class="text-xs text-theme-secondary mt-2">Click to change</p>
            `;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
