<x-app-layout>
<x-slot name="title">Pesanan {{ $order->code }}</x-slot>
@php
 $tgl = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $jam = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y, H:i') : '';
 $periode = fn ($a, $b) => $a->isSameDay($b) ? $tgl($a) : ($a->isSameYear($b) ? \Illuminate\Support\Carbon::parse($a)->locale('id')->translatedFormat('j M') . ' – ' . $tgl($b) : $tgl($a) . ' – ' . $tgl($b));
 $step = ['pending_payment' => 1, 'waiting_confirmation' => 2, 'approved' => 3, 'picked_up' => 4, 'return_pending' => 5, 'returned' => 6][$order->status] ?? 0;
 $labels = ['Bayar', 'Konfirmasi admin', 'Ambil alat', 'Kembalikan', 'Selesai'];
 $days = (int) $order->start_date->diffInDays($order->end_date) + 1;
 $isOwner = (int) auth()->id() === (int) $order->user_id;
 $hasProof = $order->photoUrl('pickup') || $order->photoUrl('return');
@endphp
<div class="wrap" style="max-width:860px;padding:40px 24px 64px">
 @if(auth()->user()->role === 'admin')
  <a class="link" href="{{ route('admin.dashboard') }}">← Dashboard admin</a>
 @else
  <a class="link" href="{{ route('dashboard') }}">← Pesanan saya</a>
 @endif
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
    @if($isOwner)
    <div class="row">
     @if($order->qr_url)<a class="btn lg" href="{{ $order->qr_url }}">Bayar sekarang →</a>@endif
     <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">@csrf<button class="btn lg ghost">Batalkan pesanan</button></form>
    </div>
    <p class="hint">Sudah membayar? Halaman ini akan berubah sendiri dalam beberapa detik.</p>
    @endif
   </div>
   @break

  @case('waiting_confirmation')
   <div class="alert info">Pembayaran sudah kami terima. Admin sedang mengecek pesananmu. Halaman ini akan berubah sendiri begitu disetujui.</div>
   @break

  @case('approved')
   <div class="alert ok"><b>Pesanan disetujui, alat sudah dapat diambil.</b><br>Datang ke toko dan tunjukkan kode <b>{{ $order->code }}</b>.</div>
   @if($isOwner)
    @if(today()->lt($order->start_date))
     <div class="alert info" style="margin-top:12px">Alat bisa diambil mulai <b>{{ $tgl($order->start_date) }}</b>. Formulir foto bukti akan muncul di halaman ini pada hari itu.</div>
    @else
     @include('partials.proof-form', ['id' => 'pickup', 'action' => route('orders.pickup', $order), 'title' => 'Bukti pengambilan alat',
      'desc' => 'Saat menerima alat, foto semua alat yang kamu terima dengan jelas. Foto ini menjadi bukti kondisi alat untuk kamu dan admin.',
      'button' => 'Kirim foto & mulai sewa'])
    @endif
   @endif
   @break

  @case('picked_up')
   @if($order->isLate())
    <div class="alert bad"><b>Waktu sewa sudah lewat.</b> Segera kembalikan alat dan kirim foto bukti pengembalian.</div>
   @else
    <div class="alert info"><b>Alat sedang dipinjam.</b> Kembalikan paling lambat <b>{{ $tgl($order->end_date) }}</b>.</div>
   @endif
   @if($isOwner)
    @if($order->return_photo)<div class="alert warn" style="margin-top:12px">Admin meminta foto pengembalian yang lebih jelas. Kirim ulang foto di bawah.</div>@endif
    @include('partials.proof-form', ['id' => 'return', 'action' => route('orders.return', $order), 'title' => 'Bukti pengembalian alat',
     'desc' => 'Saat mengembalikan, foto semua alat yang kamu serahkan. Admin akan mencocokkannya dengan foto saat pengambilan.',
     'button' => 'Kirim foto pengembalian'])
   @endif
   @break

  @case('return_pending')
   <div class="alert warn">Foto pengembalian sudah terkirim. Admin sedang mengecek kondisi alat. Halaman ini akan berubah sendiri setelah selesai.</div>
   @break

  @case('returned')
   <div class="alert ok">Alat sudah dikembalikan dan dicek admin. Terima kasih sudah menyewa di FrameRent!</div>
   @break

  @case('rejected')
   <div class="alert bad">Pesanan ditolak. Admin akan menghubungimu lewat WhatsApp soal pengembalian dana.</div>
   @break

  @default
   <div class="alert warn">Pesanan ini dibatalkan dan tidak ditagih.</div>
 @endswitch

 @if($hasProof)
  <div class="panel" style="margin-top:24px">
   <b>Bukti foto</b>
   <div class="proofs">
    @foreach(['pickup' => ['Saat diambil', $order->picked_up_at, $order->pickup_note], 'return' => ['Saat dikembalikan', $order->return_submitted_at, $order->return_note]] as $type => [$cap, $when, $note])
     @if($order->photoUrl($type))
      <figure class="proof" style="margin:0">
       <a href="{{ $order->photoUrl($type) }}" target="_blank" rel="noopener"><img src="{{ $order->photoUrl($type) }}" alt="Foto bukti {{ strtolower($cap) }}" loading="lazy"></a>
       <div><b>{{ $cap }}</b><span class="muted">{{ $jam($when) }}</span>@if($note)<span>“{{ $note }}”</span>@endif</div>
      </figure>
     @else
      <figure class="proof empty-proof" style="margin:0"><a>Belum ada foto</a><div><b>{{ $cap }}</b></div></figure>
     @endif
    @endforeach
   </div>
  </div>
 @endif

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
  var cur = @json($order->status), waitFor = ['pending_payment', 'waiting_confirmation', 'return_pending'];
  if (waitFor.indexOf(cur) > -1) {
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
