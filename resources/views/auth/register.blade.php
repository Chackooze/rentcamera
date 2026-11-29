<x-guest-layout>
<div class="auth">
 <div class="auth-l"><div><p class="mono">Daftar</p><h1 class="big">Mulai<br>sewa.</h1></div>@include('partials.lens',['w'=>240])</div>
 <div class="auth-f">
  @foreach($errors->all() as $m)<p class="err">{{ $m }}</p>@endforeach
  <p>Buat akun lewat Auth0 dengan email aktif. Auth0 akan mengirim link verifikasi ke email Anda. Setelah mengklik link itu, masuk kembali ke FrameRent.</p>
  <a class="btn" href="{{ route('auth0.redirect', ['mode' => 'signup']) }}" style="text-align:center">Daftar dengan Auth0 →</a>
  <p class="mono">Sudah punya akun? <a href="{{ route('login') }}" style="color:inherit">Masuk</a></p>
 </div>
</div>
</x-guest-layout>
