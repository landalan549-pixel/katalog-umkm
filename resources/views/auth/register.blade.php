<x-guest-layout>
    <div class="auth-page">
        <div class="auth-bg"></div>
        <div class="auth-glow auth-glow-left"></div>
        <div class="auth-glow auth-glow-right"></div>

        <div class="auth-container">

            <div class="auth-left">
                <div class="auth-badge">
                    <span></span>
                    Gabung UMKMMarket
                </div>

                <h1>
                    Daftar<br>
                    <strong>Akun Baru</strong><br>
                    Sekarang
                </h1>

                <p class="auth-desc">
                    Daftar sebagai customer, vendor, atau admin.
                    Mulai perjalanan Anda bersama UMKMMarket.
                </p>

                <div class="auth-feature">
                    <div class="auth-icon">👤</div>
                    <div>
                        <h4>Customer</h4>
                        <p>Belanja produk dan beri review</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-icon">🏪</div>
                    <div>
                        <h4>Vendor / Toko</h4>
                        <p>Kelola toko dan produk Anda</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-icon">✓</div>
                    <div>
                        <h4>Admin</h4>
                        <p>Kelola sistem marketplace</p>
                    </div>
                </div>
            </div>

            <div class="auth-card">
                <div class="auth-logo">U</div>

                <h2>Register <span>UMKMMarket</span></h2>
                <p class="auth-subtitle">Buat akun baru sesuai role</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Nama lengkap Anda" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="nama@email.com" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <label>Daftar Sebagai</label>
                        <select name="role" required>
                            <option value="customer">Customer</option>
                            <option value="vendor">Vendor / Toko</option>
                            <option value="admin">Admin</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <label class="remember agree">
                        <input type="checkbox" required>
                        Saya setuju dengan <a href="#">Syarat & Ketentuan</a>
                    </label>

                    <button class="auth-button">
                        Register Sekarang
                    </button>

                    <p class="auth-bottom">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login di sini</a>
                    </p>
                </form>
            </div>

        </div>
    </div>

    @include('auth.auth-style')
</x-guest-layout>