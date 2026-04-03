@extends('admin.layouts.app')

@section('title', 'Create New Pack')

@section('header', 'Create New Pack')

@section('content')
<form action="{{ route('admin.packs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="card rounded-2xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="section-title text-xl">Basic Information</h3>
                    <button type="button" onclick="generateByAuthor()" class="px-4 py-2 bg-gold text-white rounded-lg hover:bg-gold-dark transition text-sm">
                        <i class="fas fa-magic mr-2"></i> Auto-generate by Author
                    </button>
                </div>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Pack Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('name') border-red-500 @enderror"
                            placeholder="e.g., Summer Reading Bundle">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Description</label>
                        <textarea name="description" rows="4"
                            class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('description') border-red-500 @enderror"
                            placeholder="Describe what's special about this pack...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="card rounded-2xl p-8">
                <h3 class="section-title text-xl mb-6">Select Books *</h3>
                <p class="text-sm text-theme-secondary mb-4">Choose the books to include in this pack (at least 2 books required)</p>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-96 overflow-y-auto p-4 rounded-xl bg-theme border border-theme">
                    @forelse($books as $book)
                    <label class="flex items-center gap-3 p-3 rounded-xl hover:bg-gold/5 cursor-pointer transition book-checkbox">
                        <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" 
                            class="w-5 h-5 rounded border-gold text-gold focus:ring-gold book-checkbox-input"
                            {{ in_array($book->id, old('book_ids', [])) ? 'checked' : '' }}>
                        <div class="w-12 h-16 rounded overflow-hidden flex-shrink-0" style="background: #f5f5f5;">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-contain">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-theme truncate">{{ $book->title }}</p>
                            <p class="text-xs text-theme-secondary">${{ number_format($book->price, 2) }}</p>
                        </div>
                    </label>
                    @empty
                    <p class="col-span-3 text-center py-8 text-theme-secondary">No books available. Please create some books first.</p>
                    @endforelse
                </div>
                @error('book_ids')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="space-y-8">
            <div class="card rounded-2xl p-8">
                <h3 class="section-title text-xl mb-6">Pricing</h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Pack Price ($) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                            class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('price') border-red-500 @enderror"
                            placeholder="0.00">
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Original Price ($)</label>
                        <input type="number" name="original_price" value="{{ old('original_price') }}" step="0.01" min="0"
                            class="w-full px-5 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold @error('original_price') border-red-500 @enderror"
                            placeholder="Leave empty to use sum of book prices">
                        <p class="text-xs text-theme-secondary mt-1">Optional. Used to show discount.</p>
                        @error('original_price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="card rounded-2xl p-8">
                <h3 class="section-title text-xl mb-6">Pack Image</h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Image</label>
                        <div class="relative">
                            <input type="file" name="image" accept="image/*" 
                                class="hidden" id="pack-image-input"
                                onchange="previewPackImage(event)">
                            <label for="pack-image-input" class="flex flex-col items-center justify-center w-full h-48 rounded-xl border-2 border-dashed border-theme cursor-pointer hover:border-gold transition">
                                <div id="pack-image-preview" class="flex flex-col items-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gold mb-3"></i>
                                    <p class="text-sm text-theme-secondary">Click to upload image</p>
                                    <p class="text-xs text-theme-secondary mt-1">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </label>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Theme Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="theme_color" value="{{ old('theme_color', '#C9A227') }}" 
                                class="w-12 h-12 rounded-lg cursor-pointer border-0">
                            <input type="text" value="{{ old('theme_color', '#C9A227') }}" 
                                class="flex-1 px-4 py-2 rounded-lg border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold"
                                placeholder="#C9A227">
                        </div>
                        <p class="text-xs text-theme-secondary mt-2">Color used for pack styling and accents</p>
                    </div>
                </div>
            </div>
            
            <div class="card rounded-2xl p-8">
                <h3 class="section-title text-xl mb-6">Status</h3>
                
                <div class="space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gold text-gold focus:ring-gold">
                        <span class="text-sm font-medium text-theme">Active (Visible to customers)</span>
                    </label>
                    
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gold text-gold focus:ring-gold">
                        <span class="text-sm font-medium text-theme">Featured Pack</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 flex gap-4 justify-end">
        <a href="{{ route('admin.packs.index') }}" class="btn-secondary">
            Cancel
        </a>
        <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i>Create Pack
        </button>
    </div>
</form>

<script>
function previewPackImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('pack-image-preview').innerHTML = 
                '<img src="' + e.target.result + '" class="w-full h-full object-contain rounded-lg">';
        };
        reader.readAsDataURL(file);
    }
}

// Update theme color text field
document.querySelector('input[name="theme_color"]').addEventListener('input', function(e) {
    document.querySelectorAll('input[name="theme_color"]')[1].value = e.target.value;
});

function generateByAuthor() {
    const authorSelect = document.createElement('div');
    authorSelect.innerHTML = `
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" id="author-modal">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4 text-theme">Select Author</h3>
                <select id="author-dropdown" class="w-full px-4 py-2 rounded-lg border border-theme bg-theme-secondary text-theme mb-4">
                    <option value="">Loading authors...</option>
                </select>
                <div class="flex gap-2">
                    <button onclick="closeAuthorModal()" class="flex-1 px-4 py-2 bg-gray-200 rounded-lg text-theme">Cancel</button>
                    <button onclick="generatePackFromAuthor()" class="flex-1 px-4 py-2 bg-gold text-white rounded-lg">Generate</button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(authorSelect);
    
    fetch('/admin/authors-list')
        .then(res => res.json())
        .then(authors => {
            const select = document.getElementById('author-dropdown');
            select.innerHTML = authors.map(a => 
                `<option value="${a.id}">${a.name} (${a.books_count} books)</option>`
            ).join('');
        })
        .catch(err => {
            console.error(err);
            document.getElementById('author-dropdown').innerHTML = '<option value="">Error loading authors</option>';
        });
}

function closeAuthorModal() {
    const modal = document.getElementById('author-modal');
    if (modal) modal.remove();
}

function generatePackFromAuthor() {
    const authorId = document.getElementById('author-dropdown').value;
    if (!authorId) return;
    
    fetch('/admin/packs/generate-by-author/' + authorId)
        .then(response => response.json())
        .then(data => {
            if (data.books && data.books.length > 0) {
                document.querySelector('input[name="name"]').value = data.packName;
                document.querySelector('textarea[name="description"]').value = data.description;
                document.querySelector('input[name="price"]').value = data.discountedPrice.toFixed(2);
                
                data.books.forEach(bookId => {
                    const checkbox = document.querySelector('input[name="book_ids[]"][value="' + bookId + '"]');
                    if (checkbox) checkbox.checked = true;
                });
                
                closeAuthorModal();
            } else {
                alert('No books found for this author');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error generating pack');
        });
}
</script>
@endsection
