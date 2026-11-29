<x-app-layout>
<div class="sec" style="padding:32px 20px 56px;max-width:760px">
 @if($errors->any())<div class="bg-red-100 p-3" style="margin-bottom:12px">{{ $errors->first() }}</div>@endif
 <span class="st st-{{ $order->status }}">{{ $order->label() }}</span>
 <h1 class="big" style="font-size:clamp(36px,6vw,72px)">{{ $order->code }}</h1>
 <p class="mono">{{ $order->start_date->format('d M Y') }} → {{ $order->end_date->format('d M Y') }}</p>
 @if($order->customer_name)<p class="mono" style="color:var(--mut)">{{ $order->customer_name }} · WhatsApp {{ $order->phoneLocal() }}</p>@endif

 @if($order->status==='pending_payment')
  <div class="cell" style="margin:20px 0">
   <b>Selesaikan pembayaran</b>
   <span class="mono">Berlaku <b id="cd">30:00</b> · Total Rp{{ number_format($order->total,0,',','.') }}</span>
   @if($order->qr_url)<a class="btn" href="{{ $order->qr_url }}">Bayar sekarang (DOKU) →</a>@endif
   <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="btn o">Batalkan pesanan</button></form>
   <span class="mono" style="color:var(--mut)">Pilih metode di halaman DOKU. Halaman ini otomatis berubah setelah pembayaran diterima.</span>
  </div>
 @elseif($order->status==='waiting_confirmation')
  <div class="cell" style="margin:20px 0"><b>Pembayaran diterima.</b><span class="mono">Menunggu konfirmasi admin. Halaman ini akan berubah otomatis.</span></div>
 @elseif($order->status==='approved')
  <div class="cell" style="margin:20px 0;border-color:#0a7a3d"><b style="color:#0a7a3d">✓ Pesanan disetujui, sudah dapat diambil.</b><span class="mono">Tunjukkan kode {{ $order->code }} saat pengambilan.</span></div>
 @elseif($order->status==='rejected')
  <div class="cell" style="margin:20px 0"><b>Pesanan ditolak admin.</b><span class="mono">Hubungi admin untuk pengembalian dana.</span></div>
 @endif

 <table>
  <tr><th>Peralatan</th><th>Qty</th><th>Harga/hari</th></tr>
  @foreach($order->items as $it)<tr><td>{{ $it->equipment->name }}</td><td>{{ $it->qty }}</td><td>Rp{{ number_format($it->price,0,',','.') }}</td></tr>@endforeach
 </table>
 <p class="price" style="margin-top:16px">Total Rp{{ number_format($order->total,0,',','.') }}</p>
 <a class="btn o" href="{{ route('dashboard') }}">← Dashboard</a>
</div>
<script>
const cur="{{ $order->status }}", fin=['approved','rejected','returned','cancelled'];
if(!fin.includes(cur)) setInterval(async()=>{try{const r=await fetch("{{ route('orders.status',$order) }}",{headers:{Accept:'application/json'}});const d=await r.json();if(d.status!==cur)location.reload()}catch(e){}},4000);
@if($order->status==='pending_payment')
const end=new Date("{{ $order->expires_at->toIso8601String() }}");
setInterval(()=>{const s=Math.max(0,Math.floor((end-new Date())/1000));document.getElementById('cd').textContent=String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0')},1000);
@endif
</script>
</x-app-layout>
