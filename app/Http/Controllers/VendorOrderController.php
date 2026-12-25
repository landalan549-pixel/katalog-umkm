<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class VendorOrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PESANAN MASUK
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $orders = Order::with(
            'items.product.store',
            'user'
        )
        ->latest()
        ->get();

        return view(
            'vendor.orders.index',
            compact('orders')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DIPROSES
    |--------------------------------------------------------------------------
    */

    public function process(Order $order)
    {
        $order->update([
            'status'=>'diproses'
        ]);

        return back()->with(
            'success',
            'Pesanan diproses'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DIKIRIM
    |--------------------------------------------------------------------------
    */

    public function shipped(Order $order)
    {
        $order->update([
            'status'=>'dikirim'
        ]);

        return back()->with(
            'success',
            'Pesanan dikirim'
        );
    }
}