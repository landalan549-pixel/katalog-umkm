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

🛒 Order Management

</div>

<h1
class="
text-4xl
font-black
text-slate-900">

Order Marketplace

</h1>

<p
class="
text-slate-500
mt-2">

Kelola seluruh order customer marketplace.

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

📦

</div>

</div>

</div>


<!-- STATS -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5">

<!-- TOTAL -->
<div class="card-box p-5">

<div class="flex justify-between items-center">

<div>

<p class="text-slate-500 text-sm">
Total Order
</p>

<h2 class="text-4xl font-black mt-2">
{{ $orders->total() }}
</h2>

</div>

<div
class="
w-14
h-14
rounded-2xl
bg-slate-100
flex
items-center
justify-center
text-2xl">

🛒

</div>

</div>

</div>


<!-- PENDING -->
<div
class="
rounded-3xl
bg-yellow-50
border
border-yellow-100
p-5">

<p class="text-yellow-600 text-sm">
Pending
</p>

<h2 class="text-3xl font-black text-yellow-700 mt-2">
{{ $orders->where('status','pending')->count() }}
</h2>

</div>


<!-- PROSES -->
<div
class="
rounded-3xl
bg-blue-50
border
border-blue-100
p-5">

<p class="text-blue-600 text-sm">
Diproses
</p>

<h2 class="text-3xl font-black text-blue-700 mt-2">
{{ $orders->where('status','diproses')->count() }}
</h2>

</div>


<!-- SELESAI -->
<div
class="
rounded-3xl
bg-green-50
border
border-green-100
p-5">

<p class="text-green-600 text-sm">
Selesai
</p>

<h2 class="text-3xl font-black text-green-700 mt-2">
{{ $orders->where('status','completed')->count() }}
</h2>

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
Order
</th>

<th class="px-6 py-4 text-left">
Customer
</th>

<th class="px-6 py-4 text-left">
Total
</th>

<th class="px-6 py-4 text-left">
Status
</th>

</tr>

</thead>

<tbody>

@forelse($orders as $order)

<tr
class="
border-b
hover:bg-slate-50
transition">

<!-- ORDER -->
<td class="px-6 py-5">

<div class="font-bold text-slate-800">
#{{ $order->id }}
</div>

<div class="text-xs text-slate-400">
{{ $order->created_at->format('d M Y') }}
</div>

</td>


<!-- CUSTOMER -->
<td class="px-6 py-5">

<div class="flex items-center gap-3">

<div
class="
w-12
h-12
rounded-2xl
bg-green-100
flex
items-center
justify-center">

👤

</div>

<div>

<div class="font-bold">
{{ $order->customer_name }}
</div>

<div class="text-xs text-slate-400">
{{ $order->phone }}
</div>

</div>

</div>

</td>


<!-- TOTAL -->
<td class="px-6 py-5">

<div
class="
font-bold
text-green-600">

Rp {{ number_format($order->total_price) }}

</div>

</td>


<!-- STATUS -->
<td class="px-6 py-5">

@if($order->status=='pending')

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

@elseif($order->status=='diproses')

<span
class="
px-3
py-1
rounded-full
bg-blue-100
text-blue-700
text-xs
font-bold">

Diproses

</span>

@elseif($order->status=='dikirim')

<span
class="
px-3
py-1
rounded-full
bg-purple-100
text-purple-700
text-xs
font-bold">

Dikirim

</span>

@else

<span
class="
px-3
py-1
rounded-full
bg-green-100
text-green-700
text-xs
font-bold">

Selesai

</span>

@endif

</td>

</tr>

@empty

<tr>

<td
colspan="4"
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

🛒

</div>

<h3
class="
font-black
text-xl
text-slate-700">

Belum ada order

</h3>

<p
class="
text-slate-400
mt-1">

Order customer akan tampil di sini.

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

{{ $orders->links() }}

</div>

</div>

</div>

</div>

</div>

@endsection