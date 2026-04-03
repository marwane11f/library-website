<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Pack;
use App\Models\PickYourPackConfig;
use App\Models\Coupon;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $sessionKey = 'cart';

    public function getCart(): array
    {
        return Session::get($this->sessionKey, []);
    }

    public function addToCart(Book $book, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $bookId = $book->id;

        if (isset($cart[$bookId])) {
            $cart[$bookId]['quantity'] += $quantity;
        } else {
            $cart[$bookId] = [
                'type' => 'book',
                'book_id' => $book->id,
                'title' => $book->title,
                'price' => $book->current_price,
                'image' => $book->image,
                'quantity' => $quantity,
            ];
        }

        Session::put($this->sessionKey, $cart);
    }

    public function addPackToCart(Pack $pack): void
    {
        $cart = $this->getCart();
        $packKey = 'pack_' . $pack->id;

        if (!isset($cart[$packKey])) {
            $cart[$packKey] = [
                'type' => 'pack',
                'pack_id' => $pack->id,
                'title' => $pack->name,
                'price' => $pack->price,
                'image' => $pack->image,
                'quantity' => 1,
                'books' => $pack->books->pluck('id')->toArray(),
            ];
        }

        Session::put($this->sessionKey, $cart);
    }

    public function addPickYourPackToCart(PickYourPackConfig $config, $books): void
    {
        $cart = $this->getCart();
        $packKey = 'pickpack_' . time();

        $cart[$packKey] = [
            'type' => 'pick_your_pack',
            'config_id' => $config->id,
            'config_name' => $config->name,
            'book_count' => $config->book_count,
            'title' => $config->name,
            'description' => "Pick {$config->book_count} books for {$config->price}",
            'price' => $config->price,
            'image' => null,
            'quantity' => 1,
            'books' => $books->pluck('id')->toArray(),
        ];

        Session::put($this->sessionKey, $cart);
    }

    public function updateQuantity(int $bookId, int $quantity): void
    {
        $cart = $this->getCart();

        if (isset($cart[$bookId])) {
            if ($quantity <= 0) {
                unset($cart[$bookId]);
            } else {
                $cart[$bookId]['quantity'] = $quantity;
            }
            Session::put($this->sessionKey, $cart);
        }
    }

    public function removeFromCart(int $bookId): void
    {
        $cart = $this->getCart();
        unset($cart[$bookId]);
        Session::put($this->sessionKey, $cart);
    }

    public function removePackFromCart(int $packId): void
    {
        $cart = $this->getCart();
        unset($cart['pack_' . $packId]);
        Session::put($this->sessionKey, $cart);
    }

    public function removePickYourPackFromCart(string $packKey): void
    {
        $cart = $this->getCart();
        unset($cart[$packKey]);
        Session::put($this->sessionKey, $cart);
    }

    public function clearCart(): void
    {
        Session::forget($this->sessionKey);
    }

    public function getCartItems(): array
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $key => $item) {
            if ($item['type'] === 'book') {
                $book = Book::find($item['book_id']);
                if ($book) {
                    $items[$key] = array_merge($item, [
                        'stock' => $book->stock,
                        'max_quantity' => $book->stock,
                    ]);
                }
            } elseif ($item['type'] === 'pack') {
                $pack = Pack::with('books')->find($item['pack_id']);
                if ($pack) {
                    $items[$key] = array_merge($item, [
                        'books' => $pack->books,
                    ]);
                }
            } elseif ($item['type'] === 'pick_your_pack') {
                $books = Book::whereIn('id', $item['books'])->get();
                if ($books->count() > 0) {
                    $items[$key] = array_merge($item, [
                        'books' => $books,
                    ]);
                }
            }
        }

        return $items;
    }

    public function getSubtotal(): float
    {
        $cart = $this->getCart();
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return $subtotal;
    }

    public function getItemCount(): int
    {
        $cart = $this->getCart();
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    public function applyCoupon(string $code): ?Coupon
    {
        $coupon = Coupon::where('code', $code)->first();

        if ($coupon && $coupon->isValid()) {
            Session::put('coupon_code', $code);
            return $coupon;
        }

        return null;
    }

    public function getCouponDiscount(): float
    {
        $couponCode = Session::get('coupon_code');

        if (!$couponCode) {
            return 0;
        }

        $coupon = Coupon::where('code', $couponCode)->first();

        if (!$coupon) {
            return 0;
        }

        return $coupon->calculateDiscount($this->getSubtotal());
    }

    public function removeCoupon(): void
    {
        Session::forget('coupon_code');
    }

    public function getShippingCost(): float
    {
        $subtotal = $this->getSubtotal() - $this->getCouponDiscount();
        return $subtotal >= 50 ? 0 : 5.99;
    }

    public function getTax(): float
    {
        $subtotal = $this->getSubtotal() - $this->getCouponDiscount();
        return round($subtotal * 0.08, 2);
    }

    public function getTotal(): float
    {
        return $this->getSubtotal() - $this->getCouponDiscount() + $this->getShippingCost() + $this->getTax();
    }
}
