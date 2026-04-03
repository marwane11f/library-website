<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Pack;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackController extends Controller
{
    public function index()
    {
        $packs = Pack::with('books')->latest()->paginate(10);
        return view('admin.packs.index', compact('packs'));
    }

    public function create()
    {
        $books = Book::where('is_active', true)->orderBy('title')->get();
        return view('admin.packs.create', compact('books'));
    }

    public function generateByAuthor($authorId)
    {
        $author = Author::with('books')->findOrFail($authorId);
        $books = $author->books()->where('is_active', true)->get();
        
        if ($books->isEmpty()) {
            return response()->json(['books' => []]);
        }
        
        $totalPrice = $books->sum('current_price');
        $discountedPrice = $totalPrice * 0.85;
        
        return response()->json([
            'packName' => $author->name . ' Collection',
            'description' => 'Explore the world of ' . $author->name . ' with this curated collection of ' . $books->count() . ' books. A 15% discount awaits!',
            'books' => $books->pluck('id'),
            'totalPrice' => $totalPrice,
            'discountedPrice' => $discountedPrice
        ]);
    }

    public function authorsList()
    {
        $authors = Author::whereHas('books', function($query) {
            $query->where('is_active', true);
        })->withCount('books')->orderBy('name')->get();
        
        return response()->json($authors);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'exists:books,id',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except('book_ids', 'image');
        $data['slug'] = Str::slug($request->name) . '-' . time();
        $data['theme_color'] = $request->theme_color ?? '#C9A227';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/packs'), $filename);
            $data['image'] = 'packs/' . $filename;
        }

        $pack = Pack::create($data);
        $pack->books()->attach($request->book_ids);

        return redirect()->route('admin.packs.index')->with('success', 'Pack created successfully!');
    }

    public function edit(Pack $pack)
    {
        $books = Book::where('is_active', true)->orderBy('title')->get();
        return view('admin.packs.edit', compact('pack', 'books'));
    }

    public function update(Request $request, Pack $pack)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'exists:books,id',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except('book_ids', 'image');
        $data['theme_color'] = $request->theme_color ?? '#C9A227';

        if ($request->hasFile('image')) {
            if ($pack->image && file_exists(public_path('storage/' . $pack->image))) {
                unlink(public_path('storage/' . $pack->image));
            }
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/packs'), $filename);
            $data['image'] = 'packs/' . $filename;
        }

        $pack->update($data);
        $pack->books()->sync($request->book_ids);

        return redirect()->route('admin.packs.index')->with('success', 'Pack updated successfully!');
    }

    public function destroy(Pack $pack)
    {
        if ($pack->image && file_exists(public_path('storage/' . $pack->image))) {
            unlink(public_path('storage/' . $pack->image));
        }
        $pack->books()->detach();
        $pack->delete();

        return redirect()->route('admin.packs.index')->with('success', 'Pack deleted successfully!');
    }
}
