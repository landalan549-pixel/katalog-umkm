<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->category;
        $search = $request->search;

        $stores = Store::with('products.reviews')->get();
        $categories = Category::all();

        $products = Product::with(['store', 'category', 'reviews'])
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhereHas('store', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
            })
            ->latest()
            ->get();

        $selectedCategory = $categoryId ? Category::find($categoryId) : null;

        return view('home', compact(
            'stores',
            'products',
            'categories',
            'selectedCategory',
            'search'
        ));
    }

    public function storeDetail(Store $store)
    {
        $store->load('products.reviews', 'products.category');

        return view('store-detail', compact('store'));
    }

    public function productDetail(Product $product)
    {
        $product->load(['store', 'category', 'reviews']);

        return view('product-detail', compact('product'));
    }

    public function review(Request $request, Product $product)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        Review::create([
            'product_id' => $product->id,
            'customer_name' => $request->customer_name,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review berhasil ditambahkan.');
    }
}