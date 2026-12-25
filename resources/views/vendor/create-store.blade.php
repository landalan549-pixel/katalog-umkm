@extends('layouts.app')

@section('content')
<div class="market-container py-8">
    <div class="card-box p-8 max-w-3xl mx-auto">
        <h1 class="section-title mb-2">Buat Toko UMKM</h1>
        <p class="text-gray-500 mb-6">Lengkapi profil toko agar terlihat profesional.</p>

        <form action="{{ route('vendor.store.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label class="font-bold">Logo Toko</label>
                <input type="file" name="logo" class="search-input mt-2" required>
            </div>

            <div class="mb-5">
                <label class="font-bold">Banner Toko</label>
                <input type="file" name="banner" class="search-input mt-2">
            </div>

            <div class="mb-5">
                <label class="font-bold">Nama Toko</label>
                <input type="text" name="name" class="search-input mt-2" required>
            </div>

            <div class="mb-5">
                <label class="font-bold">Nama Pemilik</label>
                <input type="text" name="owner" class="search-input mt-2" value="{{ auth()->user()->name }}" required>
            </div>

            <div class="mb-5">
                <label class="font-bold">Kota</label>
                <input type="text" name="city" class="search-input mt-2" required>
            </div>

            <div class="mb-5">
                <label class="font-bold">Alamat Lengkap</label>
                <textarea name="address" class="search-input mt-2" rows="3"></textarea>
            </div>

            <div class="mb-5">
                <label class="font-bold">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" class="search-input mt-2" placeholder="Contoh: 628123456789">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="mb-5">
                    <label class="font-bold">Jam Buka</label>
                    <input type="text" name="open_time" class="search-input mt-2" placeholder="08:00">
                </div>

                <div class="mb-5">
                    <label class="font-bold">Jam Tutup</label>
                    <input type="text" name="close_time" class="search-input mt-2" placeholder="21:00">
                </div>
            </div>

            <div class="mb-5">
                <label class="font-bold">Deskripsi Toko</label>
                <textarea name="description" class="search-input mt-2" rows="5" required></textarea>
            </div>

            <button class="btn-green">Simpan Toko</button>
        </form>
    </div>
</div>
@endsection