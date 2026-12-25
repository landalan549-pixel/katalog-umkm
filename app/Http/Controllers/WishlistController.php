<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id',auth()->id())
            ->get();

        return view(
            'customer.wishlist',
            compact('wishlists')
        );
    }

    public function add($id)
    {
        $exists = Wishlist::where('user_id',auth()->id())
            ->where('product_id',$id)
            ->first();

        if(!$exists){
            Wishlist::create([
                'user_id'=>auth()->id(),
                'product_id'=>$id
            ]);
        }

        return back()->with(
            'success',
            'Masuk wishlist'
        );
    }

    public function delete($id)
    {
        Wishlist::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Wishlist dihapus'
        );
    }
}