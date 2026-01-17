<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index()
    {
        $items = $this->cartService->getItems();
        $total = $this->cartService->getTotal();

        return view('cart.index', compact('items', 'total'));
    }

    public function store(AddToCartRequest $request)
    {
        try {

            $product = Product::findOrFail($request->product_id);
           $this->cartService->addItem($product, $request->quantity ?? 1);

            return redirect()
                ->back()
                ->with('success', 'Product added to cart');
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function update(UpdateCartRequest $request, CartItem $cartItem)
    {
        try {
            $this->cartService->updateQuantity($cartItem, $request->quantity);

            return redirect()
                ->route('cart.index')
                ->with('success', 'Cart updated');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(CartItem $cartItem)
    {
        $this->cartService->removeItem($cartItem);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from cart');
    }
}