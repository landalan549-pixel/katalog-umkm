@extends('layouts.app')

@section('content')

<div class="market-container py-8">

    @if(session('success'))
        <div class="card-box p-4 mb-5 text-green-700 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="card-box p-4 mb-5 text-red-600 font-bold">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

        <!-- IMAGE -->
        <div class="card-box p-5">

            @if($product->image)

                <img
                    src="{{ asset($product->image) }}"
                    class="w-full rounded-3xl object-cover"
                    style="height:500px;">

            @else

                <div
                    class="rounded-3xl bg-slate-100 flex items-center justify-center"
                    style="height:500px;font-size:80px">
                    📦
                </div>

            @endif

        </div>

        <!-- DETAIL -->
        <div class="card-box p-8">

            <!-- CATEGORY -->
            <span
                class="inline-block px-4 py-2 rounded-full bg-green-100 text-green-700 font-black mb-4">
                {{ $product->category->name ?? 'Tanpa Kategori' }}
            </span>

            <!-- TITLE -->
            <h1 class="text-4xl font-black mb-3">
                {{ $product->name ?? 'Produk' }}
            </h1>

            <!-- PRICE -->
            <div class="price text-4xl mb-4">
                Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
            </div>

            <!-- STATS -->
            <div class="flex flex-wrap gap-3 mb-5">

                <div class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-bold">
                    ⭐ {{ $product->average_rating ?? 0 }} / 5
                </div>

                <div class="px-4 py-2 rounded-full bg-slate-100 text-slate-600 font-bold">
                    💬 {{ $product->reviews->count() }} Review
                </div>

                <div class="px-4 py-2 rounded-full bg-green-100 text-green-700 font-bold">
                    📦 Stok {{ $product->stock ?? 0 }}
                </div>

            </div>

            <!-- STAR -->
            <div class="text-yellow-400 text-4xl mb-6">
                {{ $product->rating_stars ?? '☆☆☆☆☆' }}
            </div>

            <!-- DESC -->
            <div class="border-t border-b py-5 mb-6">

                <h3 class="font-black text-xl mb-3">
                    Deskripsi
                </h3>

                <p class="text-slate-600 leading-8">
                    {{ $product->description ?? 'Belum ada deskripsi produk.' }}
                </p>

            </div>

            <!-- BUTTON -->
            @auth

                <div class="flex gap-3 flex-wrap mb-6">

                    <!-- CART -->
                    <form
                        action="{{ route('cart.add', $product->id) }}"
                        method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="btn-green px-6 py-3 rounded-2xl font-black">
                            🛒 Keranjang
                        </button>

                    </form>

                    <!-- WISHLIST -->
                    <form
                        action="{{ route('wishlist.add', $product->id) }}"
                        method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="btn-outline-green px-6 py-3 rounded-2xl font-black">
                            ❤ Wishlist
                        </button>

                    </form>

                </div>

            @else

                <a
                    href="{{ route('login') }}"
                    class="btn-green">
                    Login untuk membeli
                </a>

            @endauth

            <!-- STORE -->
            <div class="card-box p-5 bg-green-50">

                <div class="flex items-center gap-4">

                    @if($product->store && $product->store->logo)

                        <img
                            src="{{ asset($product->store->logo) }}"
                            class="w-20 h-20 rounded-2xl object-cover">

                    @else

                        <div
                            class="w-20 h-20 rounded-2xl bg-green-200 flex items-center justify-center text-3xl">
                            🏪
                        </div>

                    @endif

                    <div>

                        <h3 class="font-black text-lg">
                            {{ $product->store->name ?? 'Toko tidak tersedia' }}
                        </h3>

                        <p class="text-slate-500 text-sm">
                            {{ $product->store->city ?? '-' }}
                        </p>

                        @if($product->store)
                            <a
                                href="{{ route('stores.show', $product->store) }}"
                                class="text-green-600 font-bold mt-2 inline-block">
                                Kunjungi Toko →
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- REVIEW -->
    <div class="card-box p-8">

        <div class="flex justify-between items-center mb-6">

            <div>
                <h2 class="section-title">
                    Review Pembeli
                </h2>

                <p class="text-slate-500">
                    Pengalaman pembeli terhadap produk.
                </p>
            </div>

            <div class="text-yellow-400 text-5xl">
                ⭐
            </div>

        </div>

        <!-- FORM -->
        @auth

            <div class="card-box p-6 bg-slate-50 mb-8">

                <h3 class="font-black text-lg mb-4">
                    Beri Penilaian
                </h3>

                <form
                    action="{{ route('products.review', $product) }}"
                    method="POST">

                    @csrf

                    <!-- RATING -->
                    <div class="mb-5">

                        <label class="font-bold">
                            Rating
                        </label>

                        <select
                            name="rating"
                            class="search-input mt-2"
                            required>

                            <option value="5">⭐⭐⭐⭐⭐ Sangat Bagus</option>
                            <option value="4">⭐⭐⭐⭐ Bagus</option>
                            <option value="3">⭐⭐⭐ Cukup</option>
                            <option value="2">⭐⭐ Kurang</option>
                            <option value="1">⭐ Buruk</option>

                        </select>

                    </div>

                    <!-- COMMENT -->
                    <div class="mb-5">

                        <label class="font-bold">
                            Komentar
                        </label>

                        <textarea
                            name="comment"
                            rows="4"
                            class="search-input mt-2"
                            placeholder="Bagikan pengalamanmu..."
                            required></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn-green">
                        Kirim Review
                    </button>

                </form>

            </div>

        @else

            <div class="card-box p-6 bg-slate-50 mb-8 text-center">

                <h3 class="font-black text-lg mb-3">
                    Login untuk memberi review
                </h3>

                <a href="{{ route('login') }}" class="btn-green">
                    Login
                </a>

            </div>

        @endauth

        <!-- REVIEW LIST -->
        @forelse($product->reviews as $review)

            <div class="border border-green-100 rounded-3xl p-5 mb-5">

                <div class="flex justify-between gap-4 flex-wrap">

                    <div>

                        <h4 class="font-black text-lg">
                            {{ $review->customer_name ?? $review->user->name ?? 'Customer' }}
                        </h4>

                        <div class="text-yellow-400 text-xl mt-1">
                            {!! str_repeat('★', $review->rating ?? 0) !!}
                            {!! str_repeat('☆', 5 - ($review->rating ?? 0)) !!}
                        </div>

                    </div>

                    <span class="text-sm text-slate-500">
                        {{ $review->created_at ? $review->created_at->format('d M Y') : '-' }}
                    </span>

                </div>

                <p class="mt-4 text-slate-600 leading-7">
                    {{ $review->comment ?? '-' }}
                </p>

                <!-- REPLY -->
                @if($review->vendor_reply)

                    <div class="mt-5 bg-green-50 border border-green-200 rounded-2xl p-4">

                        <strong class="text-green-700">
                            Balasan Vendor
                        </strong>

                        <p class="mt-2 text-slate-600">
                            {{ $review->vendor_reply }}
                        </p>

                    </div>

                @endif

            </div>

        @empty

            <div class="text-center py-10">

                <div style="font-size:70px">
                    ⭐
                </div>

                <h3 class="font-black text-xl mt-3">
                    Belum Ada Review
                </h3>

                <p class="text-slate-500">
                    Jadilah pembeli pertama.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection