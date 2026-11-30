<x-app-layout>
<x-slot name="title">Profil</x-slot>
<div class="wrap ph">
 <span class="mono muted">Profil</span>
 <h1>Akun kamu.</h1>
</div>
<div class="wrap" style="max-width:720px;padding-bottom:64px">
 <div class="panel">
  <ul class="items">
   <li><span class="muted">Nama</span><b>{{ $user->name }}</b></li>
   <li><span class="muted">Email</span><b>{{ $user->email }}</b></li>
   <li><span class="muted">Peran</span><b>{{ $user->role === 'admin' ? 'Admin' : 'Penyewa' }}</b></li>
  </ul>
 </div>
 <p class="hint" style="margin-top:14px">Untuk mengganti password, keluar lalu pilih "Forgot password?" di halaman masuk.</p>
</div>
</x-app-layout>
