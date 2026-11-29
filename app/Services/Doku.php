<?php
namespace App\Services;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{Http, Log};
use Illuminate\Support\Str;

class Doku {
    private static function base(): string {
        return config('doku.production') ? 'https://api.doku.com' : 'https://api-sandbox.doku.com';
    }

    public static function problem(): ?string {
        if (! trim((string) config('doku.client_id')) || ! trim((string) config('doku.secret_key')))
            return 'DOKU_CLIENT_ID dan DOKU_SECRET_KEY belum diisi di file .env (setelah diisi, bersihkan cache konfigurasi).';
        return null;
    }

    // Header autentikasi DOKU (Non-SNAP): Signature = HMACSHA256=base64(hmac_sha256(komponen, secret))
    private static function sign(string $target, ?string $body = null): array {
        $cid = trim((string) config('doku.client_id'));
        $rid = (string) Str::uuid();
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $c = "Client-Id:$cid\nRequest-Id:$rid\nRequest-Timestamp:$ts\nRequest-Target:$target";
        if ($body !== null) $c .= "\nDigest:" . base64_encode(hash('sha256', $body, true));
        return ['Client-Id' => $cid, 'Request-Id' => $rid, 'Request-Timestamp' => $ts,
            'Signature' => 'HMACSHA256=' . base64_encode(hash_hmac('sha256', $c, trim((string) config('doku.secret_key')), true))];
    }

    private static function err(array $j, $r): string {
        $m = data_get($j, 'error.message') ?: ($j['message'] ?? '');
        $m = is_array($m) ? implode(', ', array_map('strval', Arr::flatten($m))) : (string) $m;
        if ($m === '') $m = Str::limit(trim($r->body()), 200);
        return $m . ' (HTTP ' . $r->status() . ')';
    }

    public static function createCheckout(Order $o): array {
        $t = '/checkout/v1/payment';
        $p = [
            'order' => ['amount' => (int) $o->total, 'invoice_number' => $o->code, 'currency' => 'IDR',
                'callback_url' => route('orders.show', $o), 'auto_redirect' => true],
            'payment' => ['payment_due_date' => 30],
            'customer' => ['id' => (string) $o->user_id, 'name' => $o->customer_name ?: $o->user->name, 'email' => $o->user->email],
        ];
        if (str_starts_with(url('/'), 'https://')) $p['additional_info'] = ['override_notification_url' => url('/doku/notification')];
        $json = json_encode($p, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        try {
            $r = Http::timeout(25)->withHeaders(self::sign($t, $json))->acceptJson()->withBody($json, 'application/json')->post(self::base() . $t);
        } catch (\Throwable $e) {
            Log::error('DOKU checkout error: ' . $e->getMessage());
            return ['_error' => 'Tidak bisa terhubung ke DOKU: ' . Str::limit($e->getMessage(), 160)];
        }
        $j = $r->json() ?? [];
        if (! data_get($j, 'response.payment.url')) {
            Log::error('DOKU checkout gagal', ['http' => $r->status(), 'body' => $r->body()]);
            $j['_error'] = self::err($j, $r);
        }
        return $j;
    }

    public static function status(string $invoice): array {
        $t = '/orders/v1/status/' . $invoice;
        return Http::timeout(20)->withHeaders(self::sign($t))->acceptJson()->get(self::base() . $t)->json() ?? [];
    }

    // Verifikasi notifikasi dari DOKU (signature memakai body mentah)
    public static function verifyNotification(Request $r): bool {
        $cid = (string) $r->header('Client-Id');
        if (! hash_equals(trim((string) config('doku.client_id')), $cid)) return false;
        $rid = (string) $r->header('Request-Id');
        $ts = (string) $r->header('Request-Timestamp');
        $digest = base64_encode(hash('sha256', $r->getContent(), true));
        $c = "Client-Id:$cid\nRequest-Id:$rid\nRequest-Timestamp:$ts\nRequest-Target:/" . ltrim($r->path(), '/') . "\nDigest:$digest";
        $exp = 'HMACSHA256=' . base64_encode(hash_hmac('sha256', $c, trim((string) config('doku.secret_key')), true));
        return hash_equals($exp, (string) $r->header('Signature'));
    }

    // Tes kredensial: cek status invoice palsu; 401/403 berarti kredensial/mode ditolak
    public static function ping(): array {
        if ($p = self::problem()) return ['ok' => false, 'msg' => $p];
        $t = '/orders/v1/status/CEK-' . Str::random(8);
        $mode = config('doku.production') ? 'Production' : 'Sandbox';
        try { $r = Http::timeout(20)->withHeaders(self::sign($t))->acceptJson()->get(self::base() . $t); }
        catch (\Throwable $e) { return ['ok' => false, 'msg' => 'Tidak bisa terhubung ke DOKU: ' . Str::limit($e->getMessage(), 160)]; }
        $snippet = Str::limit(trim($r->body()), 120);
        return in_array($r->status(), [401, 403])
            ? ['ok' => false, 'msg' => "DOKU menolak kredensial (HTTP {$r->status()}, mode $mode). Periksa Client ID, Secret Key, dan mode. $snippet"]
            : ['ok' => true, 'msg' => "Kredensial diterima DOKU (mode $mode, HTTP {$r->status()})."];
    }
}
