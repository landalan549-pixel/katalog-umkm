@extends('layouts.app')

@section('content')

<div class="market-container py-8">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <!-- SIDEBAR -->
        <div>
            @include('vendor.sidebar')
        </div>

        <!-- CONTENT -->
        <div class="lg:col-span-3">

            <!-- HEADER -->
            <div class="bg-white rounded-[32px] shadow-xl p-8 mb-8 border border-green-100">

                <div class="flex justify-between items-center flex-wrap gap-4">

                    <div>
                        <h1 class="text-4xl font-black text-slate-900">
                            Pesanan Masuk
                        </h1>

                        <p class="text-slate-500 mt-2">
                            Kelola pesanan customer marketplace UMKM kamu.
                        </p>
                    </div>

                    <div
                        class="
                        w-16 h-16
                        rounded-3xl
                        bg-green-100
                        flex
                        items-center
                        justify-center
                        text-3xl
                        ">
                        🛒
                    </div>

                </div>

            </div>

            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-5 font-bold">
                    {{ session('success') }}
                </div>

            @endif

            @forelse($orders as $order)

                @php
                    $vendorTotal = 0;
                @endphp

                <div
                    class="
                    bg-white
                    rounded-[32px]
                    shadow-lg
                    border
                    border-slate-100
                    mb-8
                    overflow-hidden
                    hover:shadow-2xl
                    transition
                    duration-300
                    ">

                    <!-- TOP ORDER -->
                    <div
                        class="
                        bg-gradient-to-r
                        from-green-600
                        to-emerald-400
                        p-6
                        text-white
                        ">

                        <div class="flex justify-between items-start flex-wrap gap-4">

                            <div>

                                <h2 class="text-2xl font-black">
                                    Order #{{ $order->id }}
                                </h2>

                                <p class="text-green-50 mt-1">
                                    {{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}
                                </p>

                            </div>

                            <div>

                                @if($order->status == 'pending')

                                    <span
                                        class="
                                        bg-yellow-100
                                        text-yellow-700
                                        px-5
                                        py-2
                                        rounded-full
                                        font-black
                                        ">
                                        ⏳ Pending
                                    </span>

                                @elseif($order->status == 'diproses')

                                    <span
                                        class="
                                        bg-blue-100
                                        text-blue-700
                                        px-5
                                        py-2
                                        rounded-full
                                        font-black
                                        ">
                                        ⚙ Diproses
                                    </span>

                                @elseif($order->status == 'dikirim')

                                    <span
                                        class="
                                        bg-purple-100
                                        text-purple-700
                                        px-5
                                        py-2
                                        rounded-full
                                        font-black
                                        ">
                                        🚚 Dikirim
                                    </span>

                                @elseif($order->status == 'completed' || $order->status == 'selesai')

                                    <span
                                        class="
                                        bg-white
                                        text-green-700
                                        px-5
                                        py-2
                                        rounded-full
                                        font-black
                                        ">
                                        ✅ Selesai
                                    </span>

                                @else

                                    <span
                                        class="
                                        bg-white
                                        text-slate-700
                                        px-5
                                        py-2
                                        rounded-full
                                        font-black
                                        ">
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                    <!-- CUSTOMER INFO -->
                    <div
                        class="
                        grid
                        grid-cols-1
                        md:grid-cols-3
                        gap-4
                        p-6
                        bg-slate-50
                        border-b
                        ">

                        <div
                            class="
                            bg-white
                            rounded-3xl
                            p-5
                            border
                            border-slate-100
                            ">

                            <p class="text-slate-400 text-sm font-bold">
                                Customer
                            </p>

                            <h3 class="font-black text-lg text-slate-900">
                                {{ $order->customer_name ?? $order->user->name ?? 'Customer' }}
                            </h3>

                        </div>

                        <div
                            class="
                            bg-white
                            rounded-3xl
                            p-5
                            border
                            border-slate-100
                            ">

                            <p class="text-slate-400 text-sm font-bold">
                                Telepon
                            </p>

                            <h3 class="font-black text-lg text-slate-900">
                                {{ $order->phone ?? $order->user->phone ?? '-' }}
                            </h3>

                        </div>

                        <div
                            class="
                            bg-white
                            rounded-3xl
                            p-5
                            border
                            border-slate-100
                            ">

                            <p class="text-slate-400 text-sm font-bold">
                                Alamat
                            </p>

                            <h3 class="font-black text-lg text-slate-900">
                                {{ $order->address ?? '-' }}
                            </h3>

                        </div>

                    </div>

                    <!-- ITEMS -->
                    <div class="p-6">

                        <h3 class="text-xl font-black mb-5 text-slate-900">
                            Produk Dipesan
                        </h3>

                        <div class="space-y-4">

                            @foreach($order->items as $item)

                                @php
                                    $qty = $item->qty ?? $item->quantity ?? 1;
                                    $subtotal = $item->price * $qty;
                                    $vendorTotal += $subtotal;
                                @endphp

                                <div
                                    class="
                                    flex
                                    flex-col
                                    md:flex-row
                                    gap-5
                                    bg-slate-50
                                    rounded-3xl
                                    p-5
                                    border
                                    border-slate-100
                                    ">

                                    <!-- PRODUCT IMAGE -->
                                    <div
                                        class="
                                        w-full
                                        md:w-36
                                        h-36
                                        bg-white
                                        rounded-3xl
                                        overflow-hidden
                                        flex
                                        items-center
                                        justify-center
                                        ">

                                        @if($item->product && $item->product->image)

                                            <img
                                                src="{{ asset($item->product->image) }}"
                                                class="
                                                w-full
                                                h-full
                                                object-cover
                                                ">

                                        @else

                                            <span class="text-5xl">
                                                📦
                                            </span>

                                        @endif

                                    </div>

                                    <!-- PRODUCT INFO -->
                                    <div class="flex-1">

                                        <h3 class="text-2xl font-black text-slate-900">
                                            {{ $item->product->name ?? 'Produk dihapus' }}
                                        </h3>

                                        <p class="text-slate-500 mt-2">
                                            🏪 {{ $item->product->store->name ?? '-' }}
                                        </p>

                                        <div class="flex gap-3 flex-wrap mt-4">

                                            <span
                                                class="
                                                bg-white
                                                border
                                                border-slate-100
                                                px-4
                                                py-2
                                                rounded-2xl
                                                font-bold
                                                ">
                                                Qty: {{ $qty }}
                                            </span>

                                            <span
                                                class="
                                                bg-white
                                                border
                                                border-slate-100
                                                px-4
                                                py-2
                                                rounded-2xl
                                                font-bold
                                                text-green-600
                                                ">
                                                Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </span>

                                        </div>

                                    </div>

                                    <!-- SUBTOTAL -->
                                    <div class="md:text-right flex md:block justify-between items-center">

                                        <p class="text-slate-400 text-sm font-bold">
                                            Subtotal
                                        </p>

                                        <div class="text-2xl font-black text-green-600">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div
                        class="
                        bg-slate-50
                        border-t
                        p-6
                        ">

                        <div class="flex justify-between items-center flex-wrap gap-5">

                            <div>

                                <p class="text-slate-500 font-bold">
                                    Total Pesanan Vendor
                                </p>

                                <h2 class="text-4xl font-black text-green-600">
                                    Rp {{ number_format($vendorTotal, 0, ',', '.') }}
                                </h2>

                            </div>

                            <!-- ACTION -->
                            <div class="flex gap-3 flex-wrap">

                                @if($order->status == 'pending')

                                    <form
                                        action="{{ route('vendor.orders.process', $order) }}"
                                        method="POST">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="
                                            bg-blue-600
                                            hover:bg-blue-700
                                            text-white
                                            px-6
                                            py-4
                                            rounded-2xl
                                            font-black
                                            shadow-lg
                                            transition
                                            ">
                                            ⚙ Proses Pesanan
                                        </button>

                                    </form>

                                @endif

                                @if($order->status == 'diproses')

                                    <form
                                        action="{{ route('vendor.orders.shipped', $order) }}"
                                        method="POST">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="
                                            bg-purple-600
                                            hover:bg-purple-700
                                            text-white
                                            px-6
                                            py-4
                                            rounded-2xl
                                            font-black
                                            shadow-lg
                                            transition
                                            ">
                                            🚚 Kirim Pesanan
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div
                    class="
                    bg-white
                    rounded-[32px]
                    shadow-xl
                    p-12
                    text-center
                    border
                    border-slate-100
                    ">

                    <div class="text-7xl mb-4">
                        📦
                    </div>

                    <h2 class="text-3xl font-black text-slate-900">
                        Belum Ada Pesanan
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Pesanan customer akan tampil di sini.
                    </p>

                </div>

            @endforelse

            @if(method_exists($orders, 'links'))

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>

            @endif

        </div>

    </div>

</div>

@endsection