<x-app-layout>
<x-slot name="title">Keranjang</x-slot>
@php
 $fmt = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $short = collect($c['lines'])->filter(fn ($l) => $l['avail'] < $l['qty']);
@endphp
<div class="wrap ph">
 <div class="flow"><span class="on">1. Keranjang</span>›<span class="on">2. Data penyewa</span>›<span>3. Bayar</span>›<span>4. Ambil alat</span></div>
 <h1>Keranjang</h1>
</div>

<div class="wrap" style="padding-bottom:64px">
@if($errors->any())<div class="alert bad" style="margin-bottom:20px">{{ $errors->first() }}</div>@endif

@if(! $c['lines'])
 <div class="empty">
  <b>Keranjangmu masih kosong.</b>
  <p style="margin:0 0 18px">Pilih alat di katalog, lalu tekan "Tambah".</p>
  <a class="btn" href="{{ route('catalog') }}">Buka katalog →</a>
 </div>
@else
 <div class="cart">
  <section>
   @if($short->count())<div class="alert warn" style="margin-bottom:16px">Beberapa alat stoknya kurang untuk tanggal ini. Kurangi jumlahnya atau ubah tanggal sewa.</div>@endif
   @foreach($c['lines'] as $l)
    <div class="line">
     <div class="line-media">
      @if($l['eq']->imageUrl())<img class="photo" src="{{ $l['eq']->imageUrl() }}" alt="">
      @else @include('partials.icon', ['cat' => $l['eq']->category, 's' => 44]) @endif
     </div>
     <div>
      <span class="mono muted">{{ $l['eq']->category }}</span>
      <h3>{{ $l['eq']->name }}</h3>
      <span class="muted" style="font-size:14px">Rp{{ number_format($l['eq']->price_per_day, 0, ',', '.') }} / hari ·
       @if($l['avail'] < $l['qty'])<span style="color:var(--bad)">hanya tersisa {{ $l['avail'] }}</span>@else tersedia {{ $l['avail'] }} @endif
      </span>
     </div>
     <div class="line-right">
      <form method="POST" action="{{ route('cart.update', $l['eq']) }}">@csrf @method('PATCH')
       <span class="qty"><button type="button" data-step="-1" aria-label="Kurangi">−</button><input type="number" name="qty" value="{{ $l['qty'] }}" min="1" max="99" aria-label="Jumlah" data-autosubmit><button type="button" data-step="1" aria-label="Tambah">+</button></span>
      </form>
      <b>Rp{{ number_format($l['sub'], 0, ',', '.') }}</b>
      <form method="POST" action="{{ route('cart.remove', $l['eq']) }}">@csrf @method('DELETE')<button class="link" style="color:var(--mut)">Hapus</button></form>
     </div>
    </div>
   @endforeach
   <a class="link" href="{{ route('catalog') }}" style="display:inline-block;margin-top:18px">+ Tambah alat lain</a>
  </section>

  <aside class="summary">
   <div class="panel stack">
    <b>Tanggal sewa</b>
    <form method="POST" action="{{ route('cart.dates') }}" class="stack">@csrf
     <div class="row" style="flex-wrap:nowrap">
      <div class="field" style="flex:1"><label for="cs">Mulai</label><input type="date" id="cs" name="start_date" value="{{ $c['s'] }}" min="{{ today()->toDateString() }}" data-start="ce"></div>
      <div class="field" style="flex:1"><label for="ce">Selesai</label><input type="date" id="ce" name="end_date" value="{{ $c['e'] }}"></div>
     </div>
     <button class="btn ghost sm">Perbarui tanggal</button>
    </form>
    <p class="hint">{{ $fmt($c['s']) }} – {{ $fmt($c['e']) }} · {{ $c['days'] }} hari</p>
   </div>

   <form method="POST" action="{{ route('checkout') }}" class="panel stack">@csrf
    <b>Data penyewa</b>
    <div class="field"><label for="cn">Nama lengkap</label>
     <input type="text" id="cn" name="customer_name" value="{{ old('customer_name', $prefill['name']) }}" required maxlength="100" autocomplete="name"></div>
    <div class="field"><label for="cp">Nomor WhatsApp</label>
     <input type="tel" id="cp" name="customer_phone" value="{{ old('customer_phone', $prefill['phone']) }}" placeholder="081234567890" required inputmode="tel" autocomplete="tel">
     <p class="hint">Dipakai admin untuk mengabari soal pengambilan alat.</p></div>
    <div class="total"><span class="muted">Total {{ $c['days'] }} hari</span><b>Rp{{ number_format($c['total'], 0, ',', '.') }}</b></div>
    <button class="btn lg block">Lanjut ke pembayaran →</button>
    <p class="hint">Kamu akan diarahkan ke halaman DOKU. Pilih QRIS, e-wallet, atau virtual account. Batas bayar 30 menit, dan stok ditahan selama itu.</p>
   </form>
  </aside>
 </div>
@endif
</div>
</x-app-layout>
