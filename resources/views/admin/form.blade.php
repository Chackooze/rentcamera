<x-app-layout>
<x-slot name="title">{{ $item->exists ? 'Ubah alat' : 'Tambah alat' }}</x-slot>
@php $labels = ['kamera' => 'Kamera', 'lensa' => 'Lensa', 'lighting' => 'Lighting', 'tripod' => 'Tripod', 'grip' => 'Grip']; @endphp
<div class="wrap ph">
 <a class="link" href="{{ route('admin.dashboard') }}">← Dashboard admin</a>
 <h1 style="margin-top:16px">{{ $item->exists ? 'Ubah alat' : 'Tambah alat' }}</h1>
 <p>Isi data dengan jelas. Nama, foto, dan deskripsi akan tampil di katalog penyewa.</p>
</div>
<div class="wrap" style="max-width:720px;padding-bottom:64px">
 <form method="POST" enctype="multipart/form-data" class="panel stack" style="gap:18px"
  action="{{ $item->exists ? route('admin.equipment.update', $item) : route('admin.equipment.store') }}">
  @csrf @if($item->exists) @method('PUT') @endif
  @if($errors->any())<div class="alert bad">{{ $errors->first() }}</div>@endif

  <div class="field"><label for="name">Nama alat</label>
   <input id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="100" placeholder="Contoh: Sony A7 III"></div>
  <div class="field"><label for="category">Kategori</label>
   <select id="category" name="category">
    @foreach(\App\Models\Equipment::CATEGORIES as $c)<option value="{{ $c }}" @selected(old('category', $item->category) == $c)>{{ $labels[$c] ?? ucfirst($c) }}</option>@endforeach
   </select></div>
  <div class="row" style="flex-wrap:nowrap">
   <div class="field" style="flex:1"><label for="stock">Jumlah unit</label>
    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $item->stock) }}" required></div>
   <div class="field" style="flex:1"><label for="price">Harga sewa per hari (Rp)</label>
    <input type="number" id="price" name="price_per_day" min="0" step="1000" value="{{ old('price_per_day', $item->price_per_day) }}" required></div>
  </div>
  <div class="field"><label for="desc">Deskripsi singkat</label>
   <textarea id="desc" name="description" placeholder="Contoh: Mirrorless full-frame 24MP, video 4K, cocok untuk event.">{{ old('description', $item->description) }}</textarea>
   <p class="hint">Satu sampai dua kalimat sudah cukup.</p></div>
  <div class="field"><label for="image">Foto alat</label>
   @if($item->imageUrl())
    <div class="row"><img src="{{ $item->imageUrl() }}" alt="" style="width:120px;height:90px;object-fit:cover;border-radius:10px">
     <label class="check"><input type="checkbox" name="remove_image" value="1"> Hapus foto ini</label></div>
   @endif
   <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp">
   <p class="hint">JPG, PNG, atau WebP, maksimal 2 MB. Foto dengan latar polos terlihat paling rapi.</p></div>
  <div class="row">
   <button class="btn lg">Simpan</button>
   <a class="btn lg ghost" href="{{ route('admin.dashboard') }}">Batal</a>
  </div>
 </form>
</div>
</x-app-layout>
