<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('book')->where('user_id', Auth::id())->get();
        return view('frontend.wishlist.index', compact('wishlists'));
    }

    public function store(Request $request)
    {
        $book = Book::findOrFail($request->book_id);

        $exists = Wishlist::where('user_id', Auth::id())->where('book_id', $book->id)->exists();

        if ($exists) {
            return back()->with('error', 'Book already in wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
        ]);

        return back()->with('success', 'Book added to wishlist!');
    }

    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $wishlist->delete();

        return back()->with('success', 'Book removed from wishlist!');
    }
}
