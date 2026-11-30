<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Mono&display=swap" rel="stylesheet">
<style>
:root{
 --ink:#111113;--ink-2:#3a3a3d;--mut:#6e6e73;--line:#e8e8eb;--soft:#f5f5f7;--bg:#fff;--accent:#e5342b;
 --ok:#0b7a3e;--ok-bg:#e4f5ea;--warn:#7a5500;--warn-bg:#fff3cd;--bad:#b3261e;--bad-bg:#fde6e4;--info:#1a4fb8;--info-bg:#e8effd;
 --r:16px;--shadow:0 1px 2px rgba(0,0,0,.04),0 10px 30px rgba(0,0,0,.07);--ease:cubic-bezier(.2,.7,.2,1)
}
@view-transition{navigation:auto}
::view-transition-old(root),::view-transition-new(root){animation-duration:.22s}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
*,*::before,*::after{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.55 'Inter',system-ui,-apple-system,sans-serif;-webkit-font-smoothing:antialiased}
img{max-width:100%}
a{color:inherit}
h1,h2,h3{margin:0;font-weight:700}
img.inline,.thumb{display:inline-block}
:focus-visible{outline:2px solid var(--ink);outline-offset:3px;border-radius:6px}
[hidden]{display:none!important}
.mono{font-family:'Space Mono',ui-monospace,monospace;font-size:12px;letter-spacing:.04em;text-transform:uppercase}
.muted{color:var(--mut)}
.wrap{max-width:1180px;margin:0 auto;padding:0 24px}
.stack{display:flex;flex-direction:column;gap:12px}
.row{display:flex;gap:12px;align-items:center;flex-wrap:wrap}

/* ---------- Navigasi ---------- */
.tb{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.86);-webkit-backdrop-filter:saturate(1.4) blur(12px);backdrop-filter:saturate(1.4) blur(12px);border-bottom:1px solid transparent;transition:border-color .2s,box-shadow .2s}
.tb.scrolled{border-color:var(--line)}
.tb-in{display:flex;align-items:center;gap:20px;height:64px}
.logo{font-weight:800;font-size:20px;letter-spacing:-.03em;text-decoration:none;display:flex;align-items:center;gap:8px}
.logo i{width:10px;height:10px;border-radius:50%;background:var(--accent);display:inline-block}
.nav{display:flex;gap:4px;margin:0 auto;overflow-x:auto;scrollbar-width:none}
.nav::-webkit-scrollbar{display:none}
.nav a{padding:8px 14px;border-radius:999px;text-decoration:none;font-size:14px;font-weight:500;color:var(--ink-2);white-space:nowrap;transition:background .15s,color .15s}
.nav a:hover{background:var(--soft)}
.nav a.on{background:var(--ink);color:#fff}
.tb-right{display:flex;gap:8px;align-items:center}
.clock{font-family:'Space Mono',monospace;font-size:12px;color:var(--mut)}

/* ---------- Tombol & form ---------- */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:46px;padding:0 20px;border-radius:12px;border:1px solid var(--ink);background:var(--ink);color:#fff;font:600 14px/1 'Inter',sans-serif;text-decoration:none;cursor:pointer;white-space:nowrap;transition:transform .15s var(--ease),background .15s,box-shadow .2s,border-color .15s,opacity .15s}
.btn:hover{box-shadow:0 8px 20px rgba(0,0,0,.16);transform:translateY(-1px)}
.btn:active{transform:scale(.98);box-shadow:none}
.btn.ghost{background:#fff;color:var(--ink);border-color:var(--line)}
.btn.ghost:hover{border-color:var(--ink);box-shadow:none}
.btn.danger{background:#fff;color:var(--bad);border-color:#f1c8c4}
.btn.danger:hover{background:var(--bad-bg);box-shadow:none}
.btn.sm{height:38px;padding:0 14px;font-size:13px;border-radius:10px}
.btn.lg{height:54px;padding:0 26px;font-size:15px;border-radius:14px}
.btn.block{width:100%}
.btn[disabled],.btn.is-loading{opacity:.6;pointer-events:none}
.btn.is-loading::after{content:"";width:14px;height:14px;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.link{background:none;border:0;padding:0;color:var(--ink);text-decoration:underline;text-underline-offset:3px;cursor:pointer;font:inherit;font-size:14px}
.field{display:flex;flex-direction:column;gap:6px;min-width:0}
.field>label{font-size:13px;font-weight:600}
.field input,.field select,.field textarea,.input{width:100%;min-width:0;height:46px;padding:0 14px;border:1px solid var(--line);border-radius:12px;background:#fff;font:15px 'Inter',sans-serif;color:var(--ink);box-shadow:none;transition:border-color .15s,box-shadow .15s}
.field select{padding-right:40px}
.field textarea{height:auto;min-height:110px;padding:12px 14px;resize:vertical}
.field input[type=file]{height:auto;padding:10px}
.field input:focus,.field select:focus,.field textarea:focus,.input:focus{outline:none;border-color:var(--ink);box-shadow:0 0 0 4px rgba(17,17,19,.08)}
.hint{font-size:13px;color:var(--mut);margin:0}
.check{display:flex;gap:8px;align-items:center;font-size:14px}

/* ---------- Pesan ---------- */
.alert{padding:14px 16px;border-radius:12px;font-size:14px;line-height:1.5}
.alert.ok{background:var(--ok-bg);color:var(--ok)}
.alert.warn{background:var(--warn-bg);color:var(--warn)}
.alert.bad{background:var(--bad-bg);color:var(--bad)}
.alert.info{background:var(--info-bg);color:var(--info)}
.toasts{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:60;display:flex;flex-direction:column;gap:8px;width:min(92vw,440px)}
.toast{background:var(--ink);color:#fff;padding:14px 16px;border-radius:14px;box-shadow:0 12px 30px rgba(0,0,0,.25);display:flex;gap:12px;align-items:flex-start;font-size:14px;animation:toastIn .35s var(--ease) both}
.toast.bad{background:var(--bad)}
.toast button{margin-left:auto;background:none;border:0;color:inherit;opacity:.7;cursor:pointer;font-size:18px;line-height:1}
.toast.hide{animation:toastOut .3s var(--ease) forwards}
@keyframes toastIn{from{opacity:0;transform:translateY(14px)}}
@keyframes toastOut{to{opacity:0;transform:translateY(14px)}}

/* ---------- Status ---------- */
.st{display:inline-flex;align-items:center;gap:6px;height:26px;padding:0 10px;border-radius:999px;font:600 12px/1 'Inter',sans-serif;width:max-content;max-width:100%;white-space:nowrap}
.st::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.st.ok{background:var(--ok-bg);color:var(--ok)}.st.warn{background:var(--warn-bg);color:var(--warn)}
.st.bad{background:var(--bad-bg);color:var(--bad)}.st.info{background:var(--info-bg);color:var(--info)}
.st.neutral{background:var(--soft);color:var(--mut)}
.st.dark{background:var(--ink);color:#fff}

/* ---------- Bukti foto ---------- */
.proofs{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-top:10px}
.proof{border:1px solid var(--line);border-radius:var(--r);overflow:hidden;background:#fff;display:flex;flex-direction:column}
.proof a{display:block;aspect-ratio:4/3;background:var(--soft)}
.proof img{width:100%;height:100%;object-fit:cover;display:block;transition:opacity .2s}
.proof a:hover img{opacity:.9}
.proof div{padding:12px 14px;font-size:14px;display:flex;flex-direction:column;gap:4px}
.proof.empty-proof a{display:grid;place-items:center;color:var(--mut);font-size:14px;text-decoration:none}
.upload{position:relative;border:1.5px dashed #cfcfd4;border-radius:14px;padding:18px;display:flex;flex-direction:column;align-items:center;gap:10px;text-align:center;cursor:pointer;background:#fafafb;transition:border-color .15s,background .15s}
.upload:hover{border-color:var(--ink);background:#fff}
.upload input{position:absolute;width:1px;height:1px;opacity:0}
.upload img{max-height:260px;max-width:100%;border-radius:10px;object-fit:contain}
.upload b{font-size:15px}
.mini{width:48px;height:36px;border-radius:6px;object-fit:cover;display:inline-block;vertical-align:middle;border:1px solid var(--line)}

/* ---------- Hero & landing ---------- */
.hero{position:relative;display:grid;place-items:center;min-height:min(62vh,560px);overflow:hidden;padding:24px 0}
.hero-img{width:min(420px,68vw);position:relative;z-index:1;animation:float 7s ease-in-out infinite}
.hero-img img{width:100%;height:auto;display:block;mix-blend-mode:multiply}
.mega{position:absolute;z-index:2;margin:0;font-weight:700;letter-spacing:-.055em;line-height:.9;font-size:clamp(56px,13vw,200px);color:#5d5d61;white-space:nowrap;pointer-events:none;animation:rise .9s var(--ease) both}
@keyframes float{50%{transform:translateY(-12px)}}
@keyframes rise{from{opacity:0;transform:translateY(24px)}}
.hero-copy{text-align:center;max-width:640px;margin:0 auto;padding:0 24px 56px}
.hero-copy p{font-size:clamp(17px,2vw,20px);color:var(--ink-2);margin:0 0 24px}
.mq{overflow:hidden;border-block:1px solid var(--line);white-space:nowrap;padding:14px 0}
.mq span{display:inline-block;font-family:'Space Mono',monospace;font-size:13px;animation:mq 45s linear infinite}
@keyframes mq{to{transform:translateX(-50%)}}
.sec{padding:80px 0}
.sec-head{margin-bottom:32px}
.h2{font-size:clamp(30px,4.2vw,48px);letter-spacing:-.04em;line-height:1.05;font-weight:700;margin:8px 0 12px}
.lead{font-size:18px;color:var(--ink-2);max-width:620px;margin:0}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;counter-reset:s}
.step{padding:24px;border:1px solid var(--line);border-radius:var(--r);background:#fff}
.step h3{font-weight:650;font-size:18px;margin:16px 0 6px;letter-spacing:-.01em}
.step p{margin:0;color:var(--mut);font-size:15px}
.num{width:34px;height:34px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font:700 14px 'Inter'}
.cats{display:grid;grid-template-columns:repeat(5,1fr);gap:16px}
.cat{display:flex;flex-direction:column;gap:6px;padding:20px;border:1px solid var(--line);border-radius:var(--r);text-decoration:none;background:#fff;transition:transform .25s var(--ease),box-shadow .25s,border-color .25s}
.cat:hover{transform:translateY(-4px);box-shadow:var(--shadow);border-color:transparent}
.cat .ic{height:96px;display:grid;place-items:center;background:var(--soft);border-radius:12px;margin-bottom:10px}
.cat .ic img{mix-blend-mode:multiply}
.cat b{font-size:17px}
.faq{display:grid;gap:10px;max-width:760px}
.faq details{border:1px solid var(--line);border-radius:14px;padding:0 18px;background:#fff}
.faq summary{cursor:pointer;list-style:none;padding:18px 0;font-weight:600;display:flex;justify-content:space-between;gap:12px}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";font-weight:400;font-size:20px;line-height:1;transition:transform .2s}
.faq details[open] summary::after{transform:rotate(45deg)}
.faq details p{margin:0 0 18px;color:var(--ink-2)}
.cta{border-radius:24px;background:var(--ink);color:#fff;padding:48px;display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap}
.cta .h2{color:#fff;margin:0}
.cta .btn{background:#fff;color:var(--ink);border-color:#fff}
.foot{border-top:1px solid var(--line);padding:28px 0;margin-top:40px;font-size:14px;color:var(--mut)}
.foot .wrap{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}

/* ---------- Judul halaman ---------- */
.ph{padding-top:44px;padding-bottom:24px}
.ph h1{font-size:clamp(40px,7vw,84px);letter-spacing:-.05em;line-height:.95;margin:8px 0 12px;color:#5d5d61;font-weight:700}
.ph p{margin:0;font-size:17px;color:var(--ink-2);max-width:640px}

/* ---------- Katalog ---------- */
.toolbar{position:sticky;top:64px;z-index:20;background:rgba(255,255,255,.92);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--line);padding:14px 0}
.toolbar-in{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;justify-content:space-between}
.dates{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
.dates .field{width:165px}
.tools{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
.search{position:relative;width:260px}
.search input{padding-left:40px}
.search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);pointer-events:none}
.chips{display:flex;gap:8px;overflow-x:auto;padding:18px 0 6px;scrollbar-width:none}
.chips::-webkit-scrollbar{display:none}
.chip{flex:none;height:38px;padding:0 16px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);font:500 14px 'Inter',sans-serif;cursor:pointer;transition:background .15s,color .15s,border-color .15s}
.chip:hover{border-color:var(--ink)}
.chip small{color:var(--mut);margin-left:6px;font-size:12px}
.chip.on{background:var(--ink);color:#fff;border-color:var(--ink)}
.chip.on small{color:#b9b9bd}
.resbar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 0 18px;flex-wrap:wrap}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px}
.card{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:var(--r);background:#fff;overflow:hidden;transition:transform .25s var(--ease),box-shadow .25s,border-color .25s}
.card:hover{transform:translateY(-4px);box-shadow:var(--shadow);border-color:transparent}
.card-media{position:relative;aspect-ratio:4/3;background:var(--soft);display:grid;place-items:center;overflow:hidden}
.card-media .photo{width:100%;height:100%;object-fit:cover;transition:transform .45s var(--ease)}
.card:hover .card-media .photo{transform:scale(1.05)}
.card-media .ico{transition:transform .35s var(--ease)}
.card:hover .card-media .ico{transform:scale(1.08) rotate(-3deg)}
.card-media .ico img{mix-blend-mode:multiply}
.tag{position:absolute;top:12px;left:12px;background:rgba(255,255,255,.92);border-radius:999px;padding:5px 10px;font:600 11px 'Inter';letter-spacing:.03em;text-transform:uppercase}
.tag.out{left:auto;right:12px;background:var(--ink);color:#fff}
.card-body{padding:16px 16px 18px;display:flex;flex-direction:column;gap:8px;flex:1}
.card-title{font-weight:650;font-size:17px;line-height:1.3;margin:0}
.clamp{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:14px;color:var(--mut);margin:0;min-height:42px}
.price{font-size:20px;font-weight:700;letter-spacing:-.02em}
.price small{font-size:13px;font-weight:500;color:var(--mut);letter-spacing:0}
.avail{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--ink-2)}
.dot{width:8px;height:8px;border-radius:50%;background:var(--ok);flex:none}
.dot.low{background:#d99a00}.dot.out{background:var(--bad)}
.card-actions{display:flex;gap:8px;margin-top:auto;padding-top:10px;align-items:center}
.card-actions form{display:flex;gap:8px;flex:1}
.card-actions .btn{flex:1}
.qty{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:10px;height:38px;flex:none;background:#fff}
.qty button{width:32px;height:100%;border:0;background:none;cursor:pointer;font-size:17px;color:var(--ink)}
.qty button:hover{background:var(--soft)}
.qty input{width:34px;height:100%;border:0;padding:0;text-align:center;font:600 14px 'Inter';box-shadow:none;-moz-appearance:textfield;appearance:textfield;background:transparent}
.qty input:focus{outline:none;box-shadow:none}
.qty input::-webkit-inner-spin-button,.qty input::-webkit-outer-spin-button{-webkit-appearance:none;margin:0}
.empty{border:1px dashed var(--line);border-radius:var(--r);padding:48px 24px;text-align:center;color:var(--mut)}
.empty b{display:block;color:var(--ink);font-size:18px;margin-bottom:6px}

/* ---------- Panel, tabel, KPI ---------- */
.panel{border:1px solid var(--line);border-radius:var(--r);background:#fff;padding:24px}
.table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:var(--r)}
.table{width:100%;border-collapse:collapse;font-size:14px;min-width:640px}
.table th{text-align:left;font:600 12px 'Inter';color:var(--mut);text-transform:uppercase;letter-spacing:.04em;padding:12px 16px;border-bottom:1px solid var(--line);background:#fafafb;white-space:nowrap}
.table td{padding:14px 16px;border-bottom:1px solid var(--line);vertical-align:top}
.table tr:last-child td{border-bottom:0}
.table .st{white-space:normal;height:auto;min-height:26px;padding:4px 10px;line-height:1.3}
.table th,.table td{padding-left:12px;padding-right:12px}
.table tr{transition:background .15s}
.table tbody tr:hover{background:#fafafb}
.thumb{width:40px;height:40px;border-radius:8px;object-fit:cover;background:var(--soft);vertical-align:middle;margin-right:10px}
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kpi{border:1px solid var(--line);border-radius:var(--r);padding:20px;display:flex;flex-direction:column;gap:10px}
.kpi b{font-size:clamp(22px,2.4vw,30px);letter-spacing:-.03em;line-height:1.1}
.sub{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin:40px 0 14px;flex-wrap:wrap}
.sub h2{font-weight:700;font-size:22px;letter-spacing:-.02em}

/* ---------- Pesanan ---------- */
.tabs{display:flex;gap:4px;overflow-x:auto;padding:4px;background:var(--soft);border-radius:14px;width:max-content;max-width:100%;scrollbar-width:none}
.tab{padding:9px 14px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:500;color:var(--ink-2);white-space:nowrap;transition:background .15s,box-shadow .15s}
.tab:hover{background:rgba(255,255,255,.6)}
.tab.on{background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.1);color:var(--ink)}
.tab small{color:var(--mut);margin-left:6px}
.orders{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px;margin-top:20px}
.order{border:1px solid var(--line);border-radius:var(--r);padding:20px;display:flex;flex-direction:column;gap:10px;background:#fff;transition:box-shadow .25s,border-color .25s}
.order:hover{box-shadow:var(--shadow);border-color:transparent}
.order-top{display:flex;justify-content:space-between;align-items:center;gap:8px}
.order .note{font-size:14px;color:var(--ink-2);margin:0}
.order-actions{display:flex;gap:8px;margin-top:auto;padding-top:6px;flex-wrap:wrap}
.progress{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin:24px 0;padding:0}
.progress li{list-style:none;display:flex;flex-direction:column;gap:8px;font-size:13px;color:var(--mut)}
.progress li i{height:4px;border-radius:4px;background:var(--line);display:block}
.progress li.done{color:var(--ink)}.progress li.done i{background:var(--ink)}
.progress li.now{color:var(--ink);font-weight:600}.progress li.now i{background:linear-gradient(90deg,var(--ink) 50%,var(--line) 50%)}
.items{list-style:none;margin:0;padding:0}
.items li{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);font-size:15px}
.items li:last-child{border-bottom:0}

/* ---------- Keranjang ---------- */
.cart{display:grid;grid-template-columns:minmax(0,1fr) 390px;gap:32px;align-items:start}
.cart>*{min-width:0}
.summary{position:sticky;top:88px;display:flex;flex-direction:column;gap:16px}
.line{display:grid;grid-template-columns:80px 1fr auto;gap:16px;align-items:center;padding:18px 0;border-bottom:1px solid var(--line)}
.line:first-child{padding-top:0}
.line-media{width:80px;height:80px;border-radius:12px;background:var(--soft);display:grid;place-items:center;overflow:hidden}
.line-media .photo{width:100%;height:100%;object-fit:cover}
.line-media img{mix-blend-mode:multiply}
.line h3{font-weight:650;font-size:16px;margin:2px 0 4px}
.line-right{display:flex;flex-direction:column;align-items:flex-end;gap:8px}
.total{display:flex;justify-content:space-between;align-items:baseline;border-top:1px solid var(--line);padding-top:16px}
.total b{font-size:28px;letter-spacing:-.03em}
.flow{display:flex;gap:8px;align-items:center;font-size:13px;color:var(--mut);flex-wrap:wrap}
.flow span.on{color:var(--ink);font-weight:600}

/* ---------- Kalender ---------- */
.cal{display:grid;grid-template-columns:repeat(7,1fr);gap:8px}
.cal .wd{font:600 12px 'Inter';color:var(--mut);text-transform:uppercase;text-align:center;padding:4px 0}
.day{border-radius:12px;padding:10px;min-height:78px;display:flex;flex-direction:column;justify-content:space-between;background:var(--ok-bg);color:var(--ok)}
.day.low{background:var(--warn-bg);color:var(--warn)}
.day.out{background:var(--bad-bg);color:var(--bad)}
.day.blank{background:none}
.day span{font-size:12px}
.day b{font-size:18px;color:var(--ink)}
.legend{display:flex;gap:16px;flex-wrap:wrap;font-size:13px;color:var(--mut);margin:16px 0}
.legend i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px;vertical-align:-1px}

/* ---------- Masuk ---------- */
.auth{display:grid;grid-template-columns:1.1fr 1fr;min-height:calc(100vh - 64px)}
.auth-art{background:var(--soft);display:flex;flex-direction:column;justify-content:space-between;padding:56px;overflow:hidden;gap:24px}
.auth-art h1{font-size:clamp(48px,7vw,104px);letter-spacing:-.055em;line-height:.92;color:#5d5d61;font-weight:700;margin:12px 0}
.auth-art img{width:min(300px,60%);mix-blend-mode:multiply;align-self:flex-end;animation:float 7s ease-in-out infinite}
.auth-box{display:flex;flex-direction:column;justify-content:center;gap:16px;padding:56px;max-width:480px;width:100%;margin:0 auto}
.auth-box h2{font-weight:700;font-size:32px;letter-spacing:-.03em}

/* ---------- Tombol keranjang melayang ---------- */
.fab{position:fixed;right:max(20px,env(safe-area-inset-right));bottom:max(20px,env(safe-area-inset-bottom));width:58px;height:58px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;box-shadow:0 10px 28px rgba(0,0,0,.28);z-index:50;transition:transform .2s var(--ease)}
.fab:hover{transform:translateY(-3px) scale(1.05)}
.fab-n{position:absolute;top:-3px;right:-3px;min-width:21px;height:21px;padding:0 5px;border-radius:11px;background:var(--accent);color:#fff;font:700 11px/21px 'Inter';text-align:center;border:2px solid #fff}
.fab.bump{animation:bump .5s var(--ease)}
@keyframes bump{40%{transform:scale(1.18)}}

/* ---------- Animasi muncul ---------- */
.js .reveal{opacity:0;transform:translateY(14px);transition:opacity .6s var(--ease),transform .6s var(--ease)}
.js .reveal.in{opacity:1;transform:none}

/* ---------- Layar kecil ---------- */
@media (max-width:980px){.cats{grid-template-columns:repeat(3,1fr)}.steps{grid-template-columns:repeat(2,1fr)}.kpis{grid-template-columns:repeat(2,1fr)}.cart{grid-template-columns:minmax(0,1fr)}.summary{position:static}}
@media (max-width:760px){
 .wrap{padding:0 18px}
 .tb-in{flex-wrap:wrap;height:auto;padding-top:10px;padding-bottom:6px;gap:8px}
 .nav{order:3;width:100%;margin:0}
 .tb-right{margin-left:auto}
 .clock{display:none}
 .toolbar{top:0;position:static}
 .search{width:100%}
 .dates .field{width:calc(50% - 5px)}
 .dates .btn{width:100%}
 .tools .field{width:100%!important}
 .hero{min-height:46vh}
 .dates,.tools{width:100%}
 .cats{grid-template-columns:repeat(2,1fr)}
 .steps{grid-template-columns:1fr}
 .auth{grid-template-columns:1fr}
 .auth-art{padding:32px 20px}.auth-box{padding:32px 20px}
 .sec{padding:56px 0}
 .cta{padding:32px 24px}
 .line{grid-template-columns:64px 1fr}.line-media{width:64px;height:64px}
 .line-right{grid-column:1/-1;flex-direction:row;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
 .progress{gap:6px}.progress li{font-size:11px}
}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}.js .reveal{opacity:1;transform:none}}
</style>
