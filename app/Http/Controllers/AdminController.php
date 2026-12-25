<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $totalVendors =
            User::where('role','vendor')->count();

        $totalCustomers =
            User::where('role','customer')->count();

        $totalProducts =
            Product::count();

        $totalOrders =
            Order::count();

        $totalReviews =
            Review::count();

        $totalIncome =
            Order::where(
                'status',
                'completed'
            )->sum('total_price');

        $latestProducts =
            Product::latest()
            ->take(5)
            ->get();

        $latestVendors =
            User::where(
                'role',
                'vendor'
            )
            ->latest()
            ->take(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalVendors',
                'totalCustomers',
                'totalProducts',
                'totalOrders',
                'totalReviews',
                'totalIncome',
                'latestProducts',
                'latestVendors'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VENDORS
    |--------------------------------------------------------------------------
    */

    public function vendors(Request $request)
    {
        $vendors =
            User::where('role','vendor')
            ->when(
                $request->search,
                function ($q) use ($request) {

                    $q->where(
                        'name',
                        'like',
                        '%' .
                        $request->search .
                        '%'
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return view(
            'admin.vendors',
            compact('vendors')
        );
    }

    public function deleteVendor(User $user)
    {
        $user->delete();

        return back()
            ->with(
                'success',
                'Vendor dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CUSTOMERS
    |--------------------------------------------------------------------------
    */

    public function customers(Request $request)
    {
        $customers =
            User::where(
                'role',
                'customer'
            )
            ->when(
                $request->search,
                function ($q) use ($request) {

                    $q->where(
                        'name',
                        'like',
                        '%' .
                        $request->search .
                        '%'
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return view(
            'admin.customers',
            compact('customers')
        );
    }

    public function deleteCustomer(User $user)
    {
        $user->delete();

        return back()
            ->with(
                'success',
                'Customer dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCTS
    |--------------------------------------------------------------------------
    */

    public function products(Request $request)
    {
        $products =
            Product::with(
                'store',
                'category'
            )
            ->when(
                $request->search,
                function ($q) use ($request) {

                    $q->where(
                        'name',
                        'like',
                        '%' .
                        $request->search .
                        '%'
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return view(
            'admin.products',
            compact(
                'products'
            )
        );
    }

    public function productStatus(
        Request $request,
        Product $product
    ) {
        $request->validate([
            'status' =>
            'required|in:pending,approved,rejected'
        ]);

        $product->update([
            'status' =>
            $request->status
        ]);

        return back()
            ->with(
                'success',
                'Status produk diperbarui.'
            );
    }

    public function deleteProduct(
        Product $product
    ) {
        $product->delete();

        return back()
            ->with(
                'success',
                'Produk dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ORDERS
    |--------------------------------------------------------------------------
    */

    public function orders(Request $request)
    {
        $orders =
            Order::when(
                $request->search,
                function ($q) use ($request) {

                    $q->where(
                        'customer_name',
                        'like',
                        '%' .
                        $request->search .
                        '%'
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return view(
            'admin.orders',
            compact(
                'orders'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORIES
    |--------------------------------------------------------------------------
    */

    public function categories()
    {
        $categories =
            Category::latest()
            ->paginate(10);

        return view(
            'admin.categories',
            compact(
                'categories'
            )
        );
    }

    public function storeCategory(
        Request $request
    ) {
        $request->validate([
            'name' =>
            'required|max:255'
        ]);

        Category::create([
            'name' =>
            $request->name
        ]);

        return back()
            ->with(
                'success',
                'Kategori ditambahkan.'
            );
    }

    public function updateCategory(
        Request $request,
        Category $category
    ) {
        $request->validate([
            'name' =>
            'required|max:255'
        ]);

        $category->update([
            'name' =>
            $request->name
        ]);

        return back()
            ->with(
                'success',
                'Kategori diperbarui.'
            );
    }

    public function deleteCategory(
        Category $category
    ) {
        $category->delete();

        return back()
            ->with(
                'success',
                'Kategori dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | REVIEWS
    |--------------------------------------------------------------------------
    */

    public function reviews()
    {
        $reviews =
            Review::with(
                'product',
                'user'
            )
            ->latest()
            ->paginate(10);

        return view(
            'admin.reviews',
            compact(
                'reviews'
            )
        );
    }

    public function deleteReview(
        Review $review
    ) {
        $review->delete();

        return back()
            ->with(
                'success',
                'Review dihapus.'
            );
    }
}