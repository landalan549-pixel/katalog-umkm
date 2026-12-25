<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('customer.cart', compact('carts'));
    }

    public function add($id)
    {
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $cart->increment('qty');
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'qty' => 1
            ]);
        }

        return back()->with('success','Produk masuk cart');
    }

    public function delete($id)
    {
        Cart::findOrFail($id)->delete();

        return back()->with('success','Cart dihapus');
    }
}