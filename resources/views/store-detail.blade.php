@extends('layouts.app')

@section('content')
<div class="market-container py-8">

    <div class="card-box p-0 mb-8 overflow-hidden">
        @if($store->banner)
            <div style="height:240px;background-image:url('{{ asset($store->banner) }}');background-size:cover;background-position:center;"></div>
        @else
            <div style="height:240px;background:linear-gradient(135deg,#064e3b,#03ac0e,#86efac);"></div>
        @endif

        <div class="p-6 flex items-center gap-5">
            @if($store->logo)
                <img src="{{ asset($store->logo) }}" style="width:110px;height:110px;object-fit:cover;border-radius:28px;margin-top:-70px;border:5px solid white;">
            @else
                <div style="width:110px;height:110px;border-radius:28px;background:#dcfce7;display:flex;align-items:center;justify-content:center;font-size:44px;margin-top:-70px;border:5px solid white;">
                    🏪
                </div>
            @endif

            <div>
                <h1 class="text-4xl font-black">{{ $store->name }}</h1>
                <p class="text-gray-500">{{ $store->city }} • Pemilik: {{ $store->owner }}</p>
                <p class="mt-2">{{ $store->description }}</p>

                <div class="flex gap-4 flex-wrap mt-3">
                    <span class="small-muted">⭐ {{ $store->averageRating() }} / 5</span>
                    <span class="small-muted">💬 {{ $store->totalReviews() }} Review</span>

                    @if($store->whatsapp)
                        <span class="small-muted">📱 {{ $store->whatsapp }}</span>
                    @endif

                    @if($store->open_time || $store->close_time)
                        <span class="small-muted">🕒 {{ $store->open_time ?? '-' }} - {{ $store->close_time ?? '-' }}</span>
                    @endif
                </div>

                @if($store->address)
                    <p class="small-muted mt-2">📍 {{ $store->address }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-5">
        <div>
            <h2 class="section-title">Produk dari {{ $store->name }}</h2>
            <p class="small-muted">Lihat semua produk yang tersedia di toko ini.</p>
        </div>
    </div>

    @if($store->products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($store->products as $product)
                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-gray-900">
                    <div class="product-card">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="product-img">
                        @else
                            <div class="product-img flex items-center justify-center">Tidak ada foto</div>
                        @endif

                        <div class="p-3">
                            <div class="product-title">{{ $product->name }}</div>

                            <div class="price mt-2">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <div class="small-muted mt-1">{{ $product->category->name }}</div>

                            <div class="small-muted mt-1">
                                ⭐ {{ $product->averageRating() }} | {{ $product->reviews->count() }} review
                            </div>

                            <div class="text-yellow-500 mt-1">
                                {{ $product->ratingStars() }}
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="card-box p-10 text-center">
            <h3 class="text-2xl font-black mb-2">Belum ada produk</h3>
            <p class="text-gray-500">Toko ini belum menambahkan produk.</p>
        </div>
    @endif

</div>
@endsection