<x-app-layout>
<x-slot name="title">Katalog</x-slot>
@php
 $labels = ['kamera' => 'Kamera', 'lensa' => 'Lensa', 'lighting' => 'Lighting', 'tripod' => 'Tripod', 'grip' => 'Grip'];
 $days = (int) \Illuminate\Support\Carbon::parse($s)->diffInDays(\Illuminate\Support\Carbon::parse($e)) + 1;
 $fmt = fn ($d) => \Illuminate\Support\Carbon::parse($d)->locale('id')->translatedFormat('j M Y');
 $byCat = $items->groupBy('category')->map->count();
@endphp

<div class="wrap ph">
 <span class="mono muted">Katalog</span>
 <h1>Pilih alatmu.</h1>
 <p>Atur tanggal sewa dulu, lalu stok di bawah akan menyesuaikan. Tambahkan alat ke keranjang, bayar sekali untuk semuanya.</p>
</div>

<div class="toolbar">
 <div class="wrap toolbar-in">
  <form class="dates" method="GET" action="{{ route('catalog') }}">
   <div class="field"><label for="start">Mulai sewa</label><input type="date" id="start" name="start" value="{{ $s }}" min="{{ today()->toDateString() }}" data-start="end"></div>
   <div class="field"><label for="end">Selesai</label><input type="date" id="end" name="end" value="{{ $e }}"></div>
   <input type="hidden" name="kat" id="kat">
   <button class="btn">Cek stok</button>
  </form>
  <div class="tools">
   <div class="field search">
    <label for="q">Cari alat</label>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" style="top:auto;bottom:15px;transform:none"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <input type="search" id="q" placeholder="Sony, 85mm, softbox…" autocomplete="off">
   </div>
   <div class="field" style="width:190px">
    <label for="sort">Urutkan</label>
    <select id="sort">
     <option value="default">Rekomendasi</option>
     <option value="price-asc">Harga terendah</option>
     <option value="price-desc">Harga tertinggi</option>
     <option value="name">Nama A–Z</option>
     <option value="avail">Stok terbanyak</option>
    </select>
   </div>
  </div>
 </div>
</div>

<div class="wrap" style="padding-bottom:64px">
 @if($errors->any())<div class="alert bad" style="margin-top:16px">{{ $errors->first() }}</div>@endif

 <div class="chips" role="tablist" aria-label="Kategori">
  <button type="button" class="chip on" data-cat="">Semua<small>{{ $items->count() }}</small></button>
  @foreach(\App\Models\Equipment::CATEGORIES as $c)
   <button type="button" class="chip" data-cat="{{ $c }}">{{ $labels[$c] ?? ucfirst($c) }}<small>{{ $byCat[$c] ?? 0 }}</small></button>
  @endforeach
 </div>

 <div class="resbar">
  <span class="muted" style="font-size:14px"><b style="color:var(--ink)" id="count">{{ $items->count() }}</b> alat · {{ $fmt($s) }} – {{ $fmt($e) }} ({{ $days }} hari)</span>
 </div>

 <div class="grid" id="grid">
 @foreach($items as $idx => $i)
  @php
   $ratio = $i->stock ? $i->available / $i->stock : 0;
   $dot = $i->available < 1 ? 'out' : ($ratio <= .34 ? 'low' : '');
  @endphp
  <article class="card reveal" data-cat="{{ $i->category }}" data-name="{{ strtolower($i->name . ' ' . $i->description) }}" data-price="{{ $i->price_per_day }}" data-avail="{{ $i->available }}" data-idx="{{ $idx }}">
   <div class="card-media">
    @if($i->imageUrl())
     <img class="photo" src="{{ $i->imageUrl() }}" alt="{{ $i->name }}" loading="lazy">
    @else
     <span class="ico">@include('partials.icon', ['cat' => $i->category, 's' => 84])</span>
    @endif
    <span class="tag">{{ $labels[$i->category] ?? $i->category }}</span>
    @if($i->available < 1)<span class="tag out">Habis</span>@endif
   </div>
   <div class="card-body">
    <h3 class="card-title">{{ $i->name }}</h3>
    <p class="clamp">{{ $i->description ?: 'Siap dipakai untuk foto dan video.' }}</p>
    <div class="price">Rp{{ number_format($i->price_per_day, 0, ',', '.') }} <small>/ hari</small></div>
    <div class="avail">
     <span class="dot {{ $dot }}"></span>
     @if($i->available < 1) Tidak tersedia di tanggal ini
     @else Tersedia {{ $i->available }} dari {{ $i->stock }} unit
     @endif
    </div>
    <div class="card-actions">
     @if($i->available > 0)
      <form method="POST" action="{{ route('cart.add') }}">@csrf
       <input type="hidden" name="equipment_id" value="{{ $i->id }}">
       <input type="hidden" name="start_date" value="{{ $s }}">
       <input type="hidden" name="end_date" value="{{ $e }}">
       <span class="qty"><button type="button" data-step="-1" aria-label="Kurangi">−</button><input type="number" name="qty" value="1" min="1" max="{{ $i->available }}" aria-label="Jumlah"><button type="button" data-step="1" aria-label="Tambah">+</button></span>
       <button class="btn sm">Tambah</button>
      </form>
     @else
      <a class="btn sm ghost block" href="{{ route('calendar', $i) }}">Lihat tanggal kosong</a>
     @endif
    </div>
    @if($i->available > 0)<a class="link" href="{{ route('calendar', $i) }}" style="font-size:13px;color:var(--mut)">Lihat jadwal 30 hari</a>@endif
   </div>
  </article>
 @endforeach
 </div>

 <div class="empty" id="empty" @if($items->count()) hidden @endif>
  <b>Alat tidak ditemukan.</b>
  Coba kata kunci lain atau pilih kategori "Semua".
 </div>
</div>

<script>
(function () {
  var grid = document.getElementById('grid'), cards = Array.prototype.slice.call(grid.children);
  var q = document.getElementById('q'), sort = document.getElementById('sort');
  var count = document.getElementById('count'), empty = document.getElementById('empty');
  var chips = document.querySelectorAll('.chip'), cat = new URLSearchParams(location.search).get('kat') || '';

  function apply() {
    var term = q.value.trim().toLowerCase(), shown = 0;
    cards.forEach(function (c) {
      var ok = (!cat || c.dataset.cat === cat) && (!term || c.dataset.name.indexOf(term) > -1);
      c.hidden = !ok; if (ok) { shown++; c.classList.add('in'); }
    });
    var key = sort.value, sorted = cards.slice().sort(function (a, b) {
      if (key === 'price-asc') return a.dataset.price - b.dataset.price;
      if (key === 'price-desc') return b.dataset.price - a.dataset.price;
      if (key === 'avail') return b.dataset.avail - a.dataset.avail;
      if (key === 'name') return a.querySelector('.card-title').textContent.localeCompare(b.querySelector('.card-title').textContent);
      return a.dataset.idx - b.dataset.idx;
    });
    sorted.forEach(function (c) { grid.appendChild(c); });
    count.textContent = shown; empty.hidden = shown > 0;
    chips.forEach(function (ch) { ch.classList.toggle('on', ch.dataset.cat === cat); ch.setAttribute('aria-selected', ch.dataset.cat === cat); });
    var url = new URL(location.href); if (cat) url.searchParams.set('kat', cat); else url.searchParams.delete('kat');
    history.replaceState(null, '', url);
    document.getElementById('kat').value = cat;
  }
  chips.forEach(function (ch) { ch.addEventListener('click', function () { cat = ch.dataset.cat; apply(); }); });
  q.addEventListener('input', apply); sort.addEventListener('change', apply);
  if (cat) apply();
})();
</script>
</x-app-layout>
