<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        Product $product
    ){
        $request->validate([
            'rating'=>'required',
            'comment'=>'required'
        ]);

        Review::create([
            'product_id'=>$product->id,
            'customer_name'=>auth()->user()->name,
            'rating'=>$request->rating,
            'comment'=>$request->comment
        ]);

        return back()->with(
            'success',
            'Review berhasil'
        );
    }
}