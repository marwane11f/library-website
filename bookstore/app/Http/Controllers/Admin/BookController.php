<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'category'])->latest()->paginate(15);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $authors = Author::active()->get();
        return view('admin.books.create', compact('categories', 'authors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer',
            'publisher' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'language' => 'nullable|string|max:50',
            'format' => 'nullable|in:hardcover,paperback,ebook',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $data = $request->all();
        $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Book created successfully!');
    }

    public function edit(Book $book)
    {
        $categories = Category::active()->get();
        $authors = Author::active()->get();
        return view('admin.books.edit', compact('book', 'categories', 'authors'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer',
            'publisher' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'language' => 'nullable|string|max:50',
            'format' => 'nullable|in:hardcover,paperback,ebook',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $data = $request->all();
        $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($book->image) {
                \Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        if ($book->image) {
            \Storage::disk('public')->delete($book->image);
        }
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Book deleted successfully!');
    }
}
