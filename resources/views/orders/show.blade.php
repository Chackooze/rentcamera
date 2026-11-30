<x-app-layout>
<x-slot name="title">Pesanan {{ $order->code }}</x-slot>
@php
 $tgl = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $periode = fn ($a, $b) => $a->isSameDay($b) ? $tgl($a) : ($a->isSameYear($b) ? \Illuminate\Support\Carbon::parse($a)->locale('id')->translatedFormat('j M') . ' – ' . $tgl($b) : $tgl($a) . ' – ' . $tgl($b));
 $step = ['pending_payment' => 1, 'waiting_confirmation' => 2, 'approved' => 3, 'returned' => 5][$order->status] ?? 0;
 $labels = ['Bayar', 'Konfirmasi admin', 'Ambil alat', 'Selesai'];
 $days = (int) $order->start_date->diffInDays($order->end_date) + 1;
@endphp
<div class="wrap" style="max-width:820px;padding:40px 24px 64px">
 <a class="link" href="{{ route('dashboard') }}">← Pesanan saya</a>
 <div class="row" style="justify-content:space-between;margin-top:20px">
  @include('partials.status', ['st' => $order->status])
  <span class="mono muted">Kode pesanan</span>
 </div>
 <h1 style="font-size:clamp(34px,6vw,60px);font-weight:700;letter-spacing:-.045em;margin:10px 0 6px">{{ $order->code }}</h1>
 <p class="muted" style="margin:0">{{ $periode($order->start_date, $order->end_date) }} · {{ $days }} hari
  @if($order->customer_name) · {{ $order->customer_name }} ({{ $order->phoneLocal() }}) @endif</p>

 @if($errors->any())<div class="alert bad" style="margin-top:16px">{{ $errors->first() }}</div>@endif

 @if($step)
  <ol class="progress" aria-label="Tahap pesanan">
   @foreach($labels as $n => $t)
    <li class="{{ $n + 1 < $step ? 'done' : ($n + 1 === $step ? 'now' : '') }}"><i></i>{{ $t }}</li>
   @endforeach
  </ol>
 @endif

 @switch($order->status)
  @case('pending_payment')
   <div class="panel stack" style="margin-top:8px">
    <b style="font-size:18px">Selesaikan pembayaran</b>
    <p style="margin:0">Total <b>Rp{{ number_format($order->total, 0, ',', '.') }}</b>. Sisa waktu <b id="cd">--:--</b>. Setelah lewat, pesanan otomatis batal.</p>
    <div class="row">
     @if($order->qr_url)<a class="btn lg" href="{{ $order->qr_url }}">Bayar sekarang →</a>@endif
     <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">@csrf<button class="btn lg ghost">Batalkan pesanan</button></form>
    </div>
    <p class="hint">Sudah membayar? Halaman ini akan berubah sendiri dalam beberapa detik.</p>
   </div>
   @break
  @case('waiting_confirmation')
   <div class="alert info">Pembayaran sudah kami terima. Admin sedang mengecek pesananmu. Halaman ini akan berubah sendiri begitu disetujui.</div>
   @break
  @case('approved')
   <div class="alert ok"><b>Pesanan disetujui, alat sudah dapat diambil.</b><br>Tunjukkan kode <b>{{ $order->code }}</b> saat pengambilan.</div>
   @break
  @case('returned')
   <div class="alert ok">Alat sudah dikembalikan. Terima kasih sudah menyewa di FrameRent!</div>
   @break
  @case('rejected')
   <div class="alert bad">Pesanan ditolak. Admin akan menghubungimu lewat WhatsApp soal pengembalian dana.</div>
   @break
  @default
   <div class="alert warn">Pesanan ini dibatalkan dan tidak ditagih.</div>
 @endswitch

 <div class="panel" style="margin-top:24px">
  <b>Rincian</b>
  <ul class="items" style="margin-top:8px">
   @foreach($order->items as $it)
    <li><span>{{ $it->equipment->name }} <span class="muted">×{{ $it->qty }}</span></span><span>Rp{{ number_format($it->price, 0, ',', '.') }} / hari</span></li>
   @endforeach
  </ul>
  <div class="total"><span class="muted">Total {{ $days }} hari</span><b>Rp{{ number_format($order->total, 0, ',', '.') }}</b></div>
 </div>
</div>

<script>
(function () {
  var cur = @json($order->status), done = ['approved', 'rejected', 'returned', 'cancelled'];
  if (done.indexOf(cur) === -1) {
    setInterval(function () {
      fetch(@json(route('orders.status', $order)), {headers: {Accept: 'application/json'}})
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.status !== cur) location.reload(); })
        .catch(function () {});
    }, 4000);
  }
  @if($order->status === 'pending_payment' && $order->expires_at)
  var end = new Date(@json($order->expires_at->toIso8601String())), el = document.getElementById('cd');
  function t() { var s = Math.max(0, Math.floor((end - new Date()) / 1000)); el.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); }
  t(); setInterval(t, 1000);
  @endif
})();
</script>
</x-app-layout>
