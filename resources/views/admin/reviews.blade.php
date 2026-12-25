@extends('layouts.app')

@section('content')

<div class="market-container py-8">

<div class="grid grid-cols-1 lg:grid-cols-4 gap-7">

<div>
@include('admin.sidebar')
</div>

<div class="lg:col-span-3 space-y-6">

<div
class="
rounded-3xl
bg-gradient-to-r
from-yellow-400
to-orange-500
p-7
shadow-2xl
text-white">

<div class="flex justify-between items-center">

<div>

<h1 class="text-4xl font-black">
⭐ Review Produk
</h1>

<p class="text-yellow-100 mt-2">
Lihat rating dan review customer.
</p>

</div>

<div class="hidden md:block text-6xl">
💬
</div>

</div>

</div>

@if(session('success'))

<div
class="
bg-green-50
border
border-green-200
text-green-700
rounded-2xl
p-4
font-bold">

{{ session('success') }}

</div>

@endif

<div
class="
bg-white
rounded-3xl
shadow-2xl
overflow-hidden">

<div class="overflow-x-auto">

<table class="w-full">

<thead class="bg-slate-50 border-b">

<tr>

<th class="px-5 py-4 text-left">
Produk
</th>

<th class="px-5 py-4 text-left">
Customer
</th>

<th class="px-5 py-4 text-left">
Rating
</th>

<th class="px-5 py-4 text-left">
Review
</th>

<th class="px-5 py-4 text-left">
Action
</th>

</tr>

</thead>

<tbody>

@forelse($reviews as $review)

<tr class="border-b hover:bg-yellow-50 transition">

<td class="px-5 py-4">
{{ $review->product->name ?? '-' }}
</td>

<td class="px-5 py-4">
{{ $review->customer_name }}
</td>

<td class="px-5 py-4">

<div class="font-bold text-yellow-500">
{{ str_repeat('⭐',$review->rating) }}
</div>

<div class="text-xs text-slate-400">
{{ $review->rating }}/5
</div>

</td>

<td class="px-5 py-4 text-slate-600">
{{ $review->comment }}
</td>

<td class="px-5 py-4">

<form
action="{{ route('admin.reviews.delete',$review) }}"
method="POST">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus review?')"
class="
px-4
py-2
rounded-xl
bg-red-500
hover:bg-red-600
text-white
font-bold">

🗑 Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td
colspan="5"
class="
py-14
text-center
text-slate-400">

<div class="text-5xl mb-2">
⭐
</div>

Belum ada review.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="p-5 border-t bg-slate-50">

{{ $reviews->links() }}

</div>

</div>

</div>

</div>

</div>

@endsection