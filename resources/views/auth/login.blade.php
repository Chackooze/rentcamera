<x-guest-layout>
<div class="auth">
 <div class="auth-art">
  <div>
   <span class="mono muted">Masuk</span>
   <h1>Selamat<br>datang.</h1>
  </div>
  <img src="{{ asset('images/lens.png') }}" alt="">
 </div>
 <div class="auth-box">
  <h2>Masuk ke FrameRent</h2>
  @foreach($errors->all() as $m)<div class="alert bad">{{ $m }}</div>@endforeach
  <a class="btn lg block" href="{{ route('auth0.redirect') }}">Masuk →</a>
  <p class="hint">Belum punya akun? Tekan Masuk, lalu pilih <b>Sign up</b>.</p>
 </div>
</div>
</x-guest-layout>
