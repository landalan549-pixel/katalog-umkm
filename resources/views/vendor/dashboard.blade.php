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

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <div>
            @include('vendor.sidebar')
        </div>

        <div class="lg:col-span-3">

            <div class="card-box p-6 mb-8">
                <div class="flex justify-between items-center gap-5 flex-wrap">
                    <div>
                        <h1 class="section-title mb-2">Dashboard Vendor</h1>
                        <p class="small-muted">Kelola toko, produk, pesanan, review, rating, dan statistik UMKM kamu.</p>
                    </div>

                    @if(!$store)
                        <a href="{{ route('vendor.store.create') }}" class="btn-green">
                            Buat Toko Sekarang
                        </a>
                    @else
                        <div class="flex gap-3 flex-wrap">
                            <a href="{{ route('vendor.store.edit') }}" class="btn-outline-green">
                                Edit Toko
                            </a>

                            <a href="{{ route('vendor.orders.index') }}" class="btn-outline-green">
                                Pesanan Masuk
                            </a>

                            <a href="{{ route('vendor.products.create') }}" class="btn-green">
                                + Tambah Produk
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            @if(!$store)

                <div class="card-box p-10 text-center">
                    <div style="font-size:70px;margin-bottom:20px;">🏪</div>

                    <h2 class="text-3xl font-black mb-3">Kamu belum punya toko</h2>

                    <p class="text-gray-500 mb-6">
                        Buat toko dulu agar bisa menambahkan produk.
                    </p>

                    <a href="{{ route('vendor.store.create') }}" class="btn-green">
                        Buat Toko
                    </a>
                </div>

            @else

                <div class="card-box p-6 mb-8 overflow-hidden">
                    @if($store->banner)
                        <div style="height:190px;border-radius:24px;background-image:url('{{ asset($store->banner) }}');background-size:cover;background-position:center;margin-bottom:24px;"></div>
                    @else
                        <div style="height:190px;border-radius:24px;background:linear-gradient(135deg,#064e3b,#03ac0e,#86efac);margin-bottom:24px;"></div>
                    @endif

                    <div class="flex justify-between items-center gap-5 flex-wrap">
                        <div class="flex items-center gap-5 flex-wrap">

                            @if($store->logo)
                                <img src="{{ asset($store->logo) }}"
                                     style="width:100px;height:100px;object-fit:cover;border-radius:28px;">
                            @else
                                <div style="width:100px;height:100px;border-radius:28px;background:#dcfce7;display:flex;align-items:center;justify-content:center;font-size:42px;">
                                    🏪
                                </div>
                            @endif

                            <div>
                                <h2 class="text-3xl font-black">
                                    {{ $store->name ?? '-' }}
                                </h2>

                                <p class="text-gray-500">
                                    {{ $store->city ?? '-' }} • Pemilik: {{ $store->owner ?? '-' }}
                                </p>

                                <p class="mt-2">
                                    {{ $store->description ?? '-' }}
                                </p>

                                <div class="mt-3 flex gap-3 flex-wrap">
                                    <span class="small-muted">⭐ {{ $averageRating ?? 0 }} / 5</span>
                                    <span class="small-muted">💬 {{ $totalReviews ?? 0 }} Review</span>

                                    @if($store->whatsapp)
                                        <span class="small-muted">📱 {{ $store->whatsapp }}</span>
                                    @endif

                                    @if($store->open_time || $store->close_time)
                                        <span class="small-muted">
                                            🕒 {{ $store->open_time ?? '-' }} - {{ $store->close_time ?? '-' }}
                                        </span>
                                    @endif
                                </div>

                                @if($store->address)
                                    <p class="small-muted mt-2">📍 {{ $store->address }}</p>
                                @endif

                                <div class="mt-4">
                                    <a href="{{ route('vendor.store.edit') }}" class="btn-outline-green">
                                        Edit Data Toko
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                    <div class="card-box p-6">
                        <h3 class="text-gray-500 font-bold">Total Produk</h3>
                        <p class="text-4xl font-black text-green-600">
                            {{ $totalProducts ?? 0 }}
                        </p>
                    </div>

                    <div class="card-box p-6">
                        <h3 class="text-gray-500 font-bold">Total Pesanan</h3>
                        <p class="text-4xl font-black text-green-600">
                            {{ $totalOrders ?? 0 }}
                        </p>
                    </div>

                    <div class="card-box p-6">
                        <h3 class="text-gray-500 font-bold">Total Review</h3>
                        <p class="text-4xl font-black text-green-600">
                            {{ $totalReviews ?? 0 }}
                        </p>
                    </div>

                    <div class="card-box p-6">
                        <h3 class="text-gray-500 font-bold">Pendapatan</h3>
                        <p class="text-2xl font-black text-green-600">
                            Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    <div class="card-box p-6">
                        <h3 class="text-xl font-black mb-4">Statistik Status Produk</h3>

                        <div style="max-width:340px;margin:auto;">
                            <canvas id="vendorChart"></canvas>
                        </div>
                    </div>

                    <div class="card-box p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-black">Pesanan Terbaru</h3>

                            <a href="{{ route('vendor.orders.index') }}" class="text-green-600 font-bold">
                                Lihat Semua
                            </a>
                        </div>

                        @forelse($latestOrders as $order)
                            <div class="border-b py-3">
                                <div class="font-black">
                                    Order #{{ $order->id }}
                                </div>

                                <div class="small-muted">
                                    👤 {{ $order->customer_name ?? $order->user->name ?? 'Customer' }}
                                </div>

                                <div class="small-muted">
                                    Status: {{ ucfirst($order->status ?? 'pending') }}
                                </div>

                                <div class="small-muted">
                                    {{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada pesanan.</p>
                        @endforelse
                    </div>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                    <div class="card-box p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-black">Review Terbaru</h3>

                            <a href="{{ route('vendor.reviews') }}" class="text-green-600 font-bold">
                                Lihat Semua
                            </a>
                        </div>

                        @forelse($latestReviews as $review)
                            <div class="border-b py-3">
                                <div class="font-black">
                                    {{ $review->product->name ?? 'Produk dihapus' }}
                                </div>

                                <div class="text-yellow-500">
                                    {!! str_repeat('★', $review->rating ?? 0) !!}
                                    {!! str_repeat('☆', 5 - ($review->rating ?? 0)) !!}
                                </div>

                                <p class="text-gray-600 text-sm">
                                    {{ $review->comment ?? '-' }}
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada review.</p>
                        @endforelse
                    </div>

                    <div class="card-box p-6">
                        <h3 class="text-xl font-black mb-4">Ringkasan Produk</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between border-b pb-2">
                                <span>Produk Aktif</span>
                                <strong>{{ $activeProducts ?? 0 }}</strong>
                            </div>

                            <div class="flex justify-between border-b pb-2">
                                <span>Produk Draft</span>
                                <strong>{{ $draftProducts ?? 0 }}</strong>
                            </div>

                            <div class="flex justify-between border-b pb-2">
                                <span>Stok Habis</span>
                                <strong>{{ $emptyStockProducts ?? 0 }}</strong>
                            </div>

                            <div class="flex justify-between border-b pb-2">
                                <span>Rating Rata-rata</span>
                                <strong>⭐ {{ $averageRating ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-box p-6 mb-6">
                    <form action="{{ route('vendor.dashboard') }}" method="GET">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="search-input"
                                   placeholder="Cari produk...">

                            <select name="category_id" class="search-input">
                                <option value="">Semua Kategori</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="status" class="search-input">
                                <option value="">Semua Status</option>
                                <option value="aktif" @selected(request('status') == 'aktif')>Aktif</option>
                                <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                                <option value="habis" @selected(request('status') == 'habis')>Habis</option>
                            </select>

                            <button class="btn-green" type="submit">
                                Filter
                            </button>

                        </div>
                    </form>
                </div>

                <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
                    <div>
                        <h2 class="section-title">Produk Saya</h2>
                        <p class="small-muted">Tambah, edit, hapus, cari, dan filter produk milik toko kamu.</p>
                    </div>

                    <a href="{{ route('vendor.products.create') }}" class="btn-green">
                        + Tambah Produk
                    </a>
                </div>

                @if($products->count() > 0)

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                        @foreach($products as $product)

                            <div class="product-card h-full flex flex-col bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300">

                                @if($product->image)
                                    <img src="{{ asset($product->image) }}"
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-lg">
                                        Tidak ada foto
                                    </div>
                                @endif

                                <div class="p-4 flex flex-col flex-1">

                                    <h3 class="font-black text-slate-800 line-clamp-2 min-h-[48px]">
                                        {{ $product->name }}
                                    </h3>

                                    <div class="text-green-600 text-xl font-black mt-2">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>

                                    <div class="small-muted mt-2">
                                        {{ $product->category->name ?? 'Tanpa kategori' }}
                                    </div>

                                    <div class="small-muted mt-1">
                                        📦 Stok: {{ $product->stock }}
                                    </div>

                                    <div class="mt-3">
                                        @if($product->status == 'aktif')
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                Aktif
                                            </span>
                                        @elseif($product->status == 'draft')
                                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                                Draft
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                Habis
                                            </span>
                                        @endif
                                    </div>

                                    <div class="text-yellow-500 mt-3 text-lg">
                                        {{ $product->rating_stars ?? '☆☆☆☆☆' }}
                                    </div>

                                    <div class="small-muted mt-1">
                                        ⭐ {{ $product->average_rating ?? 0 }}
                                        • {{ $product->total_review ?? 0 }}
                                        review
                                    </div>

                                    <div class="flex gap-2 mt-auto pt-5">

                                        <a href="{{ route('vendor.products.edit', $product) }}"
                                           class="btn-outline-green flex-1 text-center text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('vendor.products.destroy', $product) }}"
                                              method="POST"
                                              class="flex-1">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin hapus produk ini?')"
                                                    class="btn-green w-full text-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>

                @else

                    <div class="card-box p-12 text-center">

                        <div style="font-size:80px">
                            📦
                        </div>

                        <h3 class="text-3xl font-black mt-4">
                            Produk Belum Ada
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Tambahkan produk pertama untuk toko kamu.
                        </p>

                        <a href="{{ route('vendor.products.create') }}"
                           class="btn-green mt-5 inline-block">
                            Tambah Produk
                        </a>

                    </div>

                @endif

            @endif

        </div>

    </div>

</div>

@if($store)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('vendorChart');

    const activeProducts = Number("{{ $activeProducts ?? 0 }}");
    const draftProducts = Number("{{ $draftProducts ?? 0 }}");
    const emptyStockProducts = Number("{{ $emptyStockProducts ?? 0 }}");

    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Produk Aktif', 'Draft', 'Stok Habis'],
                datasets: [{
                    data: [
                        activeProducts,
                        draftProducts,
                        emptyStockProducts
                    ],
                    backgroundColor: ['#03ac0e', '#facc15', '#ef4444'],
                    borderWidth: 0
                }]
            }
        });
    }
</script>
@endif

@endsection