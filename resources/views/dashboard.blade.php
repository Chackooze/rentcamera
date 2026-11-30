<x-app-layout>
<x-slot name="title">Pesanan saya</x-slot>
@php
 $tgl = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $periode = fn ($a, $b) => $a->isSameDay($b) ? $tgl($a) : ($a->isSameYear($b) ? \Illuminate\Support\Carbon::parse($a)->locale('id')->translatedFormat('j M') . ' – ' . $tgl($b) : $tgl($a) . ' – ' . $tgl($b));
 $first = \Illuminate\Support\Str::before(auth()->user()->name, ' ');
 $notes = [
  'pending_payment' => 'Selesaikan pembayaran supaya pesanan diproses.',
  'waiting_confirmation' => 'Pembayaran diterima. Admin sedang mengecek pesananmu.',
  'approved' => 'Pesanan disetujui, alat sudah dapat diambil. Kirim foto bukti saat menerima alat.',
  'picked_up' => 'Alat sedang kamu pinjam. Saat mengembalikan, kirim foto bukti pengembalian.',
  'return_pending' => 'Foto pengembalian terkirim. Admin sedang mengecek kondisi alat.',
  'returned' => 'Alat sudah dikembalikan dan dicek admin. Terima kasih sudah menyewa!',
  'cancelled' => 'Pesanan dibatalkan dan tidak ditagih.',
  'rejected' => 'Pesanan ditolak. Admin akan menghubungimu soal pengembalian dana.',
 ];
 $empty = [
  'unpaid' => 'Tidak ada pesanan yang menunggu pembayaran.',
  'paid' => 'Belum ada pesanan yang sudah dibayar.',
  'done' => 'Belum ada pesanan yang selesai.',
  'cancelled' => 'Tidak ada pesanan yang dibatalkan.',
 ];
@endphp

<div class="wrap ph">
 <span class="mono muted">Pesanan saya</span>
 <h1>Halo, {{ $first }}.</h1>
 <p>Pantau semua sewaanmu di sini, dari menunggu pembayaran sampai alat dikembalikan.</p>
</div>

<div class="wrap" style="padding-bottom:64px">
 @if($errors->any())<div class="alert bad" style="margin-bottom:16px">{{ $errors->first() }}</div>@endif
 <div class="row" style="justify-content:space-between">
  <nav class="tabs" aria-label="Status pesanan">
   @foreach($tabs as $k => $t)
    <a class="tab {{ $tab === $k ? 'on' : '' }}" href="{{ route('dashboard', ['tab' => $k]) }}">{{ $t[0] }}<small>{{ $counts[$k] }}</small></a>
   @endforeach
  </nav>
  <a class="btn" href="{{ route('catalog') }}">+ Sewa alat</a>
 </div>

 @if($orders->count())
 <div class="orders">
  @foreach($orders as $o)
   <article class="order reveal">
    <div class="order-top">
     @include('partials.status', ['st' => $o->status])
     <span class="mono muted">{{ $o->code }}</span>
    </div>
    <b style="font-size:17px">{{ $periode($o->start_date, $o->end_date) }}</b>
    <p class="muted" style="margin:0;font-size:14px">
     @foreach($o->items as $it){{ $it->equipment->name }} ×{{ $it->qty }}@if(! $loop->last), @endif @endforeach
    </p>
    <div class="price">Rp{{ number_format($o->total, 0, ',', '.') }}</div>
    <p class="note">
     {{ $notes[$o->status] ?? '' }}
     @if($o->status === 'pending_payment' && $o->expires_at) Batas bayar pukul {{ $o->expires_at->format('H:i') }}. @endif
    </p>
    <div class="order-actions">
     @if($o->status === 'pending_payment')
      <a class="btn sm" href="{{ route('orders.show', $o) }}">Bayar sekarang</a>
      <form method="POST" action="{{ route('orders.cancel', $o) }}" data-confirm="Batalkan pesanan {{ $o->code }}?">@csrf<button class="btn sm danger">Batalkan</button></form>
     @elseif($o->status === 'approved')
      <a class="btn sm" href="{{ route('orders.show', $o) }}">Ambil alat & kirim foto</a>
     @elseif($o->status === 'picked_up')
      <a class="btn sm" href="{{ route('orders.show', $o) }}">Kembalikan alat</a>
      @if($o->isLate())<span class="st bad">Terlambat</span>@endif
     @else
      <a class="btn sm ghost" href="{{ route('orders.show', $o) }}">Lihat detail</a>
     @endif
    </div>
   </article>
  @endforeach
 </div>
 @else
  <div class="empty" style="margin-top:20px">
   <b>{{ $empty[$tab] ?? 'Belum ada pesanan.' }}</b>
   <p style="margin:0 0 18px">Mulai dari katalog untuk menyewa alat.</p>
   <a class="btn" href="{{ route('catalog') }}">Buka katalog →</a>
  </div>
 @endif
</div>
</x-app-layout>
