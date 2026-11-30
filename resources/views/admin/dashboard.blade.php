<x-app-layout>
<x-slot name="title">Dashboard admin</x-slot>
@php
 $rp = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');
 $tgl = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $periode = fn ($a, $b) => $a->isSameDay($b) ? $tgl($a) : ($a->isSameYear($b) ? \Illuminate\Support\Carbon::parse($a)->locale('id')->translatedFormat('j M') . ' – ' . $tgl($b) : $tgl($a) . ' – ' . $tgl($b));
@endphp
<div class="wrap ph">
 <span class="mono muted">Dashboard admin</span>
 <h1>Ringkasan toko.</h1>
 <p>Pendapatan, pesanan yang perlu dikonfirmasi, dan stok alat hari ini dalam satu halaman.</p>
</div>

<div class="wrap" style="padding-bottom:64px">
 @if($errors->any())<div class="alert bad" style="margin-bottom:16px">{{ $errors->first() }}</div>@endif
 @if($waiting)<div class="alert warn" style="margin-bottom:12px">🔔 <b>{{ $waiting }} pesanan</b> sudah dibayar dan menunggu konfirmasimu.</div>@endif
 @if($returning ?? 0)<div class="alert info" style="margin-bottom:16px">📦 <b>{{ $returning }} pengembalian</b> menunggu dicek. Cocokkan foto pengembalian dengan foto saat diambil.</div>@endif

 <div class="kpis">
  @foreach([['Total pendapatan', $rp($income['total'])], ['Bulan ini', $rp($income['month'])], ['Hari ini', $rp($income['today'])], ['Transaksi dibayar', $income['count']]] as [$k, $v])
   <div class="kpi reveal"><span class="mono muted">{{ $k }}</span><b>{{ $v }}</b></div>
  @endforeach
 </div>
 <p class="hint" style="margin-top:10px">Dihitung dari semua pesanan yang sudah dibayar, termasuk yang sedang dipinjam. Pesanan ditolak tidak dihitung.</p>

 <div class="sub"><h2>Pendapatan 6 bulan terakhir</h2></div>
 <div class="table-wrap"><table class="table">
  <thead><tr><th>Bulan</th><th>Transaksi</th><th>Pendapatan</th></tr></thead>
  <tbody>@foreach($monthly as $m)<tr><td>{{ strtr($m['label'], ['May' => 'Mei', 'Aug' => 'Agu', 'Oct' => 'Okt', 'Dec' => 'Des']) }}</td><td>{{ $m['n'] }}</td><td><b>{{ $rp($m['sum']) }}</b></td></tr>@endforeach</tbody>
 </table></div>

 <div class="sub">
  <h2>Pesanan &amp; data penyewa</h2>
  <span class="hint">Data pribadi hanya untuk keperluan layanan sewa.</span>
 </div>
 <div class="table-wrap"><table class="table">
  <thead><tr><th>Pesanan</th><th>Penyewa</th><th>Alat</th><th>Periode</th><th>Status</th><th>Bukti foto</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse($orders as $o)
   <tr>
    <td style="white-space:nowrap"><a class="link" href="{{ route('orders.show', $o) }}"><b>{{ $o->code }}</b></a><br><b>{{ $rp($o->total) }}</b><br><span class="muted" style="font-size:13px">{{ $o->paid_at ? 'Dibayar ' . $o->paid_at->locale('id')->translatedFormat('j M, H:i') : '' }}</span></td>
    <td><b>{{ $o->customer_name ?: $o->user->name }}</b><br>
     @if($o->waUrl())<a class="link" style="white-space:nowrap" href="{{ $o->waUrl() }}" target="_blank" rel="noopener">WA {{ $o->phoneLocal() }}</a><br>@endif
     <span class="muted" style="font-size:13px">{{ $o->user->email }}</span></td>
    <td style="min-width:170px">@foreach($o->items as $it){{ $it->equipment->name }} ×{{ $it->qty }}<br>@endforeach</td>
    <td style="min-width:110px">{{ $periode($o->start_date, $o->end_date) }}
     @if($o->isLate())<br><span class="st bad" style="margin-top:6px">Terlambat</span>@endif</td>
    <td>@include('partials.status', ['st' => $o->status])</td>
    <td style="white-space:nowrap">
     @foreach(['pickup' => 'Ambil', 'return' => 'Kembali'] as $type => $cap)
      @if($o->photoUrl($type))<a href="{{ $o->photoUrl($type) }}" target="_blank" rel="noopener" title="Foto saat {{ strtolower($cap) }}" style="display:inline-flex;flex-direction:column;align-items:center;gap:2px;margin-right:6px;text-decoration:none;font-size:11px;color:var(--mut)"><img class="mini" src="{{ $o->photoUrl($type) }}" alt="Foto {{ strtolower($cap) }}" loading="lazy">{{ $cap }}</a>@endif
     @endforeach
     @if(! $o->photoUrl('pickup') && ! $o->photoUrl('return'))<span class="muted">—</span>@endif
    </td>
    <td>
     <form method="POST" action="{{ route('admin.orders.status', $o) }}" class="stack" style="gap:6px;min-width:132px">@csrf @method('PATCH')
      @if($o->status === 'waiting_confirmation')
       <button name="status" value="approved" class="btn sm">Setujui</button>
       <button name="status" value="rejected" class="btn sm danger" onclick="return confirm('Tolak pesanan ini? Pengembalian dana dilakukan manual lewat dashboard DOKU.')">Tolak</button>
      @elseif($o->status === 'return_pending')
       <button name="status" value="returned" class="btn sm">Selesai, alat lengkap</button>
       <button name="status" value="picked_up" class="btn sm ghost" onclick="return confirm('Minta penyewa mengirim ulang foto pengembalian?')">Minta foto ulang</button>
      @elseif($o->status === 'approved')
       <span class="muted" style="font-size:13px">Menunggu diambil</span>
      @elseif($o->status === 'picked_up')
       <span class="muted" style="font-size:13px">Menunggu dikembalikan</span>
      @else
       <span class="muted">—</span>
      @endif
     </form>
    </td>
   </tr>
  @empty
   <tr><td colspan="7" class="muted">Belum ada pesanan yang dibayar.</td></tr>
  @endforelse
  </tbody>
 </table></div>

 <div class="sub">
  <h2>Stok alat hari ini</h2>
  <a href="{{ route('admin.equipment.create') }}" class="btn">+ Tambah alat</a>
 </div>
 <div class="table-wrap"><table class="table">
  <thead><tr><th>Alat</th><th>Kategori</th><th>Stok</th><th>Sedang dipesan</th><th>Sisa</th><th>Harga/hari</th><th>Aksi</th></tr></thead>
  <tbody>
  @foreach($items as $i)
   <tr>
    <td style="white-space:nowrap">@if($i->imageUrl())<img class="thumb" src="{{ $i->imageUrl() }}" alt="">@endif<b>{{ $i->name }}</b></td>
    <td>{{ ucfirst($i->category) }}</td>
    <td>{{ $i->stock }}</td>
    <td>{{ $i->stock - $i->free }}</td>
    <td><span class="st {{ $i->free > 0 ? 'ok' : 'bad' }}">{{ $i->free }}</span></td>
    <td style="white-space:nowrap">{{ $rp($i->price_per_day) }}</td>
    <td>
     <div class="row" style="flex-wrap:nowrap;gap:8px">
      <a class="btn sm ghost" href="{{ route('admin.equipment.edit', $i) }}">Ubah</a>
      <form method="POST" action="{{ route('admin.equipment.destroy', $i) }}" data-confirm="Hapus {{ $i->name }}? Tindakan ini tidak bisa dibatalkan.">@csrf @method('DELETE')<button class="btn sm danger">Hapus</button></form>
     </div>
    </td>
   </tr>
  @endforeach
  </tbody>
 </table></div>

 <div class="sub"><h2>Koneksi pembayaran</h2></div>
 <form method="POST" action="{{ route('admin.midtrans') }}" class="panel row">@csrf
  <button class="btn ghost">Cek koneksi DOKU</button>
  @if(session('mt'))<span style="color:{{ session('mt')['ok'] ? 'var(--ok)' : 'var(--bad)' }}">{{ session('mt')['msg'] }}</span>
  @else<span class="hint">Pastikan kredensial DOKU diterima sebelum menerima pesanan.</span>@endif
 </form>
</div>
<script>
// Muat ulang tiap 60 detik agar pesanan baru terlihat, kecuali saat admin sedang berinteraksi
(function () { var t; function arm() { clearTimeout(t); t = setTimeout(function () { location.reload(); }, 60000); } ['click', 'keydown', 'scroll'].forEach(function (e) { addEventListener(e, arm, {passive: true}); }); arm(); })();
</script>
</x-app-layout>
