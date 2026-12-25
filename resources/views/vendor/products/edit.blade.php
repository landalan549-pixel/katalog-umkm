@extends('layouts.app')

@section('content')
<div class="market-container py-8">
    <div class="card-box p-8 max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="section-title mb-2">Edit Produk</h1>
                <p class="text-gray-500">Perbarui data produk toko kamu.</p>
            </div>

            <a href="{{ route('vendor.dashboard') }}" class="btn-outline-green">
                Kembali
            </a>
        </div>

        <form action="{{ route('vendor.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="font-bold">Foto Produk Saat Ini</label><br>

                @if($product->image)
                    <img src="{{ asset($product->image) }}"
                         style="width:140px;height:140px;object-fit:cover;border-radius:22px;margin-top:10px;">
                @else
                    <div style="width:140px;height:140px;border-radius:22px;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin-top:10px;font-size:42px;">
                        📦
                    </div>
                @endif
            </div>

            <div class="mb-5">
                <label class="font-bold">Ganti Foto Produk</label>
                <input type="file" name="image" class="search-input mt-2">
                @error('image')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="font-bold">Kategori</label>
                <select name="category_id" class="search-input mt-2" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="font-bold">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="search-input mt-2" required>
                @error('name')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="mb-5">
                    <label class="font-bold">Harga</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="search-input mt-2" required>
                    @error('price')
                        <p class="text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="font-bold">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="search-input mt-2" required>
                    @error('stock')
                        <p class="text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="font-bold">Status Produk</label>
                <select name="status" class="search-input mt-2" required>
                    <option value="aktif" @selected(old('status', $product->status) == 'aktif')>
                        Aktif
                    </option>
                    <option value="draft" @selected(old('status', $product->status) == 'draft')>
                        Draft
                    </option>
                    <option value="habis" @selected(old('status', $product->status) == 'habis')>
                        Habis
                    </option>
                </select>
                @error('status')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="font-bold">Deskripsi</label>
                <textarea name="description" class="search-input mt-2" rows="5" required>{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button class="btn-green">
                Update Produk
            </button>
        </form>
    </div>
</div>
@endsection