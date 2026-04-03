<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\PickYourPackConfig;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PickYourPackController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $configs = PickYourPackConfig::active()->get();
        $currentSelection = Session::get('pick_pack_selection', []);
        $selectedConfigId = Session::get('pick_pack_config_id');
        $currentConfig = $selectedConfigId ? PickYourPackConfig::find($selectedConfigId) : null;

        $books = Book::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('author')
            ->latest()
            ->get();

        return view('frontend.pick-your-pack.index', compact(
            'configs', 
            'books', 
            'currentSelection',
            'currentConfig'
        ));
    }

    public function selectConfig(Request $request)
    {
        $config = PickYourPackConfig::findOrFail($request->config_id);
        Session::forget('pick_pack_selection');
        Session::put('pick_pack_config_id', $config->id);
        
        return redirect()->route('pick-your-pack.index');
    }

    public function addBook(Request $request)
    {
        $configId = Session::get('pick_pack_config_id');
        $config = PickYourPackConfig::find($configId);
        $selection = Session::get('pick_pack_selection', []);

        if (!$config) {
            return response()->json(['error' => 'Please select a pack first'], 400);
        }

        $bookId = $request->book_id;
        
        if (count($selection) >= $config->book_count) {
            return response()->json(['error' => 'You have reached the maximum number of books for this pack'], 400);
        }

        if (in_array($bookId, $selection)) {
            return response()->json(['error' => 'This book is already in your selection'], 400);
        }

        $selection[] = $bookId;
        Session::put('pick_pack_selection', $selection);

        return response()->json([
            'success' => true,
            'count' => count($selection),
            'remaining' => $config->book_count - count($selection)
        ]);
    }

    public function removeBook(Request $request)
    {
        $bookId = $request->book_id;
        $selection = Session::get('pick_pack_selection', []);

        $selection = array_filter($selection, function($id) use ($bookId) {
            return $id != $bookId;
        });

        Session::put('pick_pack_selection', array_values($selection));

        $configId = Session::get('pick_pack_config_id');
        $config = PickYourPackConfig::find($configId);

        return response()->json([
            'success' => true,
            'count' => count($selection),
            'remaining' => $config ? $config->book_count - count($selection) : 0
        ]);
    }

    public function clearSelection()
    {
        Session::forget('pick_pack_selection');
        Session::forget('pick_pack_config_id');

        return redirect()->route('pick-your-pack.index');
    }

    public function addToCart()
    {
        $configId = Session::get('pick_pack_config_id');
        $config = PickYourPackConfig::find($configId);
        $selection = Session::get('pick_pack_selection', []);

        if (!$config) {
            return redirect()->back()->with('error', 'Please select a pack option first.');
        }

        if (count($selection) != $config->book_count) {
            return redirect()->back()->with('error', "Please select exactly {$config->book_count} books.");
        }

        $books = Book::whereIn('id', $selection)->get();

        $this->cartService->addPickYourPackToCart($config, $books);

        Session::forget('pick_pack_selection');
        Session::forget('pick_pack_config_id');

        return redirect()->route('cart.index')->with('success', 'Your custom book pack has been added to cart!');
    }
}
