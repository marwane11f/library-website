<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use Illuminate\Http\Request;

class PackController extends Controller
{
    public function index()
    {
        $packs = Pack::active()
            ->with(['books' => function($query) {
                $query->select('books.id', 'books.title', 'books.image');
            }])
            ->latest()
            ->paginate(12);

        return view('frontend.packs.index', compact('packs'));
    }

    public function show($slug)
    {
        $pack = Pack::active()
            ->where('slug', $slug)
            ->with('books')
            ->firstOrFail();

        return view('frontend.packs.show', compact('pack'));
    }
}
