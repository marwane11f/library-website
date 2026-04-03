@extends('admin.layouts.app')

@section('title', 'Edit Pick Your Pack Config')

@section('header', 'Edit Pick Your Pack Config')

@section('content')
<form action="{{ route('admin.pick-your-pack-configs.update', $pickYourPackConfig->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card rounded-2xl p-8">
            <h3 class="section-title text-xl mb-6">Basic Information</h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Bundle Name *</label>
                    <input type="text" name="name" value="{{ old('name', $pickYourPackConfig->name) }}" required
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
                        placeholder="e.g., Perfect for mystery lovers!">{{ old('description', $pickYourPackConfig->description) }}</textarea>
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
                                @if($pickYourPackConfig->image)
                                    <div class="relative inline-block">
                                        <img src="{{ asset($pickYourPackConfig->image) }}" class="max-h-32 mx-auto rounded-lg">
                                        <p class="text-xs text-theme-secondary mt-2">Click to change</p>
                                    </div>
                                @else
                                    <i class="fas fa-cloud-upload-alt text-4xl text-theme-secondary mb-3"></i>
                                    <p class="text-theme-secondary">Click to upload small image</p>
                                    <p class="text-xs text-theme-secondary mt-1">PNG, JPG, WEBP (max 2MB)</p>
                                @endif
                            </div>
                        </label>
                    </div>
                    @if($pickYourPackConfig->image)
                        <button type="button" onclick="deleteIconImage({{ $pickYourPackConfig->id }})" class="mt-2 px-3 py-1 text-sm bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-trash-alt"></i> Delete Icon
                        </button>
                    @endif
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
                                @if($pickYourPackConfig->banner_image)
                                    <div class="relative inline-block">
                                        <img src="{{ asset($pickYourPackConfig->banner_image) }}" class="max-h-40 mx-auto rounded-lg">
                                        <p class="text-xs text-theme-secondary mt-2">Click to change</p>
                                    </div>
                                @else
                                    <i class="fas fa-cloud-upload-alt text-4xl text-theme-secondary mb-3"></i>
                                    <p class="text-theme-secondary">Click to upload banner image</p>
                                    <p class="text-xs text-theme-secondary mt-1">PNG, JPG, WEBP (max 4MB) - Recommended: 1200x400</p>
                                @endif
                            </div>
                        </label>
                    </div>
                    @if($pickYourPackConfig->banner_image)
                        <button type="button" onclick="deleteBannerImage({{ $pickYourPackConfig->id }})" class="mt-2 px-3 py-1 text-sm bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-trash-alt"></i> Delete Banner
                        </button>
                    @endif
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
                    <input type="number" name="book_count" value="{{ old('book_count', $pickYourPackConfig->book_count) }}" required min="1" max="50"
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('book_count') border-red-500 @enderror"
                        placeholder="e.g., 7">
                    <p class="text-xs text-theme-secondary mt-1">How many books customers can pick</p>
                    @error('book_count')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Bundle Price ($) *</label>
                    <input type="number" name="price" value="{{ old('price', $pickYourPackConfig->price) }}" required step="0.01" min="0"
                        class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('price') border-red-500 @enderror"
                        placeholder="e.g., 49.99">
                    <p class="text-xs text-theme-secondary mt-1">The fixed price for the entire bundle</p>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="pt-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pickYourPackConfig->is_active) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gold text-gold focus:ring-gold">
                        <span class="text-sm font-medium text-theme">Active (Visible to customers)</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 flex gap-4 justify-end">
        <a href="{{ route('admin.pick-your-pack-configs.index') }}" class="btn-secondary">
            Cancel
        </a>
        <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i>Update Config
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

function deleteBannerImage(configId) {
    console.log('Deleting banner image for ID:', configId);
    if (confirm('Are you sure you want to delete this banner image?')) {
        fetch('/admin/pick-your-pack-configs/' + configId + '/delete-image?type=banner_image', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if (data.success) {
                location.reload();
            }
        })
        .catch(err => console.error('Error:', err));
    }
}

function deleteIconImage(configId) {
    console.log('Deleting icon image for ID:', configId);
    if (confirm('Are you sure you want to delete this icon image?')) {
        fetch('/admin/pick-your-pack-configs/' + configId + '/delete-image?type=image', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if (data.success) {
                location.reload();
            }
        })
        .catch(err => console.error('Error:', err));
    }
}
</script>
@endpush
@endsection
