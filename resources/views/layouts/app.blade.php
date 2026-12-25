<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>UMKM Market</title>

@vite([
'resources/css/app.css',
'resources/js/app.js'
])

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
background:
linear-gradient(
135deg,
#f6fbf8 0%,
#ecfff2 50%,
#f7fafc 100%
);
font-family:Arial,sans-serif;
color:#0f172a;
}

/* CONTAINER */

.market-container{
max-width:1450px;
margin:auto;
padding:0 28px;
}

/* HEADER */

.market-header{
position:sticky;
top:0;
z-index:1000;
background:rgba(255,255,255,.88);
backdrop-filter:blur(22px);
border-bottom:1px solid rgba(226,232,240,.7);
box-shadow:
0 10px 35px rgba(15,23,42,.05);
}

/* BRAND */

.brand{
font-size:34px;
font-weight:900;
text-decoration:none;
color:#03ac0e;
letter-spacing:-1px;
transition:.2s;
}

.brand:hover{
transform:scale(1.02);
}

/* SEARCH */

.search-input{
width:100%;
border:1px solid #e2e8f0;
border-radius:22px;
padding:16px 24px;
outline:none;
background:#fff;
font-weight:600;
transition:.25s;
box-shadow:
0 4px 12px rgba(15,23,42,.03);
}

.search-input:focus{
border-color:#03ac0e;
box-shadow:
0 0 0 4px rgba(3,172,14,.12);
}

/* BUTTON */

.btn-green{
background:
linear-gradient(
135deg,
#02a110,
#03ac0e
);
color:white;
border:none;
padding:14px 26px;
border-radius:22px;
font-weight:800;
text-decoration:none;
box-shadow:
0 12px 30px rgba(3,172,14,.22);
transition:.25s;
display:inline-flex;
align-items:center;
justify-content:center;
}

.btn-green:hover{
transform:translateY(-2px);
}

.btn-outline-green{
border:1px solid #03ac0e;
padding:13px 24px;
border-radius:22px;
font-weight:800;
color:#03ac0e;
background:white;
text-decoration:none;
transition:.25s;
}

.btn-outline-green:hover{
background:#f0fff3;
}

/* CARD */

.card-box{
background:white;
border-radius:34px;
box-shadow:
0 18px 45px rgba(15,23,42,.06);
border:1px solid #eef2f7;
}

/* HERO */

.hero{
position:relative;
overflow:hidden;
padding:70px;
border-radius:44px;
background:
linear-gradient(
135deg,
#029c12 0%,
#03ac0e 40%,
#7ce7a0 100%
);
color:white;
box-shadow:
0 35px 70px rgba(3,172,14,.25);
}

.hero::before{
content:'';
position:absolute;
right:-80px;
top:-60px;
width:300px;
height:300px;
background:rgba(255,255,255,.12);
border-radius:50%;
}

.hero::after{
content:'';
position:absolute;
right:100px;
bottom:-100px;
width:220px;
height:220px;
background:rgba(255,255,255,.08);
border-radius:50%;
}

/* TITLE */

.section-title{
font-size:40px;
font-weight:900;
letter-spacing:-1px;
}

/* CATEGORY */

.category-box{
background:white;
border-radius:28px;
padding:22px;
text-align:center;
border:1px solid #ecf0f4;
font-weight:700;
transition:.25s;
box-shadow:
0 10px 28px rgba(15,23,42,.04);
}

.category-box:hover{
transform:translateY(-5px);
box-shadow:
0 20px 40px rgba(3,172,14,.10);
}

.category-active{
background:#03ac0e;
color:white;
}

/* STORE */

.store-card{
background:white;
border-radius:30px;
padding:24px;
box-shadow:
0 14px 35px rgba(15,23,42,.05);
border:1px solid #eef2f7;
transition:.25s;
}

.store-card:hover{
transform:translateY(-6px);
}

.store-icon{
width:65px;
height:65px;
border-radius:22px;
background:#eaffee;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
margin-bottom:18px;
}

/* PRODUCT */

.product-card{
background:white;
border-radius:28px;
overflow:hidden;
box-shadow:
0 15px 35px rgba(15,23,42,.06);
border:1px solid #eef2f7;
transition:.25s;
}

.product-card:hover{
transform:translateY(-6px);
box-shadow:
0 22px 48px rgba(3,172,14,.12);
}

.product-img{
width:100%;
height:220px;
object-fit:cover;
}

.product-title{
font-weight:800;
font-size:18px;
line-height:1.4;
}

.price{
font-size:22px;
font-weight:900;
color:#03ac0e;
}

.small-muted{
color:#64748b;
font-size:14px;
}

/* FOOTER */

footer{
margin-top:90px;
padding:50px 0;
background:white;
border-top:1px solid #eef2f7;
}

.footer-title{
font-size:34px;
font-weight:900;
color:#03ac0e;
}

.footer-text{
color:#64748b;
}

/* MOBILE */

@media(max-width:768px){

.market-container{
padding:0 18px;
}

.hero{
padding:35px;
}

.brand{
font-size:28px;
}

.header-flex{
flex-direction:column;
gap:15px;
}

.section-title{
font-size:32px;
}

}

</style>

</head>

<body>

<!-- HEADER -->
<header class="market-header">

<div class="market-container py-4">

<div class="flex items-center gap-5 header-flex">

<a
href="{{ route('home') }}"
class="brand">

UMKMMarket

</a>

<form
action="{{ route('home') }}"
method="GET"
class="flex-1">

<input
name="search"
value="{{ request('search') }}"
class="search-input"
placeholder="Cari produk UMKM, toko, makanan, fashion...">

</form>

@auth

<a
href="{{
Auth::user()->role=='admin'
? route('admin.dashboard')
: (
Auth::user()->role=='vendor'
? route('vendor.dashboard')
: route('customer.dashboard')
)
}}"
class="btn-outline-green">

{{ ucfirst(Auth::user()->role) }}

</a>

<form
method="POST"
action="{{ route('logout') }}">

@csrf

<button class="btn-green">
Logout
</button>

</form>

@else

<a
href="{{ route('login') }}"
class="btn-outline-green">

Masuk

</a>

<a
href="{{ route('register') }}"
class="btn-green">

Daftar

</a>

@endauth

</div>

</div>

</header>

@yield('content')

<footer>

<div class="market-container text-center">

<div class="footer-title">
UMKMMarket
</div>

<p class="footer-text mt-2">
Marketplace UMKM modern multi vendor Indonesia.
</p>

<p class="text-slate-400 mt-4 text-sm">
© 2026 UMKMMarket
</p>

</div>

</footer>

</body>
</html>