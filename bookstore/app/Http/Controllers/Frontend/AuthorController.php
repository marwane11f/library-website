<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::active()->withCount('books')->paginate(12);
        return view('frontend.authors.index', compact('authors'));
    }

    public function show($slug)
    {
        $author = Author::where('slug', $slug)->firstOrFail();
        $books = $author->books()->active()->with(['author', 'category'])->latest()->paginate(12);

        return view('frontend.authors.show', compact('author', 'books'));
    }
}
