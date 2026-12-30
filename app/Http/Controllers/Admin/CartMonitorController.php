<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;

class CartMonitorController extends Controller
{
    /**
     * Lists all customers who currently have items in their cart
     * so the shop owner can follow up on WhatsApp.
     */
    public function index()
    {
        $usersWithCarts = User::whereHas('cartItems')
            ->with(['cartItems.product'])
            ->latest()
            ->paginate(12);

        return view('admin.carts.index', compact('usersWithCarts'));
    }

    public function clearUserCart(User $user)
    {
        Cart::where('user_id', $user->id)->delete();
        return back()->with('success', 'Cleared cart for ' . $user->name . '.');
    }
}
