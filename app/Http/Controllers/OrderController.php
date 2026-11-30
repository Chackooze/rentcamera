<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use App\Services\Doku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller {
    public function checkout(Request $r) {
        $c = CartController::summary();
        abort_if(! $c['lines'], 404);
        $r->merge(['customer_phone' => preg_replace('/[\s\-\.]/', '', (string) $r->input('customer_phone'))]);
        $v = $r->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
        ], ['customer_phone.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.']);
        $phone = '62' . preg_replace('/^(62|0)/', '', preg_replace('/\D+/', '', $v['customer_phone']));
        if ($p = Doku::problem()) return back()->withErrors(['doku' => $p]);
        if ($c['days'] > 30) return back()->withErrors(['d' => 'Maksimal sewa 30 hari.']);

        $order = DB::transaction(function () use ($c, $v, $phone) {
            Equipment::whereIn('id', collect($c['lines'])->pluck('eq.id'))->lockForUpdate()->get();
            foreach ($c['lines'] as $l)
                if ($l['eq']->availableBetween($c['s'], $c['e']) < $l['qty']) return null;
            $o = Order::create(['user_id' => auth()->id(), 'code' => 'FR-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'start_date' => $c['s'], 'end_date' => $c['e'], 'total' => $c['total'], 'expires_at' => now()->addMinutes(30),
                'customer_name' => $v['customer_name'], 'customer_phone' => $phone]);
            foreach ($c['lines'] as $l)
                $o->items()->create(['equipment_id' => $l['eq']->id, 'qty' => $l['qty'], 'price' => $l['eq']->price_per_day]);
            return $o;
        });
        if (! $order) return back()->withErrors(['stok' => 'Stok tidak cukup untuk tanggal tersebut. Kurangi jumlah atau ubah tanggal.']);

        $res = Doku::createCheckout($order);
        $url = data_get($res, 'response.payment.url');
        if (! $url) {
            $order->update(['status' => 'cancelled']);
            return back()->withErrors(['doku' => 'Gagal membuat pembayaran DOKU: ' . ($res['_error'] ?? 'tidak ada respons dari DOKU')]);
        }
        // qr_url menyimpan URL halaman bayar DOKU; midtrans_id menyimpan token DOKU (kolom lama dipakai ulang)
        $order->update(['qr_url' => $url, 'midtrans_id' => data_get($res, 'response.payment.token_id')]);
        session()->forget('cart');
        return redirect()->away($url);
    }

    private function authorizeOrder(Order $o): void {
        abort_unless($o->user_id === auth()->id() || auth()->user()->role === 'admin', 403);
    }

    public function show(Order $order) {
        $this->authorizeOrder($order);
        return view('orders.show', ['order' => $order->load('items.equipment')]);
    }

    public function status(Order $order) {
        $this->authorizeOrder($order);
        if ($order->status === 'pending_payment') {
            try { $order->syncDoku(Doku::status($order->code)); } catch (\Throwable) {}
        }
        return ['status' => $order->status, 'label' => $order->label()];
    }

    // Pembatalan oleh user: hanya untuk pesanan yang belum dibayar
    public function cancel(Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        if ($order->status === 'pending_payment') {
            try { $order->syncDoku(Doku::status($order->code)); } catch (\Throwable) {}   // pastikan belum dibayar
        }
        $n = Order::where('id', $order->id)->where('status', 'pending_payment')->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        return $n
            ? redirect()->route('dashboard', ['tab' => 'cancelled'])->with('ok', 'Pesanan dibatalkan.')
            : back()->withErrors(['cancel' => 'Pesanan sudah dibayar, jadi tidak bisa dibatalkan di sini. Hubungi admin untuk pembatalan dan pengembalian dana.']);
    }

    // ---------- Bukti foto pengambilan & pengembalian ----------
    private function proofInput(Request $r): array {
        return $r->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'note' => ['nullable', 'string', 'max:300'],
        ], [
            'photo.required' => 'Pilih atau ambil foto alat terlebih dahulu.',
            'photo.image' => 'File harus berupa foto (JPG, PNG, atau WebP).',
            'photo.mimes' => 'File harus berupa foto (JPG, PNG, atau WebP).',
            'photo.max' => 'Ukuran foto maksimal 8 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Coba lagi dengan foto yang lebih kecil.',
        ]);
    }

    public function pickup(Request $r, Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        if ($order->status !== 'approved') return back()->withErrors(['photo' => 'Pesanan ini tidak sedang menunggu pengambilan.']);
        if (today()->lt($order->start_date)) return back()->withErrors(['photo' => 'Alat baru bisa diambil mulai ' . $order->start_date->format('d/m/Y') . '.']);
        $v = $this->proofInput($r);
        $path = $r->file('photo')->store('proofs', 'local');
        $n = Order::where('id', $order->id)->where('status', 'approved')
            ->update(['status' => 'picked_up', 'pickup_photo' => $path, 'pickup_note' => $v['note'] ?? null, 'picked_up_at' => now()]);
        if (! $n) { Storage::disk('local')->delete($path); return back(); }
        return back()->with('ok', 'Bukti pengambilan terkirim. Selamat syuting!');
    }

    public function giveBack(Request $r, Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        if ($order->status !== 'picked_up') return back()->withErrors(['photo' => 'Pesanan ini tidak sedang dipinjam.']);
        $v = $this->proofInput($r);
        $old = $order->return_photo;
        $path = $r->file('photo')->store('proofs', 'local');
        $n = Order::where('id', $order->id)->where('status', 'picked_up')
            ->update(['status' => 'return_pending', 'return_photo' => $path, 'return_note' => $v['note'] ?? null, 'return_submitted_at' => now()]);
        if (! $n) { Storage::disk('local')->delete($path); return back(); }
        if ($old) Storage::disk('local')->delete($old);   // foto lama saat admin meminta foto ulang
        $order->refresh()->telegram("📦 Alat dikembalikan\nKode: {$order->code}\nPenyewa: " . ($order->customer_name ?: $order->user->name) . "\nCek foto pengembalian di dashboard admin.");
        return back()->with('ok', 'Bukti pengembalian terkirim. Admin akan mengecek alatnya.');
    }

    public function photo(Order $order, string $type) {
        $this->authorizeOrder($order);
        $f = match ($type) { 'pickup' => $order->pickup_photo, 'return' => $order->return_photo, default => null };
        abort_unless($f && Storage::disk('local')->exists($f), 404);
        return response()->file(Storage::disk('local')->path($f), ['Cache-Control' => 'private, max-age=3600']);
    }

    // Notifikasi pembayaran dari DOKU
    public function dokuNotify(Request $r) {
        abort_unless(Doku::verifyNotification($r), 403);
        $d = json_decode($r->getContent(), true) ?: [];
        $o = Order::where('code', (string) data_get($d, 'order.invoice_number'))->firstOrFail();
        abort_unless((int) round((float) data_get($d, 'order.amount')) === (int) $o->total, 422);
        $o->syncDoku($d);
        return response()->json(['ok' => true]);
    }
}
