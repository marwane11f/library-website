<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'book'])->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        $book = $review->book;
        $avgRating = Review::where('book_id', $book->id)->where('is_approved', true)->avg('rating');
        $ratingCount = Review::where('book_id', $book->id)->where('is_approved', true)->count();
        $book->update(['rating' => $avgRating, 'rating_count' => $ratingCount]);

        return back()->with('success', 'Review approved!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted!');
    }
}
