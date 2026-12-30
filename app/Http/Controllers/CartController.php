<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Show Logged-In User Cart & WhatsApp Checkout Form
     */
    public function index()
    {
        $cartItems = Cart::with(['product.category', 'product.images'])
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn($item) => $item->product !== null);

        $subtotal = $cartItems->sum(fn($item) => $item->product->sale_price * $item->quantity);
        $totalMrp = $cartItems->sum(fn($item) => $item->product->mrp_price * $item->quantity);
        $totalSavings = max(0, $totalMrp - $subtotal);

        return view('cart.index', compact('cartItems', 'subtotal', 'totalMrp', 'totalSavings'));
    }

    /**
     * Add Product to Cart (Protected by auth middleware)
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:50',
        ]);

        $product = Product::where('id', $request->product_id)->where('status', 1)->firstOrFail();
        $qtyToAdd = (int) ($request->quantity ?? 1);

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity = min(50, $cartItem->quantity + $qtyToAdd);
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $qtyToAdd,
            ]);
        }

        if ($request->expectsJson()) {
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
            return response()->json([
                'status' => true,
                'message' => $product->name . ' (' . $product->formatted_packing . ') added to cart!',
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', $product->name . ' (' . $product->formatted_packing . ') added to cart!');
    }

    /**
     * Increase / Decrease Cart Quantity (Supports AJAX & Standard POST)
     */
    public function updateQuantity(Request $request, $id)
    {
        $cartItem = Cart::with('product')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $action = $request->input('action'); // 'increase', 'decrease', or explicit 'quantity'

        if ($action === 'increase') {
            $cartItem->quantity = min(50, $cartItem->quantity + 1);
            $cartItem->save();
        } elseif ($action === 'decrease') {
            if ($cartItem->quantity > 1) {
                $cartItem->quantity -= 1;
                $cartItem->save();
            } else {
                // Keep minimum 1 (or remove via delete button)
                $cartItem->quantity = 1;
                $cartItem->save();
            }
        } elseif ($request->filled('quantity')) {
            $qty = max(1, min(50, (int) $request->quantity));
            $cartItem->quantity = $qty;
            $cartItem->save();
        }

        // Recalculate cart totals
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        $grandTotal = $cartItems->sum(fn($item) => $item->product ? $item->product->sale_price * $item->quantity : 0);
        $totalMrp = $cartItems->sum(fn($item) => $item->product ? $item->product->mrp_price * $item->quantity : 0);
        $totalSavings = max(0, $totalMrp - $grandTotal);
        $cartCount = $cartItems->sum('quantity');
        $itemSubtotal = $cartItem->product->sale_price * $cartItem->quantity;

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'quantity' => $cartItem->quantity,
                'item_subtotal' => number_format($itemSubtotal, 2),
                'grand_total' => number_format($grandTotal, 2),
                'total_mrp' => number_format($totalMrp, 2),
                'total_savings' => number_format($totalSavings, 2),
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', 'Cart quantity updated.');
    }

    /**
     * Remove Item from Cart
     */
    public function remove($id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    /**
     * Direct WhatsApp Checkout: Builds itemized order message and redirects to wa.me
     */
    public function whatsappCheckout(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'customer_city' => 'required|string|max:100',
            'customer_pincode' => 'nullable|string|max:15',
            'order_note' => 'nullable|string|max:500',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn($item) => $item->product !== null);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        // Save latest delivery details on user profile for next order
        $user = Auth::user();
        $user->update([
            'phone' => $validated['customer_phone'],
            'address' => $validated['customer_address'],
            'city' => $validated['customer_city'],
            'pincode' => $validated['customer_pincode'] ?? $user->pincode,
        ]);

        $shopName = config('shop.name', 'DesiKisan Organics');
        $whatsappNumber = preg_replace('/[^0-9]/', '', config('shop.whatsapp_number', '919876543210'));

        $lines = [];
        $lines[] = "Hello *{$shopName}*, I would like to place a new order:";
        $lines[] = "--------------------------------";
        $lines[] = "*Customer Details:*";
        $lines[] = "Name: {$validated['customer_name']}";
        $lines[] = "Phone: {$validated['customer_phone']}";
        $lines[] = "Email: {$user->email}";
        $addressLine = $validated['customer_address'] . ', ' . $validated['customer_city'];
        if (!empty($validated['customer_pincode'])) {
            $addressLine .= ' - ' . $validated['customer_pincode'];
        }
        $lines[] = "Address: {$addressLine}";
        $lines[] = "--------------------------------";
        $lines[] = "*Order Items:*";

        $grandTotal = 0;
        $index = 1;
        foreach ($cartItems as $item) {
            $product = $item->product;
            $lineTotal = $product->sale_price * $item->quantity;
            $grandTotal += $lineTotal;

            $lines[] = "{$index}. *{$product->name}* ({$product->formatted_packing})";
            $lines[] = "   Qty: {$item->quantity} x Rs. " . number_format($product->sale_price, 2) . " = Rs. " . number_format($lineTotal, 2);
            $index++;
        }

        $lines[] = "--------------------------------";
        $lines[] = "*Total Payable: Rs. " . number_format($grandTotal, 2) . "*";

        if (!empty($validated['order_note'])) {
            $lines[] = "Note: {$validated['order_note']}";
        }

        $lines[] = "";
        $lines[] = "Please confirm my order and delivery time. Thank you!";

        // Optional: Clear cart if user checked 'clear_cart'
        if ($request->boolean('clear_cart')) {
            Cart::where('user_id', Auth::id())->delete();
        }

        $encodedMessage = urlencode(implode("\n", $lines));
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";

        return redirect()->away($whatsappUrl);
    }
}
