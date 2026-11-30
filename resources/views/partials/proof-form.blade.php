{{-- Formulir upload foto bukti. Param: $action, $title, $desc, $button, $id --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="panel stack" style="margin-top:16px">@csrf
 <b style="font-size:18px">{{ $title }}</b>
 <p style="margin:0;color:var(--ink-2)">{{ $desc }}</p>
 <label class="upload" for="{{ $id }}">
  <input type="file" id="{{ $id }}" name="photo" accept="image/*" required data-compress data-preview="{{ $id }}-prev" data-hint="{{ $id }}-hint">
  <img id="{{ $id }}-prev" alt="Pratinjau foto" hidden>
  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
  <b>Ambil atau pilih foto</b>
  <span class="hint" id="{{ $id }}-hint">Pastikan semua alat terlihat jelas. JPG, PNG, atau WebP.</span>
 </label>
 <div class="field"><label for="{{ $id }}-note">Catatan kondisi (opsional)</label>
  <input type="text" id="{{ $id }}-note" name="note" maxlength="300" value="{{ old('note') }}" placeholder="Contoh: lensa ada goresan kecil di tutupnya"></div>
 <button class="btn lg">{{ $button }}</button>
</form>
