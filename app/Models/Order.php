<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Order extends Model {
    const LABELS = [
        'pending_payment' => 'Menunggu pembayaran',
        'waiting_confirmation' => 'Menunggu konfirmasi',
        'approved' => 'Pesanan disetujui, sudah dapat diambil',
        'picked_up' => 'Sedang dipinjam',
        'return_pending' => 'Menunggu cek pengembalian',
        'rejected' => 'Pesanan ditolak',
        'returned' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    protected $fillable = ['user_id', 'code', 'start_date', 'end_date', 'total', 'status', 'qr_url', 'qr_string', 'midtrans_id', 'expires_at', 'paid_at', 'customer_name', 'customer_phone', 'cancelled_at',
        'pickup_photo', 'pickup_note', 'picked_up_at', 'return_photo', 'return_note', 'return_submitted_at', 'returned_at'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'expires_at' => 'datetime', 'paid_at' => 'datetime', 'cancelled_at' => 'datetime',
        'picked_up_at' => 'datetime', 'return_submitted_at' => 'datetime', 'returned_at' => 'datetime'];

    // Status yang dianggap sudah dibayar (dipakai untuk rekap pendapatan)
    const PAID = ['waiting_confirmation', 'approved', 'picked_up', 'return_pending', 'returned'];

    public function user() { return $this->belongsTo(User::class); }

    public function phoneLocal(): string { return $this->customer_phone ? '0' . substr($this->customer_phone, 2) : ''; }
    public function waUrl(): ?string { return $this->customer_phone ? 'https://wa.me/' . $this->customer_phone : null; }

    // Foto bukti ambil/kembali (disimpan privat, hanya penyewa & admin yang bisa melihat)
    public function photoUrl(string $type): ?string {
        $f = $type === 'pickup' ? $this->pickup_photo : $this->return_photo;
        return $f ? route('orders.photo', [$this, $type]) : null;
    }
    public function isLate(): bool { return $this->status === 'picked_up' && today()->gt($this->end_date); }

    // Pesanan belum dibayar yang sudah lewat batas waktu dibatalkan otomatis
    public static function expireStale(): void {
        static::where('status', 'pending_payment')->where('expires_at', '<', now()->subMinutes(2))
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);
    }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function label(): string { return self::LABELS[$this->status] ?? $this->status; }

    // Stok yang sedang "tertahan": sudah dibayar/disetujui, atau menunggu bayar dan belum kedaluwarsa
    public function scopeHolding(Builder $q) {
        return $q->where(fn ($q) => $q->whereIn('status', ['waiting_confirmation', 'approved', 'picked_up', 'return_pending'])
            ->orWhere(fn ($q) => $q->where('status', 'pending_payment')->where('expires_at', '>', now())));
    }

    // Terapkan status transaksi dari Midtrans (webhook atau cek status)
    public function syncFrom(array $d): void {
        $t = $d['transaction_status'] ?? null;
        if (in_array($t, ['settlement', 'capture'])) {
            $n = static::where('id', $this->id)->whereIn('status', ['pending_payment', 'cancelled'])
                ->update(['status' => 'waiting_confirmation', 'paid_at' => now()]);
            $this->refresh();
            if ($n) $this->notifyAdmin();
        } elseif (in_array($t, ['expire', 'cancel', 'deny'])) {
            static::where('id', $this->id)->where('status', 'pending_payment')->update(['status' => 'cancelled']);
            $this->refresh();
        }
    }

    // Terapkan status dari DOKU (Check Status API atau notifikasi)
    public function syncDoku(array $d): void {
        $t = data_get($d, 'transaction.status') ?? data_get($d, 'response.transaction.status');
        $o = data_get($d, 'order.status') ?? data_get($d, 'response.order.status');
        $this->syncFrom(['transaction_status' => $t === 'SUCCESS' ? 'settlement' : (($t === 'EXPIRED' || $o === 'ORDER_EXPIRED') ? 'expire' : null)]);
    }

    public function notifyAdmin(): void {
        $this->telegram("🔔 Pesanan baru sudah dibayar\nKode: {$this->code}\nPenyewa: {$this->user->name}\nTotal: Rp" . number_format($this->total, 0, ',', '.') .
            "\nTanggal: {$this->start_date->format('d M')} - {$this->end_date->format('d M Y')}\nSilakan konfirmasi di dashboard admin.");
    }

    public function telegram(string $text): void {
        $tok = config('midtrans.telegram_token'); $chat = config('midtrans.telegram_chat');
        if (! $tok || ! $chat) return;
        try { Http::post("https://api.telegram.org/bot{$tok}/sendMessage", ['chat_id' => $chat, 'text' => $text]); } catch (\Throwable) {}
    }
}
