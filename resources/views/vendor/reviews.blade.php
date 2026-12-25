@extends('layouts.app')

@section('content')
<div class="market-container py-8">

    @if(session('success'))
        <div class="card-box p-4 mb-5 text-green-700 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div>
            @include('vendor.sidebar')
        </div>

        <div class="lg:col-span-3">
            <div class="card-box p-6 mb-6">
                <h1 class="section-title mb-2">Review & Rating Produk</h1>
                <p class="text-gray-500">Lihat review customer dan balas review produk toko kamu.</p>
            </div>

            @forelse($reviews as $review)
                <div class="card-box p-6 mb-5">
                    <div class="flex justify-between gap-5">
                        <div>
                            <h3 class="text-xl font-black">{{ $review->product->name }}</h3>
                            <p class="text-gray-500">Customer: {{ $review->customer_name }}</p>

                            <div class="mt-2 text-yellow-500 text-xl">
                                {!! str_repeat('★', $review->rating) !!}
                                {!! str_repeat('☆', 5 - $review->rating) !!}
                                <span class="text-gray-500 text-sm">({{ $review->rating }}/5)</span>
                            </div>

                            <p class="mt-4">{{ $review->comment }}</p>
                        </div>

                        @if($review->product->image)
                            <img src="{{ asset($review->product->image) }}"
                                 style="width:110px;height:110px;object-fit:cover;border-radius:20px;">
                        @endif
                    </div>

                    @if($review->vendor_reply)
                        <div class="mt-5 p-4 rounded-2xl bg-green-50 border border-green-200">
                            <strong class="text-green-700">Balasan Vendor:</strong>
                            <p class="mt-1">{{ $review->vendor_reply }}</p>
                            <p class="text-gray-500 text-sm mt-2">
                                Dibalas: {{ $review->vendor_replied_at }}
                            </p>
                        </div>
                    @else
                        <form action="{{ route('vendor.reviews.reply', $review) }}" method="POST" class="mt-5">
                            @csrf

                            <label class="font-bold">Balas Review</label>
                            <textarea name="vendor_reply" class="search-input mt-2" rows="3" required></textarea>

                            <button class="btn-green mt-3">
                                Kirim Balasan
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="card-box p-10 text-center">
                    <div style="font-size:70px;margin-bottom:20px;">⭐</div>
                    <h2 class="text-2xl font-black mb-2">Belum ada review</h2>
                    <p class="text-gray-500">Review customer akan muncul di sini.</p>
                </div>
            @endforelse

            <div class="mt-6">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection