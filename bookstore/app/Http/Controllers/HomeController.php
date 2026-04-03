<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\PickYourPackConfig;
use App\Models\SliderBook;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::active()->featured()->with(['author', 'category'])->take(8)->get();
        
        $sliderBooks = SliderBook::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        if ($sliderBooks->isEmpty()) {
            $sliderBooks = SliderBook::with(['book.author', 'book.category'])
                ->whereHas('book', function($q) {
                    $q->where('is_active', true);
                })
                ->orderBy('order')
                ->get();
        }
        
        $bestsellers = Book::active()->bestsellers()->with(['author', 'category'])->take(8)->get();
        $newArrivals = Book::active()->newArrivals()->with(['author', 'category'])->latest()->take(8)->get();
        $categories = Category::active()->withCount('books')->get();
        $packConfigs = PickYourPackConfig::active()->get();

        return view('frontend.home.index', compact(
            'featuredBooks',
            'sliderBooks',
            'bestsellers',
            'newArrivals',
            'categories',
            'packConfigs'
        ));
    }
}
