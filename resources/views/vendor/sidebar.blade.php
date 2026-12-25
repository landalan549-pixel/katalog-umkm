<div class="card-box p-5 sticky top-5">

    <div class="text-center mb-6">
        <div style="
            width:80px;
            height:80px;
            border-radius:24px;
            background:linear-gradient(135deg,#065f46,#03ac0e,#86efac);
            margin:auto;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:34px;
            color:white;
            font-weight:900;
            box-shadow:0 10px 30px rgba(3,172,14,.3);
        ">
            🏪
        </div>

        <h2 class="text-2xl font-black mt-4 text-green-700">
            Vendor Panel
        </h2>

        <p class="small-muted">
            Kelola toko & produk UMKM
        </p>
    </div>

    <div class="space-y-3">

        <a href="{{ route('vendor.dashboard') }}"
           class="flex items-center gap-3 p-4 rounded-2xl border hover:bg-green-50 transition">

            <span style="font-size:22px;">📊</span>

            <div>
                <div class="font-black">Dashboard</div>
                <div class="small-muted">Statistik vendor</div>
            </div>
        </a>

        <a href="{{ route('vendor.products.create') }}"
           class="flex items-center gap-3 p-4 rounded-2xl border hover:bg-green-50 transition">

            <span style="font-size:22px;">📦</span>

            <div>
                <div class="font-black">Tambah Produk</div>
                <div class="small-muted">Upload produk baru</div>
            </div>
        </a>

        <a href="{{ route('vendor.store.edit') }}"
           class="flex items-center gap-3 p-4 rounded-2xl border hover:bg-green-50 transition">

            <span style="font-size:22px;">🏪</span>

            <div>
                <div class="font-black">Edit Toko</div>
                <div class="small-muted">Update profil toko</div>
            </div>
        </a>

        <a href="{{ route('vendor.reviews') }}"
           class="flex items-center gap-3 p-4 rounded-2xl border hover:bg-green-50 transition">

            <span style="font-size:22px;">⭐</span>

            <div>
                <div class="font-black">Review</div>
                <div class="small-muted">Balas review customer</div>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="w-full flex items-center gap-3 p-4 rounded-2xl border hover:bg-red-50 transition text-left">
                <span style="font-size:22px;">🚪</span>

                <div>
                    <div class="font-black text-red-600">Logout</div>
                    <div class="small-muted">Keluar akun vendor</div>
                </div>
            </button>
        </form>

    </div>
</div>