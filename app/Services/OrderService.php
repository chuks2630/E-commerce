<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function createFromCart(User $user, array $shippingData): Order
    {
        $cartItems = $this->cartService->getItems();

        if ($cartItems->isEmpty()) {
            throw new \RuntimeException('Cart is empty');
        }

        return DB::transaction(function () use ($user, $cartItems, $shippingData) {
            // Verify stock availability
            foreach ($cartItems as $item) {
                if (!$item->product->is_available || $item->product->stock < $item->quantity) {
                    throw new \RuntimeException("Product {$item->product->name} is no longer available");
                }
            }

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cartItems->sum('subtotal'),
                'shipping_address' => json_encode($shippingData),
                'status' => 'pending',
            ]);

            // Create order items and decrement stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrementStock($item->quantity);
            }

            // Clear cart
            $this->cartService->clear();

            return $order->load('items.product');
        });
    }

    public function updateStatus(Order $order, string $newStatus): bool
    {
        if (!$order->canTransitionTo($newStatus)) {
            throw new \RuntimeException("Cannot transition from {$order->status} to {$newStatus}");
        }

        return DB::transaction(function () use ($order, $newStatus) {
            // If cancelling a paid/pending order, restore stock
            if ($newStatus === 'cancelled' && in_array($order->status, ['pending', 'paid'])) {
                foreach ($order->items as $item) {
                    $item->product->incrementStock($item->quantity);
                }
            }

            return $order->updateStatus($newStatus);
        });
    }

    public function getOrdersForUser(User $user)
    {
        return Order::forUser($user->id)
            ->with('items.product')
            ->latest()
            ->paginate(10);
    }

    public function getAllOrders(?string $status = null)
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if ($status) {
            $query->byStatus($status);
        }

        return $query->paginate(20);
    }
}