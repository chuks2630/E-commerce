<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CartService
{
    private function getCartIdentifier(): array
    {
        if (auth()->check()) {
            return ['user_id' => auth()->id(), 'session_id' => null];
        }
        
        return ['user_id' => null, 'session_id' => session()->getId()];
    }

    public function getItems(): Collection
    {
        $identifier = $this->getCartIdentifier();
        
        return CartItem::forCart($identifier['user_id'], $identifier['session_id'])
            ->with('product')
            ->get();
    }

    public function addItem(Product $product, int $quantity = 1): CartItem
    {
        if (!$product->is_available) {
            throw new \RuntimeException('Product is not available');
        }

        if ($product->stock < $quantity) {
            throw new \RuntimeException('Insufficient stock');
        }

        $identifier = $this->getCartIdentifier();

        return CartItem::updateOrCreate(
            array_merge($identifier, ['product_id' => $product->id]),
            ['quantity' => DB::raw("quantity + {$quantity}")]
        );
    }

    public function updateQuantity(CartItem $cartItem, int $quantity): CartItem
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than 0');
        }

        if ($cartItem->product->stock < $quantity) {
            throw new \RuntimeException('Insufficient stock');
        }

        $cartItem->update(['quantity' => $quantity]);
        return $cartItem->fresh();
    }

    public function removeItem(CartItem $cartItem): void
    {
        $cartItem->delete();
    }

    public function getTotal(): float
    {
        return $this->getItems()->sum('subtotal');
    }

    public function getItemCount(): int
    {
        return $this->getItems()->sum('quantity');
    }

    public function clear(): void
    {
        $identifier = $this->getCartIdentifier();
        CartItem::forCart($identifier['user_id'], $identifier['session_id'])->delete();
    }

    public function mergeGuestCart(int $userId, string $sessionId): void
    {
        DB::transaction(function () use ($userId, $sessionId) {
            $guestItems = CartItem::forSession($sessionId)->get();

            foreach ($guestItems as $guestItem) {
                $existingItem = CartItem::forUser($userId)
                    ->where('product_id', $guestItem->product_id)
                    ->first();

                if ($existingItem) {
                    $existingItem->increment('quantity', $guestItem->quantity);
                } else {
                    $guestItem->update([
                        'user_id' => $userId,
                        'session_id' => null,
                    ]);
                }
            }

            CartItem::forSession($sessionId)->delete();
        });
    }
}