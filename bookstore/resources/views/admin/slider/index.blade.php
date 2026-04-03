@extends('admin.layouts.app')

@section('title', 'Hero Slider Settings')

@section('header', 'Hero Slider')

@push('styles')
<style>
    .sortable-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sortable-item {
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 16px;
        cursor: grab;
        transition: all 0.2s ease;
    }
    .sortable-item:hover {
        border-color: #C9A227;
        box-shadow: 0 4px 12px rgba(201, 162, 39, 0.1);
    }
    .sortable-item.dragging {
        opacity: 0.5;
        background: rgba(201, 162, 39, 0.1);
    }
    .sortable-item .drag-handle {
        color: var(--text-secondary);
        cursor: grab;
    }
    .sortable-item .slide-cover {
        width: 80px;
        height: 100px;
        border-radius: 8px;
        object-fit: cover;
        background: #f5f5f5;
    }
    .dark .sortable-item .slide-cover {
        background: #2a2a2a;
    }
    .slide-type-badge {
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 10px;
    }
    .slide-type-book {
        background: rgba(201, 162, 39, 0.1);
        color: #C9A227;
    }
    .slide-type-custom {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }
    .tab-btn {
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .tab-btn.active {
        background: #C9A227;
        color: white;
    }
    .tab-btn:not(.active) {
        background: var(--bg-secondary);
        color: var(--text-secondary);
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="card rounded-2xl p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="section-title text-xl">Current Slides</h3>
                    <p class="text-sm text-theme-secondary mt-1">Drag to reorder • Max 5 slides recommended</p>
                </div>
                <span class="badge">{{ $sliderBooks->count() }} slides</span>
            </div>
            
            @if($sliderBooks->count() > 0)
                <ul id="sortable-list" class="sortable-list">
                    @foreach($sliderBooks as $slide)
                    <li class="sortable-item" data-id="{{ $slide->id }}">
                        <div class="drag-handle">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                        <img src="{{ $slide->custom_image ? asset('storage/' . $slide->custom_image) : ($slide->book?->image ? asset('storage/' . $slide->book->image) : 'https://placehold.co/80x100/C9A227/white?text=Slide') }}" alt="Slide" class="slide-cover">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="slide-type-badge {{ $slide->book_id ? 'slide-type-book' : 'slide-type-custom' }}">
                                    {{ $slide->book_id ? 'Book' : 'Custom' }}
                                </span>
                            </div>
                            <p class="font-semibold text-theme truncate">{{ $slide->display_title }}</p>
                            <p class="text-sm text-theme-secondary truncate">{{ $slide->display_author ?? ($slide->custom_description ? Str::limit($slide->custom_description, 50) : '') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($slide->is_active)
                                <span class="w-3 h-3 rounded-full bg-green-500" title="Active"></span>
                            @else
                                <span class="w-3 h-3 rounded-full bg-gray-400" title="Inactive"></span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.slider.toggle', $slide->id) }}" class="p-2 rounded-lg hover:bg-gold/10 transition text-gold" title="{{ $slide->is_active ? 'Disable' : 'Enable' }}">
                                <i class="fas fa-{{ $slide->is_active ? 'eye-slash' : 'eye' }}"></i>
                            </a>
                            @if($slide->custom_image)
                                <a href="#" onclick="editCustomSlide({{ $slide->id }}, '{{ $slide->custom_title }}', '{{ $slide->custom_description }}', '{{ $slide->custom_link }}')" class="p-2 rounded-lg hover:bg-gold/10 transition text-gold" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endif
                            <form action="{{ route('admin.slider.destroy', $slide->id) }}" method="POST" onsubmit="return confirm('Remove this slide?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg hover:bg-red-100 transition text-red-500" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-images text-5xl text-gold/30 mb-4"></i>
                    <p class="text-theme-secondary">No slides yet. Add books or custom images below.</p>
                </div>
            @endif
        </div>
    </div>
    
    <div>
        <div class="card rounded-2xl p-8">
            <h3 class="section-title text-xl mb-6">Add New Slide</h3>
            
            <div class="flex gap-2 mb-6">
                <button type="button" class="tab-btn active flex-1" onclick="showTab('book')">
                    <i class="fas fa-book mr-2"></i>Book
                </button>
                <button type="button" class="tab-btn flex-1" onclick="showTab('custom')">
                    <i class="fas fa-image mr-2"></i>Custom Image
                </button>
            </div>
            
            <div id="tab-book" class="tab-content active">
                @if($availableBooks->count() > 0)
                    <form action="{{ route('admin.slider.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="book">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-theme mb-2">Select a Book</label>
                                <select name="book_id" required class="w-full px-4 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold">
                                    <option value="">Choose a book...</option>
                                    @foreach($availableBooks as $book)
                                    <option value="{{ $book->id }}">{{ $book->title }} - {{ $book->author->name ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full btn-primary">
                                <i class="fas fa-plus mr-2"></i>Add Book to Slider
                            </button>
                        </div>
                    </form>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-check-circle text-4xl text-green-500 mb-4"></i>
                        <p class="text-theme-secondary">All active books are in the slider!</p>
                    </div>
                @endif
            </div>
            
            <div id="tab-custom" class="tab-content">
                <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="custom">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-theme mb-2">Custom Title *</label>
                            <input type="text" name="custom_title" required
                                class="w-full px-4 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold"
                                placeholder="e.g., Summer Sale!">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-theme mb-2">Image *</label>
                            <div class="relative">
                                <input type="file" name="custom_image" id="custom-image-input" accept="image/*" required
                                    class="hidden" onchange="previewCustomImage(event)">
                                <label for="custom-image-input" class="flex flex-col items-center justify-center w-full h-40 rounded-xl border-2 border-dashed border-theme cursor-pointer hover:border-gold transition">
                                    <div id="custom-image-preview" class="flex flex-col items-center">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gold mb-2"></i>
                                        <p class="text-sm text-theme-secondary">Click to upload</p>
                                        <p class="text-xs text-theme-secondary">JPG, PNG, WEBP up to 2MB</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-theme mb-2">Description</label>
                            <textarea name="custom_description" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold"
                                placeholder="Optional description..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-theme mb-2">Link URL</label>
                            <input type="url" name="custom_link"
                                class="w-full px-4 py-3 rounded-xl border border-theme bg-theme-secondary text-theme focus:outline-none focus:border-gold"
                                placeholder="https://example.com">
                        </div>
                        <button type="submit" class="w-full btn-primary">
                            <i class="fas fa-plus mr-2"></i>Add Custom Slide
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card rounded-2xl p-6 mt-6" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%); border: 1px solid rgba(201, 162, 39, 0.2);">
            <h4 class="font-semibold text-theme mb-3 flex items-center gap-2">
                <i class="fas fa-lightbulb text-gold"></i>
                Tips
            </h4>
            <ul class="text-sm text-theme-secondary space-y-2">
                <li>• Drag items to change slide order</li>
                <li>• Use eye icon to enable/disable slides</li>
                <li>• Max 5 slides recommended</li>
                <li>• Custom images override book info</li>
                <li>• Use high-quality images (1920x600px)</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    function showTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        if (tab === 'book') {
            document.querySelector('.tab-btn:nth-child(1)').classList.add('active');
            document.getElementById('tab-book').classList.add('active');
        } else {
            document.querySelector('.tab-btn:nth-child(2)').classList.add('active');
            document.getElementById('tab-custom').classList.add('active');
        }
    }
    
    function previewCustomImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('custom-image-preview').innerHTML = 
                    '<img src="' + e.target.result + '" class="w-full h-full object-contain rounded-lg">';
            };
            reader.readAsDataURL(file);
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const list = document.getElementById('sortable-list');
        if (list) {
            new Sortable(list, {
                animation: 150,
                ghostClass: 'dragging',
                handle: '.drag-handle',
                onEnd: function(evt) {
                    const order = [];
                    document.querySelectorAll('.sortable-item').forEach((item, index) => {
                        order.push(item.dataset.id);
                    });
                    
                    fetch('{{ route("admin.slider.order") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ order: order })
                    });
                }
            });
        }
    });
</script>
@endpush
@endsection
