<div
class="
bg-white/90
backdrop-blur-xl
rounded-[36px]
shadow-[0_20px_60px_rgba(15,23,42,.08)]
border
border-slate-100
p-6
sticky
top-6
overflow-hidden
min-h-[88vh]
flex
flex-col
justify-between">

<!-- TOP -->
<div>

<!-- LOGO + PROFILE -->
<div
class="
text-center
pb-6
border-b
border-slate-100">

<div
class="
relative
w-24
h-24
mx-auto
mb-4">

<!-- GLOW -->
<div
class="
absolute
inset-0
rounded-[32px]
bg-gradient-to-br
from-green-400
to-green-700
blur-xl
opacity-30">
</div>

<!-- AVATAR -->
<div
class="
relative
w-full
h-full
rounded-[32px]
bg-gradient-to-br
from-green-500
to-green-700
flex
items-center
justify-center
text-4xl
shadow-xl">

👨‍💼

</div>

</div>

<h2
class="
text-3xl
font-black
text-slate-900">

Admin Panel

</h2>

<p
class="
text-slate-400
text-sm
mt-1">

UMKM Marketplace

</p>

@if(Auth::check())

<div
class="
mt-5
bg-slate-50
rounded-3xl
border
border-slate-100
p-4">

<div
class="
font-bold
text-slate-800">

{{ Auth::user()->name }}

</div>

<div
class="
text-xs
text-slate-400
mt-1">

Administrator

</div>

</div>

@endif

</div>


<!-- MENU -->
<div class="mt-6 space-y-3">

<!-- DASHBOARD -->
<a
href="{{ route('admin.dashboard') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.dashboard')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.dashboard')
? 'bg-white/20'
: 'bg-green-100' }}">

🏠

</div>

Dashboard

</a>


<!-- VENDOR -->
<a
href="{{ route('admin.vendors') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.vendors*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.vendors*')
? 'bg-white/20'
: 'bg-green-100' }}">

🏪

</div>

Vendor

</a>


<!-- CUSTOMER -->
<a
href="{{ route('admin.customers') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.customers*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.customers*')
? 'bg-white/20'
: 'bg-blue-100' }}">

👤

</div>

Customer

</a>


<!-- PRODUK -->
<a
href="{{ route('admin.products') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.products*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.products*')
? 'bg-white/20'
: 'bg-orange-100' }}">

📦

</div>

Produk

</a>


<!-- ORDER -->
<a
href="{{ route('admin.orders') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.orders*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.orders*')
? 'bg-white/20'
: 'bg-purple-100' }}">

🛒

</div>

Order

</a>


<!-- KATEGORI -->
<a
href="{{ route('admin.categories') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.categories*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.categories*')
? 'bg-white/20'
: 'bg-pink-100' }}">

🏷️

</div>

Kategori

</a>


<!-- REVIEW -->
<a
href="{{ route('admin.reviews') }}"
class="
group
flex
items-center
gap-4
px-4
py-4
rounded-3xl
font-bold
transition-all
duration-300
{{ request()->routeIs('admin.reviews*')
? 'bg-gradient-to-r from-green-500 to-green-700 text-white shadow-lg scale-[1.02]'
: 'text-slate-700 hover:bg-slate-50 hover:shadow-md' }}">

<div
class="
w-12
h-12
rounded-2xl
flex
items-center
justify-center
text-xl
{{ request()->routeIs('admin.reviews*')
? 'bg-white/20'
: 'bg-yellow-100' }}">

⭐

</div>

Review

</a>

</div>

</div>


<!-- LOGOUT -->
<div
class="
pt-6
mt-6
border-t
border-slate-100">

<form
method="POST"
action="{{ route('logout') }}">

@csrf

<button
class="
w-full
py-4
rounded-3xl
bg-gradient-to-r
from-red-500
to-red-600
text-white
font-bold
shadow-lg
hover:scale-[1.02]
transition-all">

🚪 Logout

</button>

</form>

</div>

</div>