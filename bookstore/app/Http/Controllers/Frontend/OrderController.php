<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->where('user_id', Auth::id())->latest()->paginate(10);
        return view('frontend.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.book')->where('user_id', Auth::id())->findOrFail($id);
        return view('frontend.orders.show', compact('order'));
    }

    public function review(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string|max:1000',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($request->order_id);
        $hasPurchased = $order->items()->where('book_id', $request->book_id)->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'You can only review books you have purchased.');
        }

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
            ],
            [
                'rating' => $request->rating,
                'title' => $request->title,
                'content' => $request->content,
                'is_approved' => false,
            ]
        );

        $book = Book::find($request->book_id);
        $avgRating = Review::where('book_id', $book->id)->where('is_approved', true)->avg('rating');
        $ratingCount = Review::where('book_id', $book->id)->where('is_approved', true)->count();
        $book->update(['rating' => $avgRating, 'rating_count' => $ratingCount]);

        return back()->with('success', 'Thank you for your review!');
    }
}
