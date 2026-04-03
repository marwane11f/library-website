@extends('admin.layouts.app')

@section('title', 'Reviews - Admin')

@section('header', 'Reviews')

@section('content')
<div class="card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Book</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">User</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Rating</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Review</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Status</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Date</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6">
                    <a href="{{ route('books.show', $review->book->slug) }}" class="font-medium hover:text-gold transition" style="color: #C9A227;">{{ $review->book->title }}</a>
                </td>
                <td class="py-5 px-6 text-navy">{{ $review->user->name }}</td>
                <td class="py-5 px-6">
                    <div class="flex text-gold">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star" style="color: #E8D5A3;"></i>
                            @endif
                        @endfor
                    </div>
                </td>
                <td class="py-5 px-6 max-w-xs truncate text-warm-gray">{{ $review->content ?? '-' }}</td>
                <td class="py-5 px-6">
                    <span class="px-4 py-2 rounded-full text-xs font-semibold {{ $review->is_approved ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $review->is_approved ? 'Approved' : 'Pending' }}
                    </span>
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $review->created_at->format('M d, Y') }}</td>
                <td class="py-5 px-6">
                    @if(!$review->is_approved)
                        <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-lg mr-2 transition hover:scale-110" title="Approve" style="background: rgba(22, 163, 74, 0.1); color: #16a34a;">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline">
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
    {{ $reviews->links() }}
</div>
@endsection
