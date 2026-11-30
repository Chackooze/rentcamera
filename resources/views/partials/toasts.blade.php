<div class="toasts" aria-live="polite">
 @if(session('ok'))<div class="toast" role="status"><span>✓</span><span>{{ session('ok') }}</span><button type="button" aria-label="Tutup">×</button></div>@endif
 @if(session('status') === 'verification-link-sent')<div class="toast" role="status"><span>✓</span><span>Link verifikasi baru sudah dikirim.</span><button type="button" aria-label="Tutup">×</button></div>@endif
</div>
