<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        if ($this->cartService->getItemCount() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = $this->cartService->getCartItems();
        $subtotal = $this->cartService->getSubtotal();
        $couponDiscount = $this->cartService->getCouponDiscount();
        $shippingCost = $this->cartService->getShippingCost();
        $tax = $this->cartService->getTax();
        $total = $this->cartService->getTotal();

        return view('frontend.checkout.index', compact(
            'cartItems',
            'subtotal',
            'couponDiscount',
            'shippingCost',
            'tax',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'payment_method' => 'required|string',
        ]);

        $cartItems = $this->cartService->getCartItems();

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = Order::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'order_number' => Order::generateOrderNumber(),
            'status' => 'pending',
            'subtotal' => $this->cartService->getSubtotal(),
            'shipping_cost' => $this->cartService->getShippingCost(),
            'tax' => $this->cartService->getTax(),
            'total' => $this->cartService->getTotal(),
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'shipping_name' => $request->shipping_name,
            'shipping_email' => $request->shipping_email,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_zip' => $request->shipping_zip,
            'shipping_country' => $request->shipping_country,
            'notes' => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $item['book_id'],
                'title' => $item['title'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        $couponCode = session('coupon_code');
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon) {
                $coupon->increment('used_count');
            }
        }

        $this->cartService->clearCart();
        $this->cartService->removeCoupon();

        return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');
    }

    public function success($orderId)
    {
        $order = Order::with('items.book')->findOrFail($orderId);

        return view('frontend.checkout.success', compact('order'));
    }
}
