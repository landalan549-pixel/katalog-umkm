@extends('layouts.app')

@section('content')

<div class="market-container py-8">

<div class="grid grid-cols-1 lg:grid-cols-4 gap-7">

<!-- SIDEBAR -->
<div>
@include('admin.sidebar')
</div>

<!-- CONTENT -->
<div class="lg:col-span-3 space-y-7">

<!-- HEADER -->
<div
class="
bg-white
rounded-[34px]
shadow-xl
border
border-slate-100
p-7">

<div
class="
flex
flex-col
lg:flex-row
justify-between
items-center
gap-5">

<div>

<div
class="
inline-flex
items-center
gap-2
px-4
py-2
rounded-full
bg-green-50
text-green-700
font-bold
mb-3">

📦 Product Management

</div>

<h1
class="
text-4xl
font-black
text-slate-900">

Produk Marketplace

</h1>

<p
class="
text-slate-500
mt-2">

Kelola seluruh produk marketplace dengan mudah.

</p>

</div>

<div
class="
w-24
h-24
rounded-[28px]
bg-gradient-to-br
from-green-100
to-green-50
flex
items-center
justify-center
text-5xl">

🛍️

</div>

</div>

</div>


@if(session('success'))

<div
class="
rounded-2xl
bg-green-50
border
border-green-200
text-green-700
font-bold
p-4">

{{ session('success') }}

</div>

@endif


<!-- STATS + SEARCH -->
<div class="grid lg:grid-cols-3 gap-5">

<!-- CARD -->
<div
class="
card-box
p-5">

<p class="text-slate-500 text-sm">
Total Produk
</p>

<h2
class="
text-4xl
font-black
mt-2">

{{ $products->total() }}

</h2>

</div>


<!-- SEARCH -->
<div
class="
card-box
p-5
lg:col-span-2">

<form method="GET">

<div class="flex gap-3">

<input
type="text"
name="search"
value="{{ request('search') }}"
placeholder="Cari produk..."
class="search-input">

<button class="btn-green">
🔍 Cari
</button>

</div>

</form>

</div>

</div>


<!-- TABLE -->
<div
class="
bg-white
rounded-[34px]
shadow-xl
border
border-slate-100
overflow-hidden">

<div class="overflow-x-auto">

<table class="w-full">

<thead
class="
bg-slate-50
border-b">

<tr>

<th class="px-6 py-4 text-left">
Produk
</th>

<th class="px-6 py-4 text-left">
Vendor
</th>

<th class="px-6 py-4 text-left">
Harga
</th>

<th class="px-6 py-4 text-left">
Status
</th>

<th class="px-6 py-4 text-left">
Action
</th>

</tr>

</thead>

<tbody>

@forelse($products as $product)

<tr
class="
border-b
hover:bg-slate-50
transition">

<!-- PRODUK -->
<td class="px-6 py-5">

<div class="flex items-center gap-4">

@if($product->image)

<img
src="{{ asset($product->image) }}"
class="
w-16
h-16
rounded-2xl
object-cover
shadow">

@else

<div
class="
w-16
h-16
rounded-2xl
bg-slate-100
flex
items-center
justify-center
text-2xl">

📦

</div>

@endif

<div>

<div
class="
font-bold
text-slate-800">

{{ $product->name }}

</div>

<div
class="
text-xs
text-slate-400">

{{ $product->category->name ?? 'Kategori' }}

</div>

</div>

</div>

</td>


<!-- VENDOR -->
<td class="px-6 py-5 text-slate-600">
{{ $product->store->name ?? '-' }}
</td>


<!-- HARGA -->
<td class="px-6 py-5">

<div
class="
font-bold
text-green-600">

Rp {{ number_format($product->price) }}

</div>

</td>


<!-- STATUS -->
<td class="px-6 py-5">

@if($product->status=='approved')

<span
class="
px-3
py-1
rounded-full
bg-green-100
text-green-700
text-xs
font-bold">

Approved

</span>

@elseif($product->status=='rejected')

<span
class="
px-3
py-1
rounded-full
bg-red-100
text-red-700
text-xs
font-bold">

Rejected

</span>

@else

<span
class="
px-3
py-1
rounded-full
bg-yellow-100
text-yellow-700
text-xs
font-bold">

Pending

</span>

@endif

</td>


<!-- ACTION -->
<td class="px-6 py-5">

<div class="space-y-2">

<form
action="{{ route('admin.products.status',$product) }}"
method="POST">

@csrf
@method('PUT')

<div class="flex gap-2">

<select
name="status"
class="search-input text-sm">

<option value="pending">Pending</option>
<option value="approved">Approved</option>
<option value="rejected">Rejected</option>

</select>

<button
class="
px-4
rounded-xl
bg-green-50
hover:bg-green-100
text-green-700
font-bold
transition">

✔

</button>

</div>

</form>

<form
action="{{ route('admin.products.delete',$product) }}"
method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus produk?')"
class="
px-4
py-2
rounded-xl
bg-red-50
hover:bg-red-100
text-red-600
font-bold
transition">

🗑 Hapus

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td
colspan="5"
class="
py-16
text-center">

<div
class="
w-24
h-24
mx-auto
rounded-3xl
bg-slate-100
flex
items-center
justify-center
text-5xl
mb-4">

📦

</div>

<h3
class="
font-black
text-xl
text-slate-700">

Belum ada produk

</h3>

<p
class="
text-slate-400
mt-1">

Produk marketplace akan tampil di sini.

</p>

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div
class="
bg-slate-50
border-t
p-5">

{{ $products->links() }}

</div>

</div>

</div>

</div>

</div>

@endsection