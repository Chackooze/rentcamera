<x-guest-layout>
@php
 $catInfo = [
  'kamera'   => ['Kamera', 'Mirrorless dan kamera sinema untuk foto maupun video.'],
  'lensa'    => ['Lensa', 'Zoom serbaguna, lensa fix, sampai tele.'],
  'lighting' => ['Lighting', 'LED, flash studio, tube light, dan softbox.'],
  'tripod'   => ['Tripod', 'Tripod, monopod, dan slider untuk gerakan halus.'],
  'grip'     => ['Grip', 'C-stand, clamp, reflektor, dan aksesori set.'],
 ];
@endphp

<section class="hero" aria-label="FrameRent">
 <div class="hero-img"><img src="{{ asset('images/lens.png') }}" alt=""></div>
 <h1 class="mega">FrameRent</h1>
</section>
<div class="hero-copy">
 <p>Sewa kamera dan perlengkapan syuting tanpa ribet. Cek stok, pilih tanggal, bayar online, lalu tinggal ambil alatnya.</p>
 <div class="row" style="justify-content:center">
  <a class="btn lg" href="{{ route('login') }}">Mulai sewa →</a>
  <a class="btn lg ghost" href="#kategori">Lihat peralatan</a>
 </div>
</div>

<div class="mq" aria-hidden="true"><span>{{ str_repeat('KAMERA ✦ LENSA ✦ LIGHTING ✦ TRIPOD ✦ GRIP ✦ ', 12) }}</span></div>

<section class="sec" id="cara">
 <div class="wrap">
  <div class="sec-head reveal">
   <span class="mono muted">Cara sewa</span>
   <h2 class="h2">Empat langkah, langsung syuting.</h2>
   <p class="lead">Semua dilakukan dari website. Kamu cukup datang saat mengambil alat.</p>
  </div>
  <div class="steps">
   @foreach([
    ['Pilih alat', 'Cari di katalog, lihat stok yang tersisa, lalu masukkan ke keranjang.'],
    ['Atur tanggal', 'Tentukan tanggal mulai dan selesai. Stok dihitung sesuai tanggalmu.'],
    ['Bayar online', 'Bayar lewat DOKU: QRIS, e-wallet, atau virtual account.'],
    ['Ambil alat', 'Setelah admin menyetujui, tunjukkan kode pesanan saat pengambilan.'],
   ] as $i => [$t, $d])
   <div class="step reveal"><span class="num">{{ $i + 1 }}</span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
   @endforeach
  </div>
 </div>
</section>

<section class="sec" id="kategori" style="padding-top:0">
 <div class="wrap">
  <div class="sec-head reveal row" style="justify-content:space-between;align-items:flex-end">
   <div>
    <span class="mono muted">Peralatan</span>
    <h2 class="h2">Lengkap dari kamera sampai grip.</h2>
   </div>
   <span class="mono muted">{{ $cats->sum('n') }} jenis alat · {{ $cats->sum('units') }} unit</span>
  </div>
  <div class="cats">
   @foreach(\App\Models\Equipment::CATEGORIES as $name)
    @php $c = $cats[$name] ?? null; [$label, $desc] = $catInfo[$name] ?? [ucfirst($name), '']; @endphp
    <a class="cat reveal" href="{{ route('login') }}">
     <div class="ic">@include('partials.icon', ['cat' => $name, 's' => 60])</div>
     <b>{{ $label }}</b>
     <span class="muted" style="font-size:14px">{{ $desc }}</span>
     <span class="mono muted" style="margin-top:6px">{{ $c->n ?? 0 }} jenis · {{ $c->units ?? 0 }} unit</span>
    </a>
   @endforeach
  </div>
 </div>
</section>

<section class="sec" id="faq" style="padding-top:0">
 <div class="wrap">
  <div class="sec-head reveal">
   <span class="mono muted">Tanya jawab</span>
   <h2 class="h2">Yang sering ditanyakan.</h2>
  </div>
  <div class="faq">
   <details class="reveal"><summary>Bayarnya pakai apa?</summary><p>Pembayaran lewat DOKU. Kamu bisa memakai QRIS, e-wallet, atau virtual account, sesuai metode yang tersedia di halaman pembayaran.</p></details>
   <details class="reveal"><summary>Kapan alat bisa diambil?</summary><p>Setelah pembayaran diterima, admin akan mengecek pesananmu. Begitu statusnya "Disetujui · siap diambil", alat bisa diambil dengan menunjukkan kode pesanan.</p></details>
   <details class="reveal"><summary>Bisa membatalkan pesanan?</summary><p>Bisa, selama pesanan belum dibayar. Untuk pesanan yang sudah dibayar, hubungi admin supaya dibantu pembatalan dan pengembalian dananya.</p></details>
   <details class="reveal"><summary>Bagaimana tahu alatnya tersedia?</summary><p>Katalog menampilkan sisa stok untuk tanggal yang kamu pilih. Ada juga kalender ketersediaan 30 hari untuk setiap alat.</p></details>
  </div>
 </div>
</section>

<section class="wrap" style="padding-bottom:40px">
 <div class="cta reveal">
  <h2 class="h2">Siap mulai syuting?</h2>
  <a class="btn lg" href="{{ route('login') }}">Masuk dan sewa sekarang →</a>
 </div>
</section>
</x-guest-layout>
