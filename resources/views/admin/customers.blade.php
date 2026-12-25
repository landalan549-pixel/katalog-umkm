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
bg-blue-50
text-blue-700
font-bold
mb-3">

👤 Customer Management

</div>

<h1
class="
text-4xl
font-black
text-slate-900">

Customer Marketplace

</h1>

<p
class="
text-slate-500
mt-2">

Kelola seluruh customer marketplace dengan mudah.

</p>

</div>

<div
class="
w-24
h-24
rounded-[28px]
bg-gradient-to-br
from-blue-100
to-blue-50
flex
items-center
justify-center
text-5xl">

🧑‍🤝‍🧑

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
Total Customer
</p>

<h2
class="
text-4xl
font-black
mt-2">

{{ $customers->total() }}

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
placeholder="Cari customer..."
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
Customer
</th>

<th class="px-6 py-4 text-left">
Email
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

@forelse($customers as $customer)

<tr
class="
border-b
hover:bg-slate-50
transition">

<!-- CUSTOMER -->
<td class="px-6 py-5">

<div class="flex items-center gap-3">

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

👤

</div>

<div>

<div
class="
font-bold
text-slate-800">

{{ $customer->name }}

</div>

<div
class="
text-xs
text-slate-400">

Customer ID:
{{ $customer->id }}

</div>

</div>

</div>

</td>


<!-- EMAIL -->
<td class="px-6 py-5 text-slate-600">
{{ $customer->email }}
</td>


<!-- STATUS -->
<td class="px-6 py-5">

<span
class="
px-3
py-1
rounded-full
bg-blue-100
text-blue-700
text-xs
font-bold">

Aktif

</span>

</td>


<!-- ACTION -->
<td class="px-6 py-5">

<form
action="{{ route('admin.customers.delete',$customer) }}"
method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus customer?')"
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

👤

</div>

<h3
class="
font-black
text-xl
text-slate-700">

Belum ada customer

</h3>

<p
class="
text-slate-400
mt-1">

Customer marketplace akan tampil di sini.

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

{{ $customers->links() }}

</div>

</div>

</div>

</div>

</div>

@endsection