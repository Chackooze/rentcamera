<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Support\Facades\{Http, Log};
use Illuminate\Support\Str;

class Midtrans {
    private static function base(): string {
        return config('midtrans.production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }
    private static function http() { return Http::timeout(20)->withBasicAuth((string) config('midtrans.server_key'), '')->acceptJson(); }

    // Pesan masalah konfigurasi, atau null jika konfigurasi tampak benar
    public static function problem(): ?string {
        $k = trim((string) config('midtrans.server_key'));
        if ($k === '') return 'MIDTRANS_SERVER_KEY belum diisi di file .env (setelah diisi, jalankan php artisan config:clear).';
        if (str_contains($k, 'client')) return 'Yang diisi adalah Client Key. Isi Server Key (formatnya Mid-server-... untuk Production).';
        if (! str_contains($k, '-server-')) return 'Format key tidak dikenali. Server Key diawali Mid-server- (Production) atau SB-Mid-server- (Sandbox).';
        if (config('midtrans.production') && str_starts_with($k, 'SB-')) return 'Key yang diisi adalah key Sandbox, padahal mode Production aktif. Isi Server Key Production (diawali Mid-server-).';
        if (! config('midtrans.production') && ! str_starts_with($k, 'SB-')) return 'MIDTRANS_IS_PRODUCTION=false tetapi key bukan key Sandbox (SB-Mid-server-).';
        return null;
    }

    public static function masked(): string {
        $k = trim((string) config('midtrans.server_key'));
        return substr($k, 0, 14) . '... (' . strlen($k) . ' karakter)';
    }

    // URL notifikasi hanya dikirim jika publik dan valid (bukan .test/localhost/placeholder)
    private static function notifyUrl(): ?string {
        $u = trim((string) config('midtrans.notify_url'));
        if (! str_starts_with($u, 'https://') || preg_match('/\.test|\.local|localhost|127\.0\.0\.1|domain-publik/i', $u)) return null;
        return $u;
    }

    public static function chargeQris(Order $o): array {
        $h = self::notifyUrl() ? ['X-Override-Notification' => self::notifyUrl()] : [];
        try {
            $r = self::http()->withHeaders($h)->post(self::base() . '/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => ['order_id' => $o->code, 'gross_amount' => (int) $o->total],
                'qris' => ['acquirer' => 'gopay'],
                'custom_expiry' => ['expiry_duration' => 15, 'unit' => 'minute'],
                'customer_details' => ['first_name' => $o->user->name, 'email' => $o->user->email],
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans charge error: ' . $e->getMessage());
            return ['status_message' => 'Tidak bisa terhubung ke Midtrans: ' . Str::limit($e->getMessage(), 160)];
        }
        $j = $r->json() ?? [];
        if (! isset($j['actions'])) {
            Log::error('Midtrans charge gagal', ['http' => $r->status(), 'body' => $r->body()]);
            $msg = ($j['status_message'] ?? 'Respons tidak dikenali') . ' (HTTP ' . $r->status() . ', kode ' . ($j['status_code'] ?? '-') . ')';
            if ($r->status() === 401 || ($j['status_code'] ?? '') === '401')
                $msg = 'Midtrans menolak Server Key (401). Key terbaca: ' . self::masked() . '. Pastikan itu Server Key Production dari akun merchant yang sudah aktif, dan dashboard berada di environment Production.';
            elseif (empty($j)) $msg .= ' Isi respons: ' . Str::limit(trim($r->body()), 200);
            if (! empty($j['validation_messages'])) $msg .= ': ' . implode('; ', (array) $j['validation_messages']);
            $j['status_message'] = $msg;
        }
        return $j;
    }

    public static function status(string $code): array {
        return self::http()->get(self::base() . "/v2/{$code}/status")->json() ?? [];
    }

    // Tes koneksi + validitas Server Key (order palsu: 404 = key valid, 401 = key ditolak)
    public static function ping(): array {
        if ($p = self::problem()) return ['ok' => false, 'msg' => $p];
        try { $r = self::http()->get(self::base() . '/v2/CEK-' . Str::random(8) . '/status'); }
        catch (\Throwable $e) { return ['ok' => false, 'msg' => 'Tidak bisa terhubung ke Midtrans: ' . Str::limit($e->getMessage(), 160)]; }
        $code = (string) data_get($r->json(), 'status_code', $r->status());
        $mode = config('midtrans.production') ? 'Production' : 'Sandbox';
        return match (true) {
            $code === '404' => ['ok' => true, 'msg' => "Terhubung ke Midtrans ($mode), Server Key valid."],
            $code === '401' => ['ok' => false, 'msg' => "Server Key ditolak Midtrans (401). Key terbaca: " . self::masked() . ". Periksa key dan mode ($mode)."],
            default => ['ok' => false, 'msg' => "Respons tak terduga (HTTP {$r->status()}): " . Str::limit($r->body(), 150)],
        };
    }
}
