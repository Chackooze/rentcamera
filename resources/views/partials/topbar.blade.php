<header class="tb">
 <div class="wrap tb-in">
  <a href="{{ url('/') }}" class="logo" aria-label="FrameRent, ke beranda"><i></i>FrameRent</a>
  <nav class="nav" aria-label="Menu utama">
  @auth
   <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'calendar') ? 'on' : '' }}">Katalog</a>
   @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">Dashboard admin</a>
   @else
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard', 'orders.*') ? 'on' : '' }}">Pesanan saya</a>
    <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') ? 'on' : '' }}">Keranjang</a>
   @endif
   <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}">Profil</a>
  @else
   <a href="{{ url('/') }}#cara">Cara sewa</a>
   <a href="{{ url('/') }}#kategori">Peralatan</a>
   <a href="{{ url('/') }}#faq">Tanya jawab</a>
  @endauth
  </nav>
  <div class="tb-right">
   <span class="clock" id="clk" aria-hidden="true"></span>
   @auth
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn ghost sm">Keluar</button></form>
   @else
    <a class="btn sm" href="{{ route('login') }}">Masuk</a>
   @endauth
  </div>
 </div>
</header>
@auth
 @if(auth()->user()->role !== 'admin' && ! request()->routeIs('cart'))
  @php $cartCount = count(session('cart', [])); @endphp
  <a href="{{ route('cart') }}" class="fab {{ session('ok') && $cartCount ? 'bump' : '' }}" aria-label="Buka keranjang ({{ $cartCount }} alat)" title="Keranjang">
   <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20.5 7H6"/></svg>
   @if($cartCount > 0)<span class="fab-n">{{ $cartCount }}</span>@endif
  </a>
 @endif
@endauth
