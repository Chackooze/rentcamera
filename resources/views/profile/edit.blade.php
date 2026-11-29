<x-app-layout>
<x-slot name="header"><h2>Profil</h2></x-slot>
<div class="sec" style="padding-bottom:56px;max-width:640px">
 <table>
  <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
  <tr><th>Email</th><td>{{ $user->email }}</td></tr>
  <tr><th>Peran</th><td>{{ $user->role }}</td></tr>
 </table>
 <p class="mono" style="color:var(--mut);margin-top:16px">Akun dikelola lewat Auth0. Untuk mengganti password, pakai opsi lupa password di halaman login Auth0.</p>
</div>
</x-app-layout>
