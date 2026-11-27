<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use App\Services\Doku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller {
    public function checkout() {
        $c = CartController::summary();
        abort_if(! $c['lines'], 404);
        if ($p = Doku::problem()) return back()->withErrors(['doku' => $p]);
        if ($c['days'] > 30) return back()->withErrors(['d' => 'Maksimal sewa 30 hari.']);

        $order = DB::transaction(function () use ($c) {
            Equipment::whereIn('id', collect($c['lines'])->pluck('eq.id'))->lockForUpdate()->get();
            foreach ($c['lines'] as $l)
                if ($l['eq']->availableBetween($c['s'], $c['e']) < $l['qty']) return null;
            $o = Order::create(['user_id' => auth()->id(), 'code' => 'FR-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'start_date' => $c['s'], 'end_date' => $c['e'], 'total' => $c['total'], 'expires_at' => now()->addMinutes(30)]);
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
