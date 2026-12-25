@extends('layouts.app')

@section('content')
<div class="market-container py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <div>
            @include('vendor.sidebar')
        </div>

        <div class="lg:col-span-3">
            <div class="card-box p-8">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="section-title mb-2">Edit Toko</h1>
                        <p class="text-gray-500">
                            Perbarui profil toko, logo, banner, alamat, WhatsApp, dan jam operasional.
                        </p>
                    </div>

                    <a href="{{ route('vendor.dashboard') }}" class="btn-outline-green">
                        Kembali
                    </a>
                </div>

                <form action="{{ route('vendor.store.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="font-bold">Banner Toko Saat Ini</label>

                        @if($store->banner)
                            <div style="
                                height:220px;
                                border-radius:28px;
                                background-image:url('{{ asset($store->banner) }}');
                                background-size:cover;
                                background-position:center;
                                margin-top:12px;
                            "></div>
                        @else
                            <div style="
                                height:220px;
                                border-radius:28px;
                                background:linear-gradient(135deg,#064e3b,#03ac0e,#86efac);
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                color:white;
                                font-size:30px;
                                font-weight:900;
                                margin-top:12px;
                            ">
                                Banner Toko
                            </div>
                        @endif
                    </div>

                    <div class="mb-5">
                        <label class="font-bold">Ganti Banner Toko</label>
                        <input type="file" name="banner" class="search-input mt-2">
                        @error('banner')
                            <p class="text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="font-bold">Logo Toko Saat Ini</label><br>

                        @if($store->logo)
                            <img src="{{ asset($store->logo) }}"
                                 style="width:130px;height:130px;object-fit:cover;border-radius:28px;margin-top:12px;">
                        @else
                            <div style="
                                width:130px;
                                height:130px;
                                border-radius:28px;
                                background:#dcfce7;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                margin-top:12px;
                                font-size:44px;
                            ">
                                🏪
                            </div>
                        @endif
                    </div>

                    <div class="mb-5">
                        <label class="font-bold">Ganti Foto / Logo Toko</label>
                        <input type="file" name="logo" class="search-input mt-2">
                        @error('logo')
                            <p class="text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="mb-5">
                            <label class="font-bold">Nama Toko</label>
                            <input type="text" name="name" value="{{ old('name', $store->name) }}" class="search-input mt-2" required>
                            @error('name')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="font-bold">Nama Pemilik</label>
                            <input type="text" name="owner" value="{{ old('owner', $store->owner) }}" class="search-input mt-2" required>
                            @error('owner')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="mb-5">
                            <label class="font-bold">Kota</label>
                            <input type="text" name="city" value="{{ old('city', $store->city) }}" class="search-input mt-2" required>
                            @error('city')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="font-bold">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp) }}" class="search-input mt-2" placeholder="Contoh: 628123456789">
                            @error('whatsapp')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="mb-5">
                            <label class="font-bold">Jam Buka</label>
                            <input type="text" name="open_time" value="{{ old('open_time', $store->open_time) }}" class="search-input mt-2" placeholder="08:00">
                            @error('open_time')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="font-bold">Jam Tutup</label>
                            <input type="text" name="close_time" value="{{ old('close_time', $store->close_time) }}" class="search-input mt-2" placeholder="21:00">
                            @error('close_time')
                                <p class="text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="font-bold">Alamat Lengkap</label>
                        <textarea name="address" class="search-input mt-2" rows="3">{{ old('address', $store->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="font-bold">Deskripsi Toko</label>
                        <textarea name="description" class="search-input mt-2" rows="5" required>{{ old('description', $store->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="btn-green">
                        Simpan Perubahan
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection