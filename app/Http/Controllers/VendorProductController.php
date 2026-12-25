<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorProductController extends Controller
{
    public function dashboard(Request $request)
    {
        $store = Store::where('user_id', Auth::id())->first();

        $categories = Category::all();

        $products = collect();
        $totalProducts = 0;
        $totalReviews = 0;
        $averageRating = 0;
        $activeProducts = 0;
        $draftProducts = 0;
        $emptyStockProducts = 0;
        $latestReviews = collect();
        $latestOrders = collect();
        $totalOrders = 0;
        $totalIncome = 0;

        if ($store) {
            $query = $store->products()
                ->with(['category', 'reviews', 'store'])
                ->when($request->search, function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                })
                ->when($request->category_id, function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                })
                ->when($request->status, function ($q) use ($request) {
                    $q->where('status', $request->status);
                })
                ->latest();

            $products = $query->paginate(10)->withQueryString();

            $allProducts = $store->products()
                ->with(['reviews', 'category', 'store'])
                ->get();

            $totalProducts = $allProducts->count();

            $totalReviews = $allProducts->sum(function ($product) {
                return $product->reviews->count();
            });

            $averageRating = round(
                $allProducts->avg(function ($product) {
                    return $product->average_rating ?? 0;
                }) ?? 0,
                1
            );

            $activeProducts = $allProducts->where('status', 'aktif')->count();
            $draftProducts = $allProducts->where('status', 'draft')->count();

            $emptyStockProducts = $allProducts->filter(function ($product) {
                return $product->stock <= 0;
            })->count();

            $latestReviews = Review::with(['product', 'product.store'])
                ->whereHas('product', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                })
                ->latest()
                ->take(5)
                ->get();

            $latestOrders = Order::with(['user', 'items.product.store'])
                ->whereHas('items.product', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                })
                ->latest()
                ->take(5)
                ->get();

            $totalOrders = Order::whereHas('items.product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })->count();

            $totalIncome = Order::where('status', 'completed')
                ->whereHas('items.product', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                })
                ->with(['items.product'])
                ->get()
                ->sum(function ($order) use ($store) {
                    return $order->items
                        ->filter(function ($item) use ($store) {
                            return $item->product && $item->product->store_id == $store->id;
                        })
                        ->sum(function ($item) {
                            return $item->price * ($item->qty ?? $item->quantity ?? 1);
                        });
                });
        }

        return view('vendor.dashboard', compact(
            'store',
            'products',
            'categories',
            'totalProducts',
            'totalReviews',
            'averageRating',
            'activeProducts',
            'draftProducts',
            'emptyStockProducts',
            'latestReviews',
            'latestOrders',
            'totalOrders',
            'totalIncome'
        ));
    }

    public function orders()
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $orders = Order::with(['user', 'items.product.store'])
            ->whereHas('items.product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })
            ->latest()
            ->paginate(10);

        return view('vendor.orders.index', compact('store', 'orders'));
    }

    public function processOrder(Order $order)
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $this->checkOrderOwner($order, $store);

        $order->update([
            'status' => 'diproses',
        ]);

        return back()->with('success', 'Pesanan berhasil diproses.');
    }

    public function shippedOrder(Order $order)
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $this->checkOrderOwner($order, $store);

        $order->update([
            'status' => 'dikirim',
        ]);

        return back()->with('success', 'Pesanan berhasil dikirim.');
    }

    public function reviews()
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $reviews = Review::with(['product', 'product.store'])
            ->whereHas('product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })
            ->latest()
            ->paginate(10);

        return view('vendor.reviews', compact('store', 'reviews'));
    }

    public function replyReview(Request $request, Review $review)
    {
        $request->validate([
            'vendor_reply' => 'required|max:1000',
        ]);

        $review->update([
            'vendor_reply' => $request->vendor_reply,
            'vendor_replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan berhasil');
    }

    public function createStore()
    {
        $store = Store::where('user_id', Auth::id())->first();

        if ($store) {
            return redirect()
                ->route('vendor.dashboard')
                ->with('success', 'Kamu sudah memiliki toko.');
        }

        return view('vendor.create-store');
    }

    public function storeStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string',
            'whatsapp' => 'nullable|string|max:20',
            'open_time' => 'nullable',
            'close_time' => 'nullable',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $oldStore = Store::where('user_id', Auth::id())->first();

        if ($oldStore) {
            return redirect()
                ->route('vendor.dashboard')
                ->with('success', 'Kamu sudah memiliki toko.');
        }

        if (!file_exists(public_path('uploads/stores'))) {
            mkdir(public_path('uploads/stores'), 0777, true);
        }

        $data = [
            'user_id' => Auth::id(),
            'name' => $request->name,
            'owner' => $request->owner,
            'city' => $request->city,
            'address' => $request->address,
            'whatsapp' => $request->whatsapp,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'description' => $request->description,
        ];

        if ($request->hasFile('logo')) {
            $logo = time() . '_logo.' . $request->logo->extension();
            $request->logo->move(public_path('uploads/stores'), $logo);
            $data['logo'] = 'uploads/stores/' . $logo;
        }

        if ($request->hasFile('banner')) {
            $banner = time() . '_banner.' . $request->banner->extension();
            $request->banner->move(public_path('uploads/stores'), $banner);
            $data['banner'] = 'uploads/stores/' . $banner;
        }

        Store::create($data);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Toko berhasil dibuat');
    }

    public function editStore()
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        return view('vendor.store.edit', compact('store'));
    }

    public function updateStore(Request $request)
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string',
            'whatsapp' => 'nullable|string|max:20',
            'open_time' => 'nullable',
            'close_time' => 'nullable',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if (!file_exists(public_path('uploads/stores'))) {
            mkdir(public_path('uploads/stores'), 0777, true);
        }

        $data = [
            'name' => $request->name,
            'owner' => $request->owner,
            'city' => $request->city,
            'address' => $request->address,
            'whatsapp' => $request->whatsapp,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'description' => $request->description,
        ];

        if ($request->hasFile('logo')) {
            $logo = time() . '_logo.' . $request->logo->extension();
            $request->logo->move(public_path('uploads/stores'), $logo);
            $data['logo'] = 'uploads/stores/' . $logo;
        }

        if ($request->hasFile('banner')) {
            $banner = time() . '_banner.' . $request->banner->extension();
            $request->banner->move(public_path('uploads/stores'), $banner);
            $data['banner'] = 'uploads/stores/' . $banner;
        }

        $store->update($data);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Toko berhasil diperbarui');
    }

    public function create()
    {
        $categories = Category::all();

        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'status' => 'required',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (!file_exists(public_path('uploads/products'))) {
            mkdir(public_path('uploads/products'), 0777, true);
        }

        $image = time() . '_' . $request->image->getClientOriginalName();

        $request->image->move(public_path('uploads/products'), $image);

        Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
            'description' => $request->description,
            'image' => 'uploads/products/' . $image,
        ]);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Produk berhasil ditambah');
    }

    public function edit(Product $product)
    {
        $this->checkProductOwner($product);

        $categories = Category::all();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->checkProductOwner($product);

        $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'status' => 'required',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (!file_exists(public_path('uploads/products'))) {
            mkdir(public_path('uploads/products'), 0777, true);
        }

        $data = $request->only([
            'category_id',
            'name',
            'price',
            'stock',
            'status',
            'description',
        ]);

        if ($request->hasFile('image')) {
            $image = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('uploads/products'), $image);
            $data['image'] = 'uploads/products/' . $image;
        }

        $product->update($data);

        return redirect()
            ->route('vendor.dashboard')
            ->with('success', 'Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        $this->checkProductOwner($product);

        $product->delete();

        return back()->with('success', 'Produk dihapus');
    }

    private function checkProductOwner(Product $product)
    {
        $store = Store::where('user_id', Auth::id())->first();

        if (!$store || $product->store_id != $store->id) {
            abort(403, 'Produk bukan milik toko kamu.');
        }
    }

    private function checkOrderOwner(Order $order, Store $store)
    {
        $isOwner = $order->items()
            ->whereHas('product', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })
            ->exists();

        if (!$isOwner) {
            abort(403, 'Pesanan ini bukan milik toko kamu.');
        }
    }
}