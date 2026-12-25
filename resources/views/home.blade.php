@extends('layouts.app')

@section('content')

<div class="market-container py-10">

    <!-- HERO -->
    <section class="hero mb-10">

        <div class="relative z-10 grid lg:grid-cols-2 gap-10 items-center">

            <!-- LEFT -->
            <div>

                <div
                    class="
inline-flex
items-center
gap-2
px-5
py-3
rounded-full
bg-white/20
backdrop-blur
font-bold
mb-5">

                    🛍 Marketplace Produk Lokal

                </div>

                <h1
                    class="
text-5xl
lg:text-7xl
font-black
leading-tight
mb-5">

                    Belanja Produk
                    <br>
                    UMKM Lokal

                </h1>

                <p
                    class="
text-xl
text-green-50
leading-relaxed
max-w-2xl
mb-7">

                    Temukan produk makanan, fashion,
                    kerajinan dan produk lokal
                    terbaik dari toko UMKM terpercaya.

                </p>

                <a
                    href="#produk"
                    class="
inline-flex
items-center
gap-2
px-8
py-4
rounded-full
bg-white
text-green-700
font-black
shadow-2xl
hover:scale-105
transition">

                    🛒 Mulai Belanja

                </a>

            </div>


            <!-- RIGHT -->
            <div
                class="
bg-white/15
backdrop-blur-xl
rounded-[40px]
p-8
border
border-white/20
shadow-2xl">

                <h2
                    class="
text-4xl
font-black
mb-6">

                    UMKMMarket

                </h2>

                <div class="space-y-4 text-xl">

                    <div>✅ Banyak toko UMKM</div>
                    <div>✅ Produk lokal berkualitas</div>
                    <div>✅ Rating & review pembeli</div>
                    <div>✅ Vendor kelola toko</div>

                </div>

            </div>

        </div>

    </section>


    <!-- CATEGORY -->
    <section class="card-box p-7 mb-10">

        <div class="flex justify-between items-center mb-6">

            <h2 class="section-title">
                Kategori Pilihan
            </h2>

            @if($selectedCategory)

            <a
                href="{{ route('home') }}"
                class="btn-outline-green">

                Semua

            </a>

            @endif

        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">

            @foreach($categories as $category)

            @php

            $icons=[
            'Makanan'=>'🍜',
            'Minuman'=>'☕',
            'Fashion'=>'👕',
            'Kerajinan'=>'🎁',
            'Elektronik'=>'📱',
            'Kecantikan'=>'🌿'
            ];

            $isActive=
            request('category')
            ==
            $category->id;

            @endphp

            <a
                href="{{ route('home',['category'=>$category->id]) }}#produk"
                class="
category-box
{{ $isActive ? 'category-active':'' }}">

                <div class="text-4xl mb-3">
                    {{ $icons[$category->name] ?? '🏪' }}
                </div>

                <div class="font-bold">
                    {{ $category->name }}
                </div>

            </a>

            @endforeach

            <a
                href="{{ route('home') }}"
                class="category-box">

                <div class="text-4xl mb-3">
                    🏪
                </div>

                <div class="font-bold">
                    Semua
                </div>

            </a>

        </div>

    </section>


    <!-- STORE -->
    <section class="card-box p-7 mb-10">

        <div class="flex justify-between mb-6">

            <h2 class="section-title">
                Toko UMKM
            </h2>

            <div class="text-green-600 font-black">
                {{ $stores->count() }} Toko
            </div>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($stores as $store)

            <div class="store-card">

                <div class="store-icon">
                    🏪
                </div>

                <h3 class="text-2xl font-black mb-2">
                    {{ $store->name }}
                </h3>

                <p class="small-muted mb-2">
                    {{ $store->city }}
                    •
                    {{ $store->products->count() }}
                    Produk
                </p>

                <p class="text-slate-500 mb-5 line-clamp-2">
                    {{ $store->description }}
                </p>

                <a
                    href="{{ route('stores.show',$store) }}"
                    class="btn-green w-full">

                    Lihat Toko

                </a>

            </div>

            @endforeach

        </div>

    </section>


    <!-- PRODUK -->
    <section id="produk">

        <div class="flex justify-between mb-6">

            <h2 class="section-title">

                @if($selectedCategory)

                Produk
                {{ $selectedCategory->name }}

                @else

                Rekomendasi Produk

                @endif

            </h2>

            <div class="text-green-600 font-black">
                {{ $products->count() }} Produk
            </div>

        </div>

        @if($products->count())

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">

            @foreach($products as $product)

            <a
                href="{{ route('products.show',$product) }}"
                class="block">

                <div class="product-card">

                    <img
                        src="{{ str_starts_with($product->image,'http')
? $product->image
: asset($product->image) }}"
                        class="product-img">

                    <div class="p-4">

                        <h3 class="product-title">
                            {{ $product->name }}
                        </h3>

                        <div class="price mt-2">

                            Rp
                            {{ number_format($product->price,0,',','.') }}

                        </div>

                        <div class="small-muted mt-1">

                            📍
                            {{ $product->store->city }}

                        </div>

                        <div
                            class="
flex
items-center
justify-between
mt-3">

                            <div
                                class="
px-3
py-1
rounded-full
bg-yellow-50
text-yellow-600
font-bold
text-sm">

                                ⭐ {{ $product->average_rating }}

                            </div>

                            <div
                                class="
text-xs
text-slate-400">

                                {{ $product->total_review }}
                                review

                            </div>

                        </div>

                    </div>

                </div>

            </a>

            @endforeach

        </div>

        @else

        <div class="card-box p-12 text-center">

            <div class="text-6xl mb-4">
                📦
            </div>

            <h3 class="text-3xl font-black mb-2">
                Produk belum tersedia
            </h3>

            <p class="text-slate-400 mb-5">
                Belum ada produk untuk kategori ini.
            </p>

            <a
                href="{{ route('home') }}"
                class="btn-green">

                Lihat Semua

            </a>

        </div>

        @endif

    </section>

</div>

@endsection