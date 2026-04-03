@extends('admin.layouts.app')

@section('title', 'Edit Author - Admin')

@section('header', 'Edit Author')

@section('content')
<form action="{{ route('admin.authors.update', $author->id) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl" id="author-form">
    @csrf
    @method('PUT')
    
    <div class="card rounded-2xl p-8 mb-6">
        <h2 class="section-title text-xl mb-6">Author Information</h2>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-2">Name *</label>
            <input type="text" name="name" value="{{ old('name', $author->name) }}" required class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-2">Bio</label>
            <textarea name="bio" rows="4" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">{{ old('bio', $author->bio) }}</textarea>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $author->email) }}" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Website</label>
                <input type="url" name="website" value="{{ old('website', $author->website) }}" placeholder="https://" class="w-full rounded-xl px-5 py-3" style="border: 2px solid #E8D5A3; background: white;">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-navy mb-3">Profile Image</label>
            
            <input type="file" name="image" id="image-input" accept="image/*" class="hidden" onchange="previewImage(this)">
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-medium text-warm-gray mb-2">Current Image</label>
                    <div class="rounded-2xl overflow-hidden flex items-center justify-center" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%); border: 2px solid #E8D5A3; height: 200px;">
                        @if($author->image)
                            <img src="{{ asset('storage/' . $author->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white text-3xl font-bold">
                                {{ substr($author->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-warm-gray mb-2">Upload New</label>
                    <div class="border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer hover:border-gold transition" style="border-color: #E8D5A3; height: 200px; display: flex; flex-direction: column; justify-content: center;" onclick="document.getElementById('image-input').click()" id="upload-zone">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gold mb-2"></i>
                        <p class="text-navy font-medium text-sm">Click to upload</p>
                    </div>
                    
                    <div id="image-preview-container" class="hidden mt-3">
                        <div class="rounded-full overflow-hidden w-32 h-32 mx-auto" style="background: linear-gradient(145deg, #f5f5f5 0%, #ebebeb 100%); border: 2px solid #E8D5A3;">
                            <img id="image-preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex items-center justify-center gap-2 mt-3">
                            <button type="button" onclick="removeImage()" class="btn-secondary !py-1.5 !px-3 text-xs">
                                <i class="fas fa-trash mr-1"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <label class="inline-flex items-center gap-3 p-4 rounded-xl cursor-pointer transition" style="border: 2px solid #E8D5A3; background: white;">
            <input type="checkbox" name="is_active" value="1" {{ $author->is_active ? 'checked' : '' }} class="w-5 h-5" style="accent-color: #C9A227;">
            <span class="font-medium text-navy">Active</span>
        </label>
    </div>
    
    <div class="flex gap-4">
        <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i> Update Author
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
