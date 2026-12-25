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

            <div class="grid lg:grid-cols-2 gap-6">

                @php
                $total=0;
                @endphp

                <!-- PRODUK -->
                <div class="card-box p-6">

                    <div class="flex justify-between items-center mb-6">

                        <div>
                            <h2 class="section-title">
                                Produk Checkout
                            </h2>

                            <p class="text-slate-500">
                                Review produk sebelum beli
                            </p>
                        </div>

                        <div style="font-size:34px">
                            🛒
                        </div>

                    </div>

                    <!-- SCROLL PRODUCT -->
                    <div
                        class="space-y-4"
                        style="
max-height:480px;
overflow-y:auto;
padding-right:6px;
">

                        @foreach($carts as $cart)

                        @php
                        $subtotal=
                        $cart->product->price
                        *
                        $cart->qty;

                        $total+=$subtotal;
                        @endphp

                        <div
                            class="
flex gap-4
border border-green-100
rounded-3xl
p-4
bg-slate-50
hover:shadow-lg
transition
">

                            <!-- IMG -->
                            <img
                                src="{{ asset($cart->product->image) }}"
                                class="
w-24
h-24
object-cover
rounded-2xl
flex-shrink-0
">

                            <!-- INFO -->
                            <div class="flex-1">

                                <h3 class="font-black line-clamp-2">
                                    {{ $cart->product->name }}
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    Qty {{ $cart->qty }}
                                </p>

                                <div class="price mt-3">
                                    Rp {{ number_format($subtotal) }}
                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>


                <!-- SUMMARY -->
                <div class="card-box p-6 sticky top-24">

                    <h2 class="section-title mb-5">
                        Checkout
                    </h2>

                    <!-- TOTAL -->
                    <div
                        class="
bg-green-50
border border-green-100
rounded-3xl
p-5
mb-5
">

                        <div class="flex justify-between items-center">

                            <div>

                                <p class="text-slate-500">
                                    Total Belanja
                                </p>

                                <h2 class="price text-3xl">
                                    Rp {{ number_format($total) }}
                                </h2>

                            </div>

                        </div>

                    </div>

                    <!-- BTN -->
                    <button
                        onclick="
document
.getElementById('formCheckout')
.classList.toggle('hidden')
"
                        class="
btn-green
w-full
mb-5
rounded-2xl
py-4
font-black
">

                        Lanjut Checkout →
                    </button>

                    <!-- FORM -->
                    <div
                        id="formCheckout"
                        class="hidden">

                        <form
                            action="{{ route('checkout.store') }}"
                            method="POST">

                            @csrf

                            <div class="mb-4">

                                <label class="font-bold">
                                    Nama Penerima
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="search-input mt-2"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label class="font-bold">
                                    Nomor HP
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="search-input mt-2"
                                    required>

                            </div>

                            <div class="mb-5">

                                <label class="font-bold">
                                    Alamat
                                </label>

                                <textarea
                                    name="address"
                                    rows="4"
                                    class="search-input mt-2"
                                    required></textarea>

                            </div>

                            <button
                                class="
btn-green
w-full
py-4
rounded-2xl
text-lg
font-black
">

                                Checkout Sekarang

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>

    @endsection