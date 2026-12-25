@extends('layouts.app')

@section('content')

<div class="market-container py-8">

    <div class="max-w-5xl mx-auto">

        <div class="card-box p-8">

            <div class="mb-6">

                <h1 class="text-3xl font-black text-slate-800">
                    Edit Toko
                </h1>

                <p class="text-slate-500 mt-2">
                    Perbarui informasi toko vendor.
                </p>

            </div>

            @if(session('success'))

            <div class="mb-5 p-4 rounded-2xl bg-green-50 text-green-700">
                {{ session('success') }}
            </div>

            @endif

            @if($errors->any())

            <div class="mb-5 p-4 rounded-2xl bg-red-50 text-red-700">

                <ul class="list-disc ml-5">

                    @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif


            <form
                action="{{ route('vendor.store.update') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-5">

                    <!-- NAMA TOKO -->
                    <div>

                        <label class="font-bold">
                            Nama Toko
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name',$store->name) }}"
                            class="search-input mt-2">

                    </div>

                    <!-- OWNER -->
                    <div>

                        <label class="font-bold">
                            Owner
                        </label>

                        <input
                            type="text"
                            name="owner"
                            value="{{ old('owner',$store->owner) }}"
                            class="search-input mt-2">

                    </div>

                    <!-- KOTA -->
                    <div>

                        <label class="font-bold">
                            Kota
                        </label>

                        <input
                            type="text"
                            name="city"
                            value="{{ old('city',$store->city) }}"
                            class="search-input mt-2">

                    </div>

                    <!-- WHATSAPP -->
                    <div>

                        <label class="font-bold">
                            Whatsapp
                        </label>

                        <input
                            type="text"
                            name="whatsapp"
                            value="{{ old('whatsapp',$store->whatsapp) }}"
                            class="search-input mt-2">

                    </div>

                    <!-- OPEN -->
                    <div>

                        <label class="font-bold">
                            Jam Buka
                        </label>

                        <input
                            type="time"
                            name="open_time"
                            value="{{ old('open_time',$store->open_time) }}"
                            class="search-input mt-2">

                    </div>

                    <!-- CLOSE -->
                    <div>

                        <label class="font-bold">
                            Jam Tutup
                        </label>

                        <input
                            type="time"
                            name="close_time"
                            value="{{ old('close_time',$store->close_time) }}"
                            class="search-input mt-2">

                    </div>

                </div>

                <!-- ADDRESS -->

                <div class="mt-5">

                    <label class="font-bold">
                        Alamat
                    </label>

                    <textarea
                        name="address"
                        rows="3"
                        class="search-input mt-2">{{ old('address',$store->address) }}</textarea>

                </div>

                <!-- DESCRIPTION -->

                <div class="mt-5">

                    <label class="font-bold">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="search-input mt-2">{{ old('description',$store->description) }}</textarea>

                </div>

                <!-- LOGO -->

                <div class="mt-5">

                    <label class="font-bold">
                        Logo Toko
                    </label>

                    <input
                        type="file"
                        name="logo"
                        class="search-input mt-2">

                    @if($store->logo)

                    <img
                        src="{{ asset($store->logo) }}"
                        class="w-28 rounded-2xl mt-3">

                    @endif

                </div>

                <!-- BANNER -->

                <div class="mt-5">

                    <label class="font-bold">
                        Banner Toko
                    </label>

                    <input
                        type="file"
                        name="banner"
                        class="search-input mt-2">

                    @if($store->banner)

                    <img
                        src="{{ asset($store->banner) }}"
                        class="w-full rounded-2xl mt-3">

                    @endif

                </div>


                <div class="mt-8 flex gap-3">

                    <button
                        class="btn-green">

                        Simpan Perubahan

                    </button>

                    <a
                        href="{{ route('vendor.dashboard') }}"
                        class="btn-outline-green">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection