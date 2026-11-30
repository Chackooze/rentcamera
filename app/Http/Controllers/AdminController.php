<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use App\Services\Doku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller {
    private function rules(): array {
        return ['name' => 'required|max:100', 'category' => 'required|in:' . implode(',', Equipment::CATEGORIES),
            'stock' => 'required|integer|min:0', 'price_per_day' => 'required|integer|min:0', 'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'];
    }

    public function dashboard() {
        Order::expireStale();
        $paid = Order::PAID;
        $q = fn () => Order::whereIn('status', $paid);
        $income = [
            'total' => $q()->sum('total'),
            'today' => $q()->whereDate('paid_at', today())->sum('total'),
            'month' => $q()->whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('total'),
            'count' => $q()->count(),
        ];
        $rows = $q()->where('paid_at', '>=', now()->startOfMonth()->subMonths(5))->get(['paid_at', 'total']);
        $monthly = collect(range(5, 0))->map(function ($i) use ($rows) {
            $m = now()->startOfMonth()->subMonths($i);
            $g = $rows->filter(fn ($o) => $o->paid_at->format('Y-m') === $m->format('Y-m'));
            return ['label' => $m->format('M Y'), 'n' => $g->count(), 'sum' => $g->sum('total')];
        });
        return view('admin.dashboard', [
            'items' => Equipment::orderBy('category')->orderBy('name')->get()->each(fn ($i) => $i->free = $i->availableOn(today()->toDateString())),
            'orders' => Order::with('user', 'items.equipment')->whereIn('status', array_merge(Order::PAID, ['rejected']))->latest('paid_at')->take(50)->get(),
            'waiting' => Order::where('status', 'waiting_confirmation')->count(),
            'returning' => Order::where('status', 'return_pending')->count(),
            'income' => $income, 'monthly' => $monthly,
        ]);
    }
    public function midtransCheck() { return back()->with('mt', Doku::ping()); }
    public function create() { return view('admin.form', ['item' => new Equipment]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules());
        $d['image'] = $r->hasFile('image') ? $r->file('image')->store('equipment', 'public') : null;
        Equipment::create($d);
        return redirect()->route('admin.dashboard');
    }
    public function edit(Equipment $equipment) { return view('admin.form', ['item' => $equipment]); }
    public function update(Request $r, Equipment $equipment) {
        $d = $r->validate($this->rules());
        unset($d['image']);
        if ($r->hasFile('image')) {
            if ($equipment->image) Storage::disk('public')->delete($equipment->image);
            $d['image'] = $r->file('image')->store('equipment', 'public');
        } elseif ($r->boolean('remove_image')) {
            if ($equipment->image) Storage::disk('public')->delete($equipment->image);
            $d['image'] = null;
        }
        $equipment->update($d);
        return redirect()->route('admin.dashboard');
    }

    public function destroy(Equipment $equipment) {
        if ($equipment->orderItems()->exists())
            return back()->withErrors(['x' => 'Alat ini punya riwayat pesanan, tidak bisa dihapus. Ubah stoknya menjadi 0 sebagai gantinya.']);
        if ($equipment->image) Storage::disk('public')->delete($equipment->image);
        $equipment->delete(); return back();
    }

    public function status(Request $r, Order $order) {
        $new = $r->validate(['status' => 'required|in:approved,rejected,returned,picked_up'])['status'];
        // Alur: dibayar → disetujui → (penyewa upload foto ambil) → dipinjam → (penyewa upload foto kembali) → dicek admin → selesai
        $ok = ['waiting_confirmation' => ['approved', 'rejected'], 'return_pending' => ['returned', 'picked_up']];
        abort_unless(in_array($new, $ok[$order->status] ?? []), 422);
        $order->update(['status' => $new] + ($new === 'returned' ? ['returned_at' => now()] : []));
        $msg = ['approved' => 'Pesanan disetujui.', 'rejected' => 'Pesanan ditolak.', 'returned' => 'Pesanan selesai, alat sudah kembali.',
            'picked_up' => 'Penyewa diminta mengirim ulang foto pengembalian.'][$new];
        return back()->with('ok', $msg);
    }
}
