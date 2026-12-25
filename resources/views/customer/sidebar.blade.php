<div class="card-box p-5 sticky top-24">

    <!-- PROFILE -->
    <div class="text-center border-b border-green-100 pb-5 mb-5">

        <div class="mx-auto mb-3"
            style="
                width:82px;
                height:82px;
                border-radius:50%;
                background:linear-gradient(135deg,#03ac0e,#6ee7b7);
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:34px;
                font-weight:900;
                color:white;
                box-shadow:0 10px 25px rgba(0,0,0,.12);
            ">

            {{ strtoupper(substr(Auth::user()->name,0,1)) }}

        </div>

        <h3 class="font-black text-xl text-slate-800">
            {{ Auth::user()->name }}
        </h3>

        <p class="text-sm text-slate-500">
            Customer Marketplace
        </p>

    </div>


    <!-- MENU -->
    <div class="space-y-3">

        <!-- DASHBOARD -->
        <a
            href="{{ route('customer.dashboard') }}"
            class="
            flex items-center gap-3 px-4 py-3 rounded-2xl
            transition duration-300 font-bold

            {{ request()->routeIs('customer.dashboard')
            ? 'bg-green-500 text-white shadow-lg'
            : 'bg-white border border-green-200 text-green-600 hover:bg-green-50' }}
            ">

            <span style="font-size:20px">🏠</span>
            Dashboard
        </a>


        <!-- CART -->
        <a
            href="{{ route('cart.index') }}"
            class="
            flex items-center justify-between px-4 py-3 rounded-2xl
            transition duration-300 font-bold

            {{ request()->routeIs('cart.*')
            ? 'bg-green-500 text-white shadow-lg'
            : 'bg-white border border-green-200 text-green-600 hover:bg-green-50' }}
            ">

            <div class="flex items-center gap-3">
                <span style="font-size:20px">🛒</span>
                Cart
            </div>

            <span class="text-sm">
                {{ \App\Models\Cart::where('user_id',auth()->id())->count() }}
            </span>
        </a>


        <!-- CHECKOUT -->
        <a
            href="{{ route('checkout.index') }}"
            class="
            flex items-center gap-3 px-4 py-3 rounded-2xl
            transition duration-300 font-bold

            {{ request()->routeIs('checkout.*')
            ? 'bg-green-500 text-white shadow-lg'
            : 'bg-white border border-green-200 text-green-600 hover:bg-green-50' }}
            ">

            <span style="font-size:20px">💳</span>
            Checkout
        </a>


        <!-- ORDERS -->
        <a
            href="{{ route('orders.index') }}"
            class="
            flex items-center gap-3 px-4 py-3 rounded-2xl
            transition duration-300 font-bold

            {{ request()->routeIs('orders.*')
            ? 'bg-green-500 text-white shadow-lg'
            : 'bg-white border border-green-200 text-green-600 hover:bg-green-50' }}
            ">

            <span style="font-size:20px">📦</span>
            Orders
        </a>


        <!-- WISHLIST -->
        <a
            href="{{ route('wishlist.index') }}"
            class="
            flex items-center justify-between px-4 py-3 rounded-2xl
            transition duration-300 font-bold

            {{ request()->routeIs('wishlist.*')
            ? 'bg-green-500 text-white shadow-lg'
            : 'bg-white border border-green-200 text-green-600 hover:bg-green-50' }}
            ">

            <div class="flex items-center gap-3">
                <span style="font-size:20px">❤</span>
                Wishlist
            </div>

            <span class="text-sm">
                {{ \App\Models\Wishlist::where('user_id',auth()->id())->count() }}
            </span>
        </a>

    </div>


    <!-- LOGOUT -->
    <div class="mt-6">

        <form
            method="POST"
            action="{{ route('logout') }}">

            @csrf

            <button
                class="btn-green w-full rounded-2xl py-3 font-black">

                Logout

            </button>

        </form>

    </div>

</div>