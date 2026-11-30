<x-guest-layout>
<div class="auth">
 <div class="auth-l"><div><p class="mono">Masuk</p><h1 class="big">Selamat<br>datang.</h1></div>@include('partials.lens',['w'=>240])</div>
 <div class="auth-f">
  @foreach($errors->all() as $m)<p class="err">{{ $m }}</p>@endforeach
  <a class="btn" href="{{ route('auth0.redirect') }}" style="text-align:center">Masuk →</a>
 </div>
</div>
</x-guest-layout>
