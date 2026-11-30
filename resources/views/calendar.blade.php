<x-app-layout>
<x-slot name="title">Jadwal {{ $equipment->name }}</x-slot>
@php
 $first = \Illuminate\Support\Carbon::parse(array_key_first($days));
 $pad = $first->dayOfWeekIso - 1;
 $wd = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
 $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
@endphp
<div class="wrap ph">
 <a class="link" href="{{ route('catalog') }}">← Kembali ke katalog</a>
 <h1 style="margin-top:16px">{{ $equipment->name }}</h1>
 <p>Jumlah unit yang masih bisa disewa setiap hari, untuk 30 hari ke depan. Total stok: {{ $equipment->stock }} unit.</p>
</div>
<div class="wrap" style="padding-bottom:64px">
 <div class="legend">
  <span><i style="background:var(--ok-bg);border:1px solid var(--ok)"></i>Tersedia</span>
  <span><i style="background:var(--warn-bg);border:1px solid var(--warn)"></i>Tinggal sedikit</span>
  <span><i style="background:var(--bad-bg);border:1px solid var(--bad)"></i>Habis</span>
 </div>
 <div class="cal">
  @foreach($wd as $w)<div class="wd">{{ $w }}</div>@endforeach
  @for($k = 0; $k < $pad; $k++)<div class="day blank"></div>@endfor
  @foreach($days as $d => $n)
   @php $c = \Illuminate\Support\Carbon::parse($d); $cls = $n < 1 ? 'out' : ($equipment->stock && $n / $equipment->stock <= .34 ? 'low' : ''); @endphp
   <div class="day {{ $cls }}" title="{{ $n }} unit tersedia">
    <span>{{ $c->day }} {{ $bulan[$c->month] }}</span>
    <b>{{ $n }}</b>
   </div>
  @endforeach
 </div>
 <div class="row" style="margin-top:24px">
  <a class="btn" href="{{ route('catalog') }}">Pilih tanggal di katalog →</a>
 </div>
</div>
</x-app-layout>
