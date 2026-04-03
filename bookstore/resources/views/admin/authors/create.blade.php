@extends('admin.layouts.app')

@section('title', 'Add Author - Admin')

@section('header', 'Add Author')

@section('content')
<form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl" id="author-form">
    @csrf
    
    <div class="card rounded-2xl p-8 mb-6">
        <h2 class="section-title text-xl mb-6">Author Information</h2>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-2">Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-2">Bio</label>
            <textarea name="bio" rows="4" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">{{ old('bio') }}</textarea>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Website</label>
                <input type="url" name="website" value="{{ old('website') }}" placeholder="https://" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-3">Profile Image</label>
            
            <input type="file" name="image" id="image-input" accept="image/*" class="hidden" onchange="previewImage(this)">
            
            <div class="border-2 border-dashed rounded-2xl p-10 text-center cursor-pointer hover:border-gold transition" style="border-color: #E8D5A3;" onclick="document.getElementById('image-input').click()" id="upload-zone">
                <i class="fas fa-cloud-upload-alt text-4xl text-gold mb-3"></i>
                <p class="text-navy font-medium mb-1">Click to upload author photo</p>
                <p class="text-warm-gray text-sm">PNG, JPG up to 5MB</p>
            </div>
            
            <div id="image-preview-container" class="hidden mt-4">
                <div class="rounded-full overflow-hidden mx-auto w-48 h-48" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%); border: 2px solid #E8D5A3;">
                    <img id="image-preview" class="w-full h-full object-cover">
                </div>
                <div class="flex items-center justify-center gap-3 mt-4">
                    <button type="button" onclick="removeImage()" class="btn-secondary !py-2 !px-4 text-sm">
                        <i class="fas fa-trash mr-1"></i> Remove
                    </button>
                    <label class="btn-primary !py-2 !px-4 text-sm cursor-pointer">
                        <i class="fas fa-exchange-alt mr-1"></i> Change
                        <input type="file" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </label>
                </div>
            </div>
        </div>
        
        <label class="inline-flex items-center gap-3 p-4 rounded-xl cursor-pointer transition" style="border: 2px solid #E8D5A3; background: white;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
            <span class="font-medium text-navy">Active</span>
        </label>
    </div>
    
    <div class="flex gap-4">
        <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i> Save Author
        </button>
        <a href="{{ route('admin.authors.index') }}" class="btn-secondary">Cancel</a>
    </div>
</form>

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
