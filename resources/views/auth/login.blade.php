<x-guest-layout>
    <div class="auth-page">
        <div class="auth-bg"></div>
        <div class="auth-glow auth-glow-left"></div>
        <div class="auth-glow auth-glow-right"></div>

        <div class="auth-container">

            <div class="auth-left">
                <div class="auth-badge">
                    <span></span>
                    Marketplace UMKM Modern
                </div>

                <h1>
                    UMKM<br>
                    <strong>Multi Vendor</strong><br>
                    Online
                </h1>

                <p class="auth-desc">
                    Platform modern untuk katalog produk UMKM, banyak toko,
                    rating, review, dan dashboard vendor untuk mengelola produk.
                </p>

                <div class="auth-feature">
                    <div class="auth-icon">✓</div>
                    <div>
                        <h4>Aman & Terpercaya</h4>
                        <p>Transaksi dan data akun lebih aman</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-icon">🏪</div>
                    <div>
                        <h4>Banyak Toko</h4>
                        <p>Temukan berbagai toko UMKM</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-icon">★</div>
                    <div>
                        <h4>Rating & Review</h4>
                        <p>Lihat rating dan review produk</p>
                    </div>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-logo">U</div>

                <h2>Masuk ke <span>UMKMMarket</span></h2>
                <p class="auth-subtitle">Gunakan akun yang sudah terdaftar</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="nama@email.com" required autofocus>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="auth-row">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button class="auth-button">
                        Login Sekarang
                    </button>

                    <div class="auth-divider">
                        <span></span>
                        atau
                        <span></span>
                    </div>

                    <button type="button" class="google-button">
                        <span>G</span>
                        Login dengan Google
                    </button>

                    <p class="auth-bottom">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Register di sini</a>
                    </p>
                </form>
            </div>

        </div>
    </div>

    @include('auth.auth-style')
</x-guest-layout>