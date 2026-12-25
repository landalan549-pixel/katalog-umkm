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

            <!-- HEADER -->
            <div class="card-box p-6 mb-6">

                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-4xl font-black text-slate-800">
                            Pesanan Saya
                        </h1>

                        <p class="text-slate-500 mt-2">
                            Riwayat pembelian dan tracking pesanan.
                        </p>
                    </div>

                    <div
                        class="
w-16 h-16
rounded-3xl
bg-green-100
flex items-center justify-center
text-3xl
">

                        📦

                    </div>

                </div>

            </div>

            @forelse($orders as $order)

            <div
                class="
card-box
rounded-3xl
overflow-hidden
mb-6
border
border-green-100
hover:shadow-xl
transition
">

                <!-- TOP -->
                <div
                    class="
p-5
bg-gradient-to-r
from-green-50
to-white
border-b
">

                    <div class="flex justify-between flex-wrap gap-3">

                        <div>

                            <h2 class="font-black text-2xl">
                                Order #{{ $order->id }}
                            </h2>

                            <p class="text-slate-500 mt-1">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </p>

                        </div>

                        <div>

                            @if($order->status=='pending')

                            <span
                                class="
bg-yellow-100
text-yellow-700
px-4 py-2
rounded-full
font-bold
">

                                ⏳ Pending

                            </span>

                            @endif

                        </div>

                    </div>

                </div>


                <!-- ITEMS -->
                <div class="p-5">

                    @foreach($order->items as $item)

                    <div
                        class="
flex
flex-col
md:flex-row
gap-5
items-center
border
border-slate-100
rounded-3xl
p-4
mb-4
bg-slate-50
">

                        <!-- IMG -->
                        <img
                            src="{{ asset($item->product->image ?? '') }}"
                            class="
w-24
h-24
object-cover
rounded-2xl
">

                        <!-- INFO -->
                        <div class="flex-1">

                            <h3 class="font-black text-xl">
                                {{ $item->product->name }}
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Qty {{ $item->qty }}
                            </p>

                            <div class="text-green-600 font-bold mt-1">
                                Rp {{ number_format($item->price) }}
                            </div>

                            @if($item->product->store)

                            <p class="text-sm text-slate-400 mt-2">
                                🏪 {{ $item->product->store->name }}
                            </p>

                            @endif

                            <a
                                href="{{ route('products.show',$item->product) }}"
                                class="
inline-block
mt-3
text-green-600
font-bold
">

                                Lihat Produk →

                            </a>

                        </div>

                        <!-- SUBTOTAL -->
                        <div class="text-right">

                            <p class="text-slate-400 text-sm">
                                Subtotal
                            </p>

                            <div class="price text-2xl">
                                Rp {{ number_format($item->price * $item->qty) }}
                            </div>

                        </div>

                    </div>

                    @endforeach


                    <!-- PROGRESS -->
                    <div
                        class="
bg-green-50
rounded-3xl
p-4
mt-5
">

                        <div
                            class="
flex
justify-between
text-sm
font-bold
text-green-700
">

                            <div>⏳ Pending</div>
                            <div>⚙ Diproses</div>
                            <div>🚚 Dikirim</div>
                            <div>✔ Selesai</div>

                        </div>

                        <div
                            class="
h-3
rounded-full
bg-green-200
mt-3
overflow-hidden
">

                            <div
                                class="
h-full
bg-green-500
w-1/4
rounded-full
"></div>

                        </div>

                    </div>

                </div>


                <!-- FOOTER -->
                <div
                    class="
bg-slate-50
border-t
p-5
">

                    <div
                        class="
flex
flex-col
md:flex-row
justify-between
items-center
gap-4
">

                        <div>

                            <p class="text-slate-500">
                                Total Pembayaran
                            </p>

                            <div class="price text-3xl">
                                Rp {{ number_format($order->total_price) }}
                            </div>

                        </div>

                        <a
                            href="{{ route('home') }}"
                            class="
btn-green
px-7
py-3
rounded-2xl
font-black
">

                            Belanja Lagi

                        </a>

                    </div>

                </div>

            </div>

            @empty

            <div class="card-box p-10 text-center">

                <div style="font-size:70px">
                    📦
                </div>

                <h2 class="font-black text-3xl mt-4">
                    Belum Ada Pesanan
                </h2>

                <p class="text-slate-500 mt-2">
                    Mulai checkout untuk melihat pesanan.
                </p>

                <a
                    href="{{ route('home') }}"
                    class="
btn-green
inline-block
mt-5
">

                    Mulai Belanja

                </a>

            </div>

            @endforelse

        </div>

    </div>
</div>

@endsection