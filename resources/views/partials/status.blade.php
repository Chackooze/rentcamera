@php
 $map = [
  'pending_payment'      => ['Menunggu pembayaran', 'warn'],
  'waiting_confirmation' => ['Menunggu konfirmasi', 'info'],
  'approved'             => ['Disetujui · siap diambil', 'ok'],
  'picked_up'            => ['Sedang dipinjam', 'dark'],
  'return_pending'       => ['Menunggu cek pengembalian', 'warn'],
  'returned'             => ['Selesai', 'neutral'],
  'cancelled'            => ['Dibatalkan', 'neutral'],
  'rejected'             => ['Ditolak', 'bad'],
 ];
 [$stText, $stClass] = $map[$st] ?? [ucfirst((string) $st), 'neutral'];
@endphp
<span class="st {{ $stClass }}">{{ $stText }}</span>
