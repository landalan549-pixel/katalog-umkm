@extends('layouts.app')

@section('content')

<div class="market-container py-10">

<div class="grid md:grid-cols-4 gap-6">

<div>
@include('customer.sidebar')
</div>

<div class="md:col-span-3">

<div class="card-box p-8">

<h2 class="section-title mb-6">
Wishlist Saya
</h2>

@forelse($wishlists as $wishlist)

<div class="flex gap-4 border-b py-4">

@if($wishlist->product->image)
<img
src="{{ asset($wishlist->product->image) }}"
class="w-24 h-24 rounded-xl object-cover">
@endif

<div class="flex-1">

<h3 class="font-bold">
{{ $wishlist->product->name }}
</h3>

<p class="price mt-2">
Rp {{ number_format($wishlist->product->price) }}
</p>

</div>

<form
action="{{ route('wishlist.delete',$wishlist->id) }}"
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
Wishlist kosong
</p>

@endforelse

</div>

</div>
</div>
</div>

@endsection