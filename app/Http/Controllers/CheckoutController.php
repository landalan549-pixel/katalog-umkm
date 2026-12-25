<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view(
            'customer.checkout',
            compact('carts')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'customer_name' => 'required|max:100',
            'phone' => 'required|max:20',
            'address' => 'required|min:5'
        ]);


        /*
        |--------------------------------------------------------------------------
        | AMBIL CART USER
        |--------------------------------------------------------------------------
        */

        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();


        /*
        |--------------------------------------------------------------------------
        | CART KOSONG
        |--------------------------------------------------------------------------
        */

        if ($carts->isEmpty()) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Cart masih kosong.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | HITUNG TOTAL
        |--------------------------------------------------------------------------
        */

        $total = 0;

        foreach ($carts as $cart) {

            $total +=
                $cart->product->price
                *
                $cart->qty;
        }


        /*
        |--------------------------------------------------------------------------
        | BUAT ORDER BARU
        |--------------------------------------------------------------------------
        */

        $order = Order::create([

            'user_id' => auth()->id(),

            'customer_name' =>
                $request->customer_name,

            'phone' =>
                $request->phone,

            'address' =>
                $request->address,

            'total_price' =>
                $total,

            'status' =>
                'pending'

        ]);


        /*
        |--------------------------------------------------------------------------
        | SIMPAN ORDER ITEM
        |--------------------------------------------------------------------------
        */

        foreach ($carts as $cart) {

            OrderItem::create([

                'order_id' =>
                    $order->id,

                'product_id' =>
                    $cart->product_id,

                'qty' =>
                    $cart->qty,

                'price' =>
                    $cart->product->price

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS CART SETELAH CHECKOUT
        |--------------------------------------------------------------------------
        */

        Cart::where(
            'user_id',
            auth()->id()
        )->delete();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('customer.dashboard')
            ->with(
                'success',
                'Checkout berhasil! Pesanan masuk ke daftar order.'
            );
    }
}