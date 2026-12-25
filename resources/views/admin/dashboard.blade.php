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

<!-- WELCOME -->
<div
class="
bg-white
rounded-[36px]
shadow-xl
border
border-slate-100
overflow-hidden
relative">

<div class="grid lg:grid-cols-2 gap-6 items-center p-8">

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
mb-4">

👋 Welcome Admin

</div>

<h1
class="
text-4xl
lg:text-5xl
font-black
text-slate-900
leading-tight">

Selamat Datang,
Admin 👋

</h1>

<p
class="
text-slate-500
mt-3
text-lg">

Kelola vendor, customer, produk dan order marketplace dengan mudah.

</p>

<div class="flex gap-3 mt-6 flex-wrap">

<a
href="{{ route('admin.products') }}"
class="btn-green">

📦 Kelola Produk

</a>

<a
href="{{ route('admin.orders') }}"
class="
px-5
py-3
rounded-2xl
bg-slate-100
font-bold
hover:bg-slate-200
transition">

🛒 Lihat Order

</a>

</div>

</div>

<div class="hidden lg:flex justify-end">

<div
class="
w-72
h-52
rounded-[40px]
bg-gradient-to-br
from-green-100
to-green-50
flex
items-center
justify-center
text-7xl">

🏪

</div>

</div>

</div>

</div>


<!-- STATS -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-5">

<!-- VENDOR -->
<div class="card-box p-5">

<div class="flex justify-between items-center">

<div>

<p class="text-slate-500 text-sm">
Vendor
</p>

<h2 class="text-4xl font-black mt-2">
{{ $totalVendors }}
</h2>

<p class="text-green-600 text-sm mt-2">
Total Vendor
</p>

</div>

<div
class="
w-14
h-14
rounded-2xl
bg-green-100
flex
items-center
justify-center
text-2xl">

🏪

</div>

</div>

</div>


<!-- CUSTOMER -->
<div class="card-box p-5">

<div class="flex justify-between items-center">

<div>

<p class="text-slate-500 text-sm">
Customer
</p>

<h2 class="text-4xl font-black mt-2">
{{ $totalCustomers }}
</h2>

<p class="text-purple-600 text-sm mt-2">
Total Customer
</p>

</div>

<div
class="
w-14
h-14
rounded-2xl
bg-purple-100
flex
items-center
justify-center
text-2xl">

👤

</div>

</div>

</div>


<!-- PRODUK -->
<div class="card-box p-5">

<div class="flex justify-between items-center">

<div>

<p class="text-slate-500 text-sm">
Produk
</p>

<h2 class="text-4xl font-black mt-2">
{{ $totalProducts }}
</h2>

<p class="text-orange-600 text-sm mt-2">
Total Produk
</p>

</div>

<div
class="
w-14
h-14
rounded-2xl
bg-orange-100
flex
items-center
justify-center
text-2xl">

📦

</div>

</div>

</div>


<!-- ORDER -->
<div class="card-box p-5">

<div class="flex justify-between items-center">

<div>

<p class="text-slate-500 text-sm">
Order
</p>

<h2 class="text-4xl font-black mt-2">
{{ $totalOrders }}
</h2>

<p class="text-blue-600 text-sm mt-2">
Total Order
</p>

</div>

<div
class="
w-14
h-14
rounded-2xl
bg-blue-100
flex
items-center
justify-center
text-2xl">

🛒

</div>

</div>

</div>


<!-- INCOME -->
<div
class="
rounded-3xl
bg-gradient-to-br
from-green-500
to-green-700
text-white
shadow-xl
p-5">

<p class="text-green-100 text-sm">
Income
</p>

<h2 class="text-3xl font-black mt-2">
Rp {{ number_format($totalIncome) }}
</h2>

<p class="text-green-100 text-sm mt-2">
Total Income
</p>

</div>

</div>


<!-- LATEST -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

<!-- VENDOR -->
<div class="card-box p-6">

<div class="flex justify-between items-center mb-5">

<h2 class="text-2xl font-black">
🏪 Vendor Terbaru
</h2>

<a
href="{{ route('admin.vendors') }}"
class="
px-4
py-2
rounded-xl
bg-slate-100
text-sm
font-bold">

Lihat Semua →

</a>

</div>

@forelse($latestVendors as $vendor)

<div
class="
flex
justify-between
items-center
py-4
border-b">

<div class="flex items-center gap-3">

<div
class="
w-14
h-14
rounded-2xl
bg-green-100
flex
items-center
justify-center">

🏪

</div>

<div>

<div class="font-bold">
{{ $vendor->name }}
</div>

<div class="text-slate-400 text-sm">
{{ $vendor->email }}
</div>

</div>

</div>

<span
class="
px-3
py-1
rounded-full
bg-green-100
text-green-700
text-xs
font-bold">

Vendor

</span>

</div>

@empty

<p class="text-slate-400">
Belum ada vendor
</p>

@endforelse

</div>


<!-- PRODUK -->
<div class="card-box p-6">

<div class="flex justify-between items-center mb-5">

<h2 class="text-2xl font-black">
📦 Produk Terbaru
</h2>

<a
href="{{ route('admin.products') }}"
class="
px-4
py-2
rounded-xl
bg-slate-100
text-sm
font-bold">

Lihat Semua →

</a>

</div>

@forelse($latestProducts as $product)

<div
class="
flex
justify-between
items-center
py-4
border-b">

<div>

<div class="font-bold">
{{ $product->name }}
</div>

<div class="text-green-600 font-bold">
Rp {{ number_format($product->price) }}
</div>

</div>

<span
class="
px-3
py-1
rounded-full
bg-orange-100
text-orange-700
text-xs
font-bold">

Produk

</span>

</div>

@empty

<p class="text-slate-400">
Belum ada produk
</p>

@endforelse

</div>

</div>

</div>

</div>

</div>

@endsection