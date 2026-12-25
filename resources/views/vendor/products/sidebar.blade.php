<div class="vendor-sidebar">
    <a href="{{ route('vendor.dashboard') }}" class="vendor-link">
        📊 Dashboard
    </a>

    <a href="{{ route('vendor.products.create') }}" class="vendor-link">
        ➕ Tambah Produk
    </a>

    <a href="{{ route('vendor.reviews') }}" class="vendor-link">
        ⭐ Review Produk
    </a>

    <a href="{{ route('vendor.store.edit') }}" class="vendor-link">
        🏪 Edit Toko
    </a>

    <a href="{{ route('home') }}" class="vendor-link">
        🛍️ Marketplace
    </a>

    <a
        href="{{ route('vendor.orders') }}"
        class="vendor-menu">

        🛒 Pesanan Masuk

    </a>
</div>

<style>
    .vendor-sidebar {
        background: linear-gradient(180deg, #052e16, #064e3b);
        border-radius: 28px;
        padding: 22px;
        position: sticky;
        top: 110px;
        box-shadow: 0 18px 40px rgba(5, 46, 22, .2);
    }

    .vendor-link {
        display: block;
        color: white;
        text-decoration: none;
        font-weight: 900;
        padding: 15px 18px;
        border-radius: 16px;
        margin-bottom: 10px;
        transition: .2s;
    }

    .vendor-link:hover {
        background: rgba(255, 255, 255, .15);
        color: white;
    }
</style>