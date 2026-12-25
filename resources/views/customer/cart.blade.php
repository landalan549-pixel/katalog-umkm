@extends('layouts.app')

@section('content')

<div class="market-container py-10">

    <div class="grid md:grid-cols-4 gap-6">

        <div>
            @include('customer.sidebar')
        </div>

        <div class="md:col-span-3">

            <div class="card-box p-6">

                <h2 class="section-title mb-6">
                    Keranjang Saya
                </h2>

                @forelse($carts as $cart)

                    <div class="flex gap-4 border-b py-4">

                        <img
                            src="{{ asset('storage/'.$cart->product->image) }}"
                            class="w-24 h-24 rounded-xl object-cover">

                        <div class="flex-1">

                            <h3 class="font-bold">
                                {{ $cart->product->name }}
                            </h3>

                            <p class="price mt-2">
                                Rp {{ number_format($cart->product->price) }}
                            </p>

                            <p class="small-muted">
                                Qty : {{ $cart->qty }}
                            </p>

                        </div>

                        <form
                            action="{{ route('cart.delete',$cart->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="btn-green">
                                Hapus
                            </button>

                        </form>

                    </div>

                @empty

                    <p class="text-gray-500">
                        Cart kosong
                    </p>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection