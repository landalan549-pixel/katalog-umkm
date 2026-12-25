@extends('layouts.app')

@section('content')

<div class="market-container py-8">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <!-- SIDEBAR -->
        <div>
            @include('customer.sidebar')
        </div>

        <!-- CONTENT -->
        <div class="lg:col-span-3">

            <!-- HERO -->
            <div
                class="rounded-3xl overflow-hidden p-8 mb-6 text-white"
                style="
                    background:linear-gradient(135deg,#03ac0e,#6ee7b7);
                    box-shadow:0 15px 35px rgba(0,0,0,.12);
                ">

                <div class="flex flex-col lg:flex-row items-center justify-between gap-6">

                    <div>

                        <h1 class="text-4xl lg:text-5xl font-black mb-3">
                            Halo {{ Auth::user()->name }} 👋
                        </h1>

                        <p class="text-lg opacity-95 max-w-xl">
                            Temukan produk UMKM terbaik dari berbagai vendor terpercaya dan nikmati pengalaman belanja yang mudah.
                        </p>

                        <a
                            href="{{ route('home') }}"
                            class="inline-block mt-5 px-6 py-3 rounded-2xl bg-white text-green-600 font-black">
                            Mulai Belanja
                        </a>

                    </div>

                    <div style="font-size:90px">
                        🛍️
                    </div>

                </div>

            </div>

            <!-- STATS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                <div class="card-box p-5 text-center">
                    <div style="font-size:30px">🛒</div>

                    <h3 class="text-green-600 font-bold mt-2">
                        Cart
                    </h3>

                    <p class="text-3xl font-black mt-2">
                        {{ \App\Models\Cart::where('user_id', auth()->id())->count() }}
                    </p>
                </div>

                <div class="card-box p-5 text-center">
                    <div style="font-size:30px">📦</div>

                    <h3 class="text-green-600 font-bold mt-2">
                        Orders
                    </h3>

                    <p class="text-3xl font-black mt-2">
                        {{ \App\Models\Order::where('user_id', auth()->id())->count() }}
                    </p>
                </div>

                <div class="card-box p-5 text-center">
                    <div style="font-size:30px">❤</div>

                    <h3 class="text-green-600 font-bold mt-2">
                        Wishlist
                    </h3>

                    <p class="text-3xl font-black mt-2">
                        {{ \App\Models\Wishlist::where('user_id', auth()->id())->count() }}
                    </p>
                </div>

            </div>

            <!-- TOKO -->
            <div class="mb-8">

                <div class="flex justify-between items-center mb-5">

                    <h2 class="section-title">
                        Toko UMKM
                    </h2>

                    <span class="small-muted">
                        Vendor terpercaya
                    </span>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    @forelse(\App\Models\Store::latest()->take(4)->get() as $store)

                        <div class="card-box p-5 hover:shadow-xl transition">

                            <div class="flex items-center gap-4">

                                @if($store->logo)

                                    <img
                                        src="{{ asset($store->logo) }}"
                                        class="w-20 h-20 rounded-2xl object-cover">

                                @else

                                    <div
                                        class="w-20 h-20 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                                        🏪
                                    </div>

                                @endif

                                <div>

                                    <h3 class="font-black text-lg">
                                        {{ $store->name ?? '-' }}
                                    </h3>

                                    <p class="text-slate-500 text-sm">
                                        {{ $store->city ?? '-' }}
                                    </p>

                                    <a
                                        href="{{ route('stores.show', $store) }}"
                                        class="text-green-600 font-bold mt-2 inline-block">
                                        Lihat Toko →
                                    </a>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="card-box p-6 text-center md:col-span-2">
                            <div class="text-5xl mb-3">🏪</div>

                            <h3 class="font-black text-xl">
                                Belum ada toko
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Toko vendor akan tampil di sini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- PRODUK -->
            <div>

                <div class="flex justify-between items-center mb-5">

                    <h2 class="section-title">
                        Produk Terbaru
                    </h2>

                    <span class="small-muted">
                        Multi Vendor
                    </span>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    @forelse(\App\Models\Product::with(['store', 'reviews'])->latest()->take(6)->get() as $product)

                        <a
                            href="{{ route('products.show', $product) }}"
                            class="card-box overflow-hidden hover:shadow-2xl transition block">

                            @if($product->image)

                                <img
                                    src="{{ asset($product->image) }}"
                                    class="w-full h-48 object-cover">

                            @else

                                <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-5xl">
                                    📦
                                </div>

                            @endif

                            <div class="p-4">

                                <h3 class="font-black line-clamp-2">
                                    {{ $product->name ?? 'Produk' }}
                                </h3>

                                <div class="price mt-2">
                                    Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </div>

                                <div class="text-sm text-slate-500 mt-2">
                                    ⭐ {{ $product->average_rating ?? 0 }} / 5
                                </div>

                                <div class="text-green-600 text-sm font-bold mt-1">
                                    {{ $product->store->name ?? 'Toko tidak tersedia' }}
                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="card-box p-8 text-center sm:col-span-2 lg:col-span-3">

                            <div class="text-6xl mb-3">
                                📦
                            </div>

                            <h3 class="font-black text-2xl">
                                Belum ada produk
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Produk terbaru dari vendor akan tampil di sini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection