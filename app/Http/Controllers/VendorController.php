<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function dashboard()
    {
        $store = Store::where('user_id', auth()->id())->first();

        return view('vendor.dashboard', compact('store'));
    }

    public function createStore()
    {
        return view('vendor.create-store');
    }

    public function storeStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'city' => 'required',
            'description' => 'required',
            'logo' => 'required|image',
            'banner' => 'required|image',
        ]);

        $logo = $request->file('logo')->store('stores', 'public');

        $banner = $request->file('banner')->store('stores', 'public');

        Store::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'owner' => auth()->user()->name,
            'city' => $request->city,
            'description' => $request->description,
            'logo' => $logo,
            'banner' => $banner,
        ]);

        return redirect()->route('vendor.dashboard');
    }

    public function createProduct()
    {
        $categories = Category::all();

        return view('vendor.create-product', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'stock' => 'required',
            'description' => 'required',
            'category_id' => 'required',
            'image' => 'required|image',
        ]);

        $store = Store::where('user_id', auth()->id())->first();

        $image = $request->file('image')->store('products', 'public');

        Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $image,
        ]);

        return redirect()->route('vendor.dashboard');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();

        return view('vendor.edit-product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required',
            'stock' => 'required',
            'description' => 'required',
            'category_id' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('vendor.dashboard');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();

        return back();
    }
}