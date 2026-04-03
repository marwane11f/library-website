<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Models\Book;
use App\Models\Pack;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cartItems = $this->cartService->getCartItems();
        $subtotal = $this->cartService->getSubtotal();
        $couponDiscount = $this->cartService->getCouponDiscount();
        $shippingCost = $this->cartService->getShippingCost();
        $tax = $this->cartService->getTax();
        $total = $this->cartService->getTotal();

        return view('frontend.cart.index', compact(
            'cartItems',
            'subtotal',
            'couponDiscount',
            'shippingCost',
            'tax',
            'total'
        ));
    }

    public function add(Request $request)
    {
        if ($request->has('pack_id')) {
            $pack = Pack::with('books')->findOrFail($request->pack_id);
            $this->cartService->addPackToCart($pack);

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Pack added to cart']);
            }
            
            return redirect()->route('cart.index')->with('success', 'Pack added to cart successfully!');
        }

        $book = Book::findOrFail($request->book_id);
        $quantity = $request->quantity ?? 1;

        if ($book->stock < $quantity) {
            return back()->with('error', 'Not enough stock available.');
        }

        $this->cartService->addToCart($book, $quantity);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Book added to cart']);
        }

        return redirect()->route('cart.index')->with('success', 'Book added to cart successfully!');
    }

    public function update(Request $request)
    {
        $this->cartService->updateQuantity($request->book_id, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function remove(Request $request)
    {
        if ($request->has('pack_id')) {
            $this->cartService->removePackFromCart($request->pack_id);
            return redirect()->route('cart.index')->with('success', 'Pack removed from cart!');
        }

        if ($request->has('pick_pack_key')) {
            $this->cartService->removePickYourPackFromCart($request->pick_pack_key);
            return redirect()->route('cart.index')->with('success', 'Custom pack removed from cart!');
        }

        $this->cartService->removeFromCart($request->book_id);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        $this->cartService->clearCart();

        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }

    public function applyCoupon(Request $request)
    {
        $coupon = $this->cartService->applyCoupon($request->code);

        if ($coupon) {
            return redirect()->route('cart.index')->with('success', 'Coupon applied successfully!');
        }

        return redirect()->route('cart.index')->with('error', 'Invalid or expired coupon code.');
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();

        return redirect()->route('cart.index')->with('success', 'Coupon removed!');
    }

    public function count()
    {
        return response()->json(['count' => $this->cartService->getItemCount()]);
    }
}
