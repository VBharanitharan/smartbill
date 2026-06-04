<!DOCTYPE html>
<html lang="ta">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartBill — Billing Counter</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow:hidden}
:root{
  --bg:#f0f2f5;
  --white:#ffffff;
  --s1:#f8f9fb;
  --s2:#eef0f4;
  --border:#dde1e9;
  --border2:#c8cdd8;
  --tx:#1a1d23;
  --tx2:#4a5060;
  --tx3:#8a909e;
  --or:#e8670a;
  --or-lt:#fff4ee;
  --or-md:#fde0cc;
  --gr:#16a34a;
  --gr-lt:#f0fdf4;
  --gr-md:#bbf7d0;
  --rd:#dc2626;
  --rd-lt:#fef2f2;
  --bl:#2563eb;
  --bl-lt:#eff6ff;
  --yw:#d97706;
  --yw-lt:#fffbeb;
  --shadow:0 1px 3px rgba(0,0,0,.08),0 1px 2px rgba(0,0,0,.05);
  --shadow-md:0 4px 12px rgba(0,0,0,.1),0 2px 6px rgba(0,0,0,.06);
  --radius:12px;
  --font:'Segoe UI',system-ui,sans-serif;
}
body{background:var(--bg);color:var(--tx);font-family:var(--font);font-size:14px;min-height:100vh}

/* ── APP SHELL ── */
.app{display:flex;height:100vh;overflow:hidden}

/* ── SIDEBAR ── */
.sidebar{
  width:220px;background:var(--tx);color:#fff;
  display:flex;flex-direction:column;flex-shrink:0;
  box-shadow:2px 0 8px rgba(0,0,0,.15);
}
.logo{padding:20px 18px 16px;border-bottom:1px solid rgba(255,255,255,.1)}
.logo-name{font-size:18px;font-weight:800;color:#fff;letter-spacing:-.5px;display:flex;align-items:center;gap:8px}
.logo-badge{background:var(--or);color:#fff;font-size:9px;padding:2px 6px;border-radius:4px;font-weight:700;letter-spacing:.5px}
.logo-sub{font-size:11px;color:rgba(255,255,255,.45);margin-top:4px}
.nav{padding:12px 8px;flex:1}
.nav-section{font-size:10px;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.8px;padding:10px 10px 6px;margin-top:4px}
.nav a{
  display:flex;align-items:center;gap:10px;padding:10px 12px;
  border-radius:8px;text-decoration:none;color:rgba(255,255,255,.65);
  font-size:13px;margin-bottom:2px;transition:.15s;font-weight:500;
}
.nav a:hover{background:rgba(255,255,255,.08);color:#fff}
.nav a.active{background:var(--or);color:#fff;box-shadow:0 2px 8px rgba(232,103,10,.4)}
.nav a .ico{font-size:16px;width:20px;text-align:center}
.nav-badge{margin-left:auto;background:var(--rd);color:#fff;font-size:10px;padding:2px 7px;border-radius:10px;font-weight:700}
.sidebar-footer{padding:14px 16px;border-top:1px solid rgba(255,255,255,.1);font-size:11px;color:rgba(255,255,255,.3)}

/* ── MAIN ── */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0;background:var(--bg)}

/* ── TOPBAR ── */
.topbar{
  height:58px;background:var(--white);border-bottom:1px solid var(--border);
  display:flex;align-items:center;padding:0 20px;gap:12px;flex-shrink:0;
  box-shadow:var(--shadow);
}
.topbar-title{font-size:16px;font-weight:700;flex:1;color:var(--tx)}
.topbar-right{display:flex;gap:10px;align-items:center}
.search-wrap{position:relative}
.search-wrap input{
  padding:8px 14px 8px 36px;border-radius:8px;border:1.5px solid var(--border);
  background:var(--s1);font-size:13px;color:var(--tx);width:200px;transition:.2s;
}
.search-wrap input:focus{outline:none;border-color:var(--or);background:#fff;width:240px}
.search-wrap::before{content:'🔍';position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:13px;pointer-events:none}

/* ── BUTTONS ── */
.btn{
  display:inline-flex;align-items:center;gap:6px;padding:8px 16px;
  border-radius:8px;border:1.5px solid var(--border);background:var(--white);
  color:var(--tx2);cursor:pointer;font-size:13px;font-weight:500;
  transition:.15s;font-family:var(--font);box-shadow:var(--shadow);
}
.btn:hover{border-color:var(--border2);background:var(--s1);color:var(--tx)}
.btn-primary{background:var(--or);border-color:var(--or);color:#fff;box-shadow:0 2px 8px rgba(232,103,10,.3)}
.btn-primary:hover{background:#d45f08;border-color:#d45f08}
.btn-green{background:var(--gr);border-color:var(--gr);color:#fff;box-shadow:0 2px 8px rgba(22,163,74,.25)}
.btn-green:hover{background:#15803d}
.btn-ghost{background:transparent;border:none;box-shadow:none;padding:6px 10px}
.btn-ghost:hover{background:var(--s2)}
.btn-sm{padding:6px 12px;font-size:12px}
.btn:disabled{opacity:.5;cursor:default}

/* ── PAGE ── */
.page{flex:1;overflow:hidden;padding:0;display:none;min-height:0}
.page.active{display:flex;flex-direction:column}

/* ── BILLING LAYOUT ── */
.billing-layout{display:grid;grid-template-columns:1fr 330px;gap:16px;flex:1;min-height:0;overflow:hidden;padding:16px 18px}
.left-col{display:flex;flex-direction:column;gap:14px;overflow-y:auto;overflow-x:hidden;padding-bottom:40px;padding-right:2px;min-height:0}
.right-col{display:flex;flex-direction:column;gap:14px;overflow-y:auto;overflow-x:hidden;padding-bottom:40px;min-height:0}

/* ── VOICE STATUS BAR ── */
.voice-status-bar{
  background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);
  padding:14px 16px;box-shadow:var(--shadow);display:flex;align-items:center;gap:14px;
}
.voice-status-bar.listening{border-color:var(--or);background:var(--or-lt);box-shadow:0 0 0 3px rgba(232,103,10,.12)}
.voice-status-bar.heard{border-color:var(--gr);background:var(--gr-lt);box-shadow:0 0 0 3px rgba(22,163,74,.12)}
.voice-status-bar.error{border-color:var(--rd);background:var(--rd-lt)}

.mic-orb{
  width:48px;height:48px;border-radius:50%;background:var(--s2);
  display:flex;align-items:center;justify-content:center;font-size:22px;
  flex-shrink:0;transition:.3s;cursor:pointer;border:2px solid var(--border);
}
.voice-status-bar.listening .mic-orb{
  background:var(--or);border-color:var(--or);color:#fff;
  animation:orbpulse 1.2s ease-in-out infinite;
}
.voice-status-bar.heard .mic-orb{background:var(--gr);border-color:var(--gr);color:#fff}
@keyframes orbpulse{0%,100%{box-shadow:0 0 0 0 rgba(232,103,10,.4)}50%{box-shadow:0 0 0 10px rgba(232,103,10,0)}}

.voice-info{flex:1;min-width:0}
.voice-label{font-size:12px;font-weight:600;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px}
.voice-text{
  font-size:15px;font-weight:600;color:var(--tx);margin-top:3px;
  min-height:22px;transition:.2s;
}
.voice-text.interim{color:var(--tx3);font-style:italic}
.voice-text.success{color:var(--gr)}
.voice-text.fail{color:var(--rd)}

.voice-toggle{
  padding:8px 16px;border-radius:8px;border:1.5px solid var(--border);
  background:var(--white);cursor:pointer;font-size:13px;font-weight:600;
  white-space:nowrap;transition:.15s;font-family:var(--font);
}
.voice-toggle:hover{border-color:var(--or);color:var(--or)}
.voice-toggle.on{background:var(--rd-lt);border-color:var(--rd);color:var(--rd)}

.voice-tips{display:flex;gap:6px;flex-wrap:wrap;margin-top:8px}
.tip-chip{
  background:var(--s2);border:1px solid var(--border);border-radius:6px;
  padding:3px 9px;font-size:11.5px;color:var(--tx2);cursor:pointer;transition:.15s;
}
.tip-chip:hover{background:var(--or-lt);border-color:var(--or-md);color:var(--or)}

/* ── MODE TABS ── */
.mode-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.mode-tab{
  display:flex;align-items:center;gap:8px;padding:10px 12px;
  border-radius:10px;border:1.5px solid var(--border);background:var(--white);
  cursor:pointer;color:var(--tx2);font-size:13px;font-weight:500;transition:.15s;
  box-shadow:var(--shadow);
}
.mode-tab .ico{font-size:18px}
.mode-tab:hover{border-color:var(--border2);color:var(--tx);background:var(--s1)}
.mode-tab.active{border-color:var(--or);background:var(--or-lt);color:var(--or);font-weight:600}

/* ── INPUT AREA ── */
.input-area{display:none}
.input-area.active{display:block}
.input-box{
  background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);
  padding:16px;box-shadow:var(--shadow);
}
.area-label{font-size:11px;font-weight:700;color:var(--tx3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:10px}
.sb-inp{
  width:100%;padding:10px 13px;border-radius:8px;border:1.5px solid var(--border);
  background:var(--s1);font-size:13px;color:var(--tx);transition:.2s;font-family:var(--font);
}
.sb-inp:focus{outline:none;border-color:var(--or);background:#fff}
.sb-inp::placeholder{color:var(--tx3)}

/* ── CAMERA ── */
#camera-wrap{position:relative;border-radius:10px;overflow:hidden;background:#000;display:none;margin-top:12px}
#camera-wrap.on{display:block}
#camera-wrap video{width:100%;display:block;max-height:220px;object-fit:cover}
#camera-wrap canvas{position:absolute;inset:0;pointer-events:none}
.cam-overlay{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none}
.cam-frame{width:220px;height:90px;border:2.5px solid var(--or);border-radius:8px;box-shadow:0 0 0 9999px rgba(0,0,0,.5)}
.cam-label{position:absolute;bottom:10px;left:50%;transform:translateX(-50%);background:rgba(0,0,0,.75);color:#fff;font-size:12px;padding:4px 12px;border-radius:20px;white-space:nowrap;font-weight:600}
.cam-flash{position:absolute;inset:0;background:rgba(22,163,74,.4);opacity:0;transition:.3s;pointer-events:none;border-radius:10px}
.scan-line{position:absolute;left:8%;right:8%;height:2px;background:linear-gradient(90deg,transparent,var(--or),transparent);animation:scanmove 1.8s linear infinite}
@keyframes scanmove{0%{top:15%}100%{top:85%}}

/* ── DETECT RESULT ── */
.detect-box{
  display:none;margin-top:12px;padding:13px 15px;
  background:var(--gr-lt);border:1.5px solid var(--gr-md);border-radius:10px;
}
.detect-box .det-tag{font-size:11px;font-weight:700;color:var(--gr);text-transform:uppercase;letter-spacing:.5px}
.detect-box .det-name{font-size:15px;font-weight:700;color:var(--tx);margin:4px 0}
.detect-box .det-meta{font-size:12px;color:var(--tx3)}

/* ── PRODUCT GRID ── */
.card{background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);box-shadow:var(--shadow);overflow:visible}.card>.card-head{border-radius:var(--radius) var(--radius) 0 0}.card>.card-body{border-radius:0 0 var(--radius) var(--radius)}
.card-head{padding:13px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:13px;font-weight:700;color:var(--tx);display:flex;align-items:center;gap:8px}
.card-body{padding:14px;overflow:visible}
.pq-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(88px,1fr));gap:8px}
.pq-card{
  background:var(--s1);border:1.5px solid var(--border);border-radius:10px;
  padding:10px 8px;text-align:center;cursor:pointer;transition:.15s;
}
.pq-card:hover{border-color:var(--or);background:var(--or-lt);transform:translateY(-1px);box-shadow:var(--shadow-md)}
.pq-card:active{transform:translateY(0)}
.pq-emoji{font-size:24px;margin-bottom:5px}
.pq-name{font-size:10.5px;color:var(--tx2);line-height:1.3;font-weight:500}
.pq-price{font-size:12.5px;font-weight:700;color:var(--or);margin-top:4px}
.pq-stock-warn{font-size:10px;color:var(--rd);font-weight:600}

/* ── CART ── */
.cart-empty{text-align:center;padding:32px 0;color:var(--tx3)}
.cart-empty-ico{font-size:32px;display:block;margin-bottom:8px}
.cart-empty-txt{font-size:13px}
.cart-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)}
.cart-item:last-child{border-bottom:none}
.cart-emoji{
  width:38px;height:38px;border-radius:8px;background:var(--s2);
  display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;
}
.cart-info{flex:1;min-width:0}
.cart-name{font-size:13px;font-weight:600;color:var(--tx);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cart-meta{font-size:11.5px;color:var(--tx3);margin-top:2px}
.cart-controls{display:flex;align-items:center;gap:5px}
.qty-btn{
  width:26px;height:26px;border-radius:7px;border:1.5px solid var(--border);
  background:var(--white);color:var(--tx2);cursor:pointer;font-size:16px;
  font-weight:700;line-height:1;display:flex;align-items:center;justify-content:center;
  transition:.15s;box-shadow:var(--shadow);
}
.qty-btn:hover{background:var(--or);color:#fff;border-color:var(--or)}
.qty-num{font-size:14px;font-weight:700;min-width:22px;text-align:center;color:var(--tx)}
.cart-price{font-size:13px;font-weight:700;color:var(--tx);min-width:56px;text-align:right}
.cart-del{background:none;border:none;color:var(--tx3);cursor:pointer;font-size:14px;padding:0 2px;transition:.15s}
.cart-del:hover{color:var(--rd)}

/* ── BILL SUMMARY ── */
.bill-row{display:flex;justify-content:space-between;align-items:center;padding:7px 0;font-size:13.5px;color:var(--tx2);border-bottom:1px dashed var(--border)}
.bill-row:last-of-type{border-bottom:none}
.bill-total{display:flex;justify-content:space-between;align-items:center;padding:12px 0 8px;margin-top:4px;border-top:2px solid var(--tx)}
.bill-total-label{font-size:16px;font-weight:800;color:var(--tx)}
.bill-total-amt{font-size:20px;font-weight:800;color:var(--or)}

.pay-select{
  width:100%;margin-top:12px;padding:10px 13px;border-radius:8px;
  border:1.5px solid var(--border);background:var(--s1);color:var(--tx);
  font-size:13px;font-weight:500;cursor:pointer;
}
.pay-select:focus{outline:none;border-color:var(--or)}

.gen-btn{
  width:100%;padding:14px;margin-top:12px;border-radius:10px;
  background:var(--or);border:none;color:#fff;font-size:15px;font-weight:700;
  cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;
  transition:.15s;box-shadow:0 4px 14px rgba(232,103,10,.35);font-family:var(--font);
}
.gen-btn:hover{background:#d45f08;box-shadow:0 4px 18px rgba(232,103,10,.45);transform:translateY(-1px)}
.gen-btn:active{transform:translateY(0)}
.gen-btn:disabled{opacity:.6;cursor:default;transform:none}

/* ── STATUS DOT ── */
.status-pill{display:flex;align-items:center;gap:6px;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;border:1.5px solid var(--border);background:var(--white)}
.status-dot{width:8px;height:8px;border-radius:50%;background:var(--tx3)}
.status-dot.on{background:var(--gr);box-shadow:0 0 0 3px rgba(22,163,74,.2);animation:dotblink 2s ease-in-out infinite}
@keyframes dotblink{0%,100%{opacity:1}50%{opacity:.5}}

/* ── TOAST ── */
#toasts{position:fixed;bottom:20px;right:20px;z-index:999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{
  padding:11px 18px;border-radius:10px;font-size:13px;font-weight:600;
  max-width:300px;transition:opacity .4s;pointer-events:auto;
  box-shadow:0 4px 12px rgba(0,0,0,.15);display:flex;align-items:center;gap:8px;
}
.t-ok{background:var(--gr);color:#fff}
.t-warn{background:var(--yw);color:#fff}
.t-err{background:var(--rd);color:#fff}
.toast.fade{opacity:0}

/* ── SCROLLBAR ── */
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:4px}
::-webkit-scrollbar-thumb:hover{background:var(--tx3)}
</style>
</head>
<body>
<div class="app">

<!-- ════ SIDEBAR ════ -->
<aside class="sidebar">
  <div class="logo">
    <div class="logo-name">🛒 SmartBill <span class="logo-badge">AI</span></div>
    <div class="logo-sub">Tamil Retail System</div>
  </div>
  <nav class="nav">
    <div class="nav-section">Main</div>
    <a href="index.php" class="active"><span class="ico">🧾</span>Billing</a>
    <a href="inventory.php"><span class="ico">📦</span>Inventory</a>
    <div class="nav-section">Reports</div>
    <a href="analytics.php"><span class="ico">📊</span>Analytics</a>
    <a href="prediction.php"><span class="ico">🔮</span>Predictions <span class="nav-badge" id="alert-count">0</span></a>
    <a href="history.php"><span class="ico">🗂</span>Bill History</a>
  </nav>
  <div class="sidebar-footer">v3.0 · SmartBill AI</div>
</aside>

<!-- ════ MAIN ════ -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Billing Counter</div>
    <div class="topbar-right">
      <!-- Mic always-on status -->
      <div class="status-pill" id="voice-status-pill">
        <span class="status-dot" id="voice-dot"></span>
        <span id="voice-status-txt">Voice Off</span>
      </div>
      <!-- Camera status -->
      <div class="status-pill" id="cam-status-pill">
        <span class="status-dot" id="cam-dot"></span>
        <span id="cam-status-txt">Camera Off</span>
      </div>
      <div class="search-wrap">
        <input type="text" placeholder="Search products…" oninput="onSearch(this.value)">
      </div>
      <button class="btn btn-primary" onclick="saveBill(document.getElementById('pay-mode').value)">
        🖨 Generate Bill
      </button>
    </div>
  </div>

  <div class="page active">
    <div class="billing-layout">

      <!-- ══ LEFT COLUMN ══ -->
      <div class="left-col">

        <!-- Voice Status Bar — always visible at top -->
        <div class="voice-status-bar" id="vsbar">
          <div class="mic-orb" id="mic-orb" onclick="toggleVoice()">🎤</div>
          <div class="voice-info">
            <div class="voice-label" id="voice-label">Voice Billing — Tap to start</div>
            <div class="voice-text" id="voice-text">Say: அஞ்சு சோப்பு · 2 coke vendum · naalu parle</div>
            <div class="voice-tips" id="voice-tips">
              <span class="tip-chip" onclick="typeDemo('அஞ்சு சோப்பு')">அஞ்சு சோப்பு</span>
              <span class="tip-chip" onclick="typeDemo('ரெண்டு மேகி')">ரெண்டு மேகி</span>
              <span class="tip-chip" onclick="typeDemo('4 saram headandshoulder')">4 saram H&S</span>
              <span class="tip-chip" onclick="typeDemo('naalu parle biscuit')">naalu parle</span>
              <span class="tip-chip" onclick="typeDemo('moonu lays chips')">moonu lays</span>
              <span class="tip-chip" onclick="typeDemo('2 coke vendum')">2 coke vendum</span>
              <span class="tip-chip" onclick="typeDemo('பத்து உப்பு')">பத்து உப்பு</span>
              <span class="tip-chip" onclick="typeDemo('ஒரு வெண்ணெய்')">ஒரு வெண்ணெய்</span>
            </div>
          </div>
          <button class="voice-toggle" id="voice-toggle" onclick="toggleVoice()">Start Listening</button>
        </div>

        <!-- Mode Tabs -->
        <div class="mode-tabs">
          <div class="mode-tab active" id="tab-barcode" onclick="switchMode('barcode',this)">
            <span class="ico">📷</span><span>Auto Scan</span>
          </div>
          <div class="mode-tab" id="tab-image" onclick="switchMode('image',this)">
            <span class="ico">🖼</span><span>Image AI</span>
          </div>
          <div class="mode-tab" id="tab-manual" onclick="switchMode('manual',this)">
            <span class="ico">🔍</span><span>Search</span>
          </div>
        </div>

        <!-- Barcode Tab -->
        <div class="input-area active" id="area-barcode">
          <div class="input-box">
            <div class="area-label">📷 Barcode — Auto Camera</div>
            <div style="display:flex;gap:8px">
              <input class="sb-inp" id="barcode-input" placeholder="Scan or type barcode…" style="flex:1">
              <button class="btn btn-sm" onclick="lookupBarcode(document.getElementById('barcode-input').value)">↵</button>
            </div>
            <div id="camera-wrap">
              <video id="cam-video" playsinline muted></video>
              <canvas id="cam-canvas"></canvas>
              <div class="cam-overlay"><div class="cam-frame"></div></div>
              <div class="cam-label" id="cam-label">🔍 Scanning…</div>
              <div class="cam-flash" id="cam-flash"></div>
              <div class="scan-line"></div>
            </div>
            <button class="btn" id="camera-btn" style="width:100%;margin-top:10px;justify-content:center" onclick="toggleCamera()">
              📷 Start Auto-Scan Camera
            </button>
          </div>
        </div>

        <!-- Image Tab -->
        <div class="input-area" id="area-image">
          <div class="input-box">
            <div class="area-label">🖼 Image AI Detection</div>
            <div onclick="document.getElementById('img-upload').click()" style="background:var(--s1);border:2px dashed var(--border2);border-radius:10px;height:100px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;cursor:pointer;transition:.15s" onmouseover="this.style.borderColor='#e8670a'" onmouseout="this.style.borderColor=''">
              <span style="font-size:28px">📸</span>
              <span style="font-size:12px;color:var(--tx3);font-weight:500">Tap to capture or upload product image</span>
            </div>
            <input type="file" id="img-upload" accept="image/*" capture="environment" style="display:none" onchange="detectFromFile(this)">
            <button class="btn btn-primary" style="width:100%;margin-top:10px;justify-content:center" onclick="document.getElementById('img-upload').click()">
              📸 Capture / Upload
            </button>
            <div class="detect-box" id="detect-result">
              <div class="det-tag">🤖 AI Detected</div>
              <div class="det-name" id="det-name"></div>
              <div class="det-meta">₹<span id="det-price"></span> &nbsp;·&nbsp; Confidence: <span id="det-conf"></span></div>
              <button class="btn btn-green" style="width:100%;margin-top:10px;justify-content:center" onclick="addDetectedProduct()">➕ Add to Cart</button>
            </div>
          </div>
        </div>

        <!-- Manual/Search Tab -->
        <div class="input-area" id="area-manual">
          <div class="input-box">
            <div class="area-label">🔍 Search Products</div>
            <input class="sb-inp" placeholder="Type product name…" oninput="onSearch(this.value)">
            <div style="font-size:12px;color:var(--tx3);margin-top:8px">All searches happen locally — no network used.</div>
          </div>
        </div>

        <!-- Quick Products -->
        <div class="card">
          <div class="card-head">
            <span class="card-title">⚡ Quick Add</span>
            <span style="font-size:12px;color:var(--tx3)" id="prod-count"></span>
          </div>
          <div class="card-body">
            <div class="pq-grid" id="product-grid">
              <div style="color:var(--tx3);font-size:12px;grid-column:1/-1;padding:8px">Loading products…</div>
            </div>
          </div>
        </div>

      </div><!-- /left-col -->

      <!-- ══ RIGHT COLUMN ══ -->
      <div class="right-col">

        <!-- Cart -->
        <div class="card" style="flex:1;display:flex;flex-direction:column;min-height:0;max-height:50vh">
          <div class="card-head">
            <span class="card-title">🛒 Cart <span id="cart-count" style="font-size:12px;color:var(--tx3);font-weight:500"></span></span>
            <button class="btn-ghost btn btn-sm" onclick="clearCart()" style="color:var(--rd)">Clear</button>
          </div>
          <div class="card-body" id="cart-items" style="flex:1;overflow-y:auto;min-height:0">
            <div class="cart-empty">
              <span class="cart-empty-ico">🛒</span>
              <span class="cart-empty-txt">Cart is empty<br><small style="color:var(--tx3)">Use voice, scan, or tap a product</small></span>
            </div>
          </div>
        </div>

        <!-- Bill Summary -->
        <div class="card">
          <div class="card-head"><span class="card-title">💰 Bill Summary</span></div>
          <div class="card-body">
            <div class="bill-row"><span>Subtotal</span><span id="subtotal-val" style="font-weight:600;color:var(--tx)">₹0.00</span></div>
            <div class="bill-row"><span>GST (5%)</span><span id="gst-val" style="color:var(--tx2)">₹0.00</span></div>
            <div class="bill-row"><span style="color:var(--gr)">Discount</span><span style="color:var(--gr)">-₹0.00</span></div>
            <div class="bill-total">
              <span class="bill-total-label">Total</span>
              <span class="bill-total-amt" id="total-val">₹0.00</span>
            </div>
            <select class="pay-select" id="pay-mode">
              <option value="cash">💵 Cash</option>
              <option value="upi">📱 UPI / GPay / PhonePe</option>
              <option value="card">💳 Card / Swipe</option>
              <option value="credit">📋 Udhaar / Credit</option>
            </select>
            <button class="gen-btn" id="gen-btn" onclick="saveBill(document.getElementById('pay-mode').value)">
              🖨 Generate Bill &amp; PDF
            </button>
          </div>
        </div>

      </div><!-- /right-col -->
    </div>
  </div><!-- /page -->
</div><!-- /main -->
</div><!-- /app -->

<div id="toasts"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="js/smartbill.js"></script>
<script>
// ── Mode switcher ─────────────────────────────
function switchMode(mode, el) {
  document.querySelectorAll('.mode-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.input-area').forEach(a => a.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('area-' + mode).classList.add('active');
  if (mode === 'barcode' && !autoDetectOn) startAutoDetect();
  if (mode !== 'barcode' && autoDetectOn) stopAutoDetect();
}
function toggleCamera() {
  if (autoDetectOn) stopAutoDetect(); else startAutoDetect();
}

// ── Demo tip chips ─────────────────────────────
function typeDemo(txt) {
  handleParsed(parseTanglish(txt));
}

// ── Camera UI hooks ──────────────────────────
window.__onCameraStart = function() {
  document.getElementById('camera-wrap').classList.add('on');
  document.getElementById('camera-btn').innerHTML = '⏹ Stop Camera';
  document.getElementById('camera-btn').style.color = 'var(--rd)';
  document.getElementById('cam-dot').classList.add('on');
  document.getElementById('cam-status-txt').textContent = 'Camera On';
};
window.__onCameraStop = function() {
  document.getElementById('camera-wrap').classList.remove('on');
  document.getElementById('camera-btn').innerHTML = '📷 Start Auto-Scan Camera';
  document.getElementById('camera-btn').style.color = '';
  document.getElementById('cam-dot').classList.remove('on');
  document.getElementById('cam-status-txt').textContent = 'Camera Off';
};
window.__onBarcodeDetected = function(code, name) {
  const flash = document.getElementById('cam-flash');
  const label = document.getElementById('cam-label');
  if (flash) { flash.style.opacity = '1'; setTimeout(() => flash.style.opacity='0', 500); }
  if (label) { label.textContent = '✅ ' + (name||code); setTimeout(() => label.textContent='🔍 Scanning…', 2500); }
};

// ── Voice UI hooks ────────────────────────────
window.__onVoiceStart = function() {
  document.getElementById('vsbar').className = 'voice-status-bar listening';
  document.getElementById('mic-orb').textContent = '🔴';
  document.getElementById('voice-label').textContent = 'Listening… Speak now';
  document.getElementById('voice-toggle').textContent = 'Stop Listening';
  document.getElementById('voice-toggle').className = 'voice-toggle on';
  document.getElementById('voice-dot').classList.add('on');
  document.getElementById('voice-status-txt').textContent = 'Listening';
};
window.__onVoiceStop = function() {
  document.getElementById('vsbar').className = 'voice-status-bar';
  document.getElementById('mic-orb').textContent = '🎤';
  document.getElementById('voice-label').textContent = 'Voice Billing — Tap to start';
  document.getElementById('voice-toggle').textContent = 'Start Listening';
  document.getElementById('voice-toggle').className = 'voice-toggle';
  document.getElementById('voice-dot').classList.remove('on');
  document.getElementById('voice-status-txt').textContent = 'Voice Off';
};
window.__onVoiceInterim = function(txt) {
  const el = document.getElementById('voice-text');
  if(el){ el.textContent = txt; el.className = 'voice-text interim'; }
};
window.__onVoiceSuccess = function(txt) {
  document.getElementById('vsbar').className = 'voice-status-bar heard';
  const el = document.getElementById('voice-text');
  if(el){ el.textContent = '✅ ' + txt; el.className = 'voice-text success'; }
  setTimeout(() => {
    document.getElementById('vsbar').className = 'voice-status-bar listening';
    const el2 = document.getElementById('voice-text');
    if(el2){ el2.textContent = 'Listening… speak again'; el2.className = 'voice-text'; }
  }, 2000);
};
window.__onVoiceFail = function(txt) {
  document.getElementById('vsbar').className = 'voice-status-bar error';
  const el = document.getElementById('voice-text');
  if(el){ el.textContent = '❌ Not recognized: ' + txt; el.className = 'voice-text fail'; }
  setTimeout(() => {
    document.getElementById('vsbar').className = 'voice-status-bar listening';
    const el2 = document.getElementById('voice-text');
    if(el2){ el2.textContent = 'Try again…'; el2.className = 'voice-text'; }
  }, 2500);
};

// ── Product grid ──────────────────────────────
function emojiFor(n){n=n.toLowerCase();if(n.includes('cola')||n.includes('coke'))return'🥤';if(n.includes('sprite'))return'🍋';if(n.includes('milk'))return'🥛';if(n.includes('water'))return'💧';if(n.includes('chips')||n.includes('lays'))return'🍟';if(n.includes('biscuit')||n.includes('oreo')||n.includes('parle'))return'🍪';if(n.includes('maggi')||n.includes('noodle'))return'🍜';if(n.includes('butter')||n.includes('amul'))return'🧈';if(n.includes('soap')||n.includes('lifebuoy'))return'🫧';if(n.includes('shampoo')||n.includes('head'))return'🧴';if(n.includes('colgate')||n.includes('tooth'))return'🦷';if(n.includes('oil'))return'🫙';if(n.includes('chocolate'))return'🍫';if(n.includes('rice'))return'🍚';if(n.includes('salt')||n.includes('sugar'))return'🧂';if(n.includes('dal')||n.includes('atta'))return'🌾';return'🛍️';}

window.renderProductGrid = function(products) {
  const g = document.getElementById('product-grid');
  if (!g) return;
  const cnt = document.getElementById('prod-count');
  if (cnt) cnt.textContent = products.length + ' items';
  if (!products.length) { g.innerHTML = '<div style="color:var(--tx3);font-size:12px;grid-column:1/-1">No products found</div>'; return; }
  g.innerHTML = products.map(p => `
    <div class="pq-card" onclick="addToCart(${p.id},'${p.name.replace(/'/g,"\\'")}',${p.price},${p.stock})">
      <div class="pq-emoji">${p.image_path ? `<img src="${p.image_path}" style="width:32px;height:32px;object-fit:cover;border-radius:6px">` : emojiFor(p.name)}</div>
      <div class="pq-name">${p.name.split(' ').slice(0,3).join(' ')}</div>
      <div class="pq-price">₹${p.price}</div>
      ${+p.stock < 10 ? `<div class="pq-stock-warn">⚠ ${p.stock} left</div>` : ''}
    </div>`).join('');
};

window.renderCart = function() {
  const el = document.getElementById('cart-items');
  if (!el) return;
  const total_items = (window.cart||[]).reduce((s,i) => s+i.qty, 0);
  const cnt = document.getElementById('cart-count');
  if (cnt) cnt.textContent = total_items ? `(${total_items} items)` : '';
  if (!window.cart || !window.cart.length) {
    el.innerHTML = `<div class="cart-empty"><span class="cart-empty-ico">🛒</span><span class="cart-empty-txt">Cart is empty<br><small style="color:var(--tx3)">Use voice, scan, or tap a product</small></span></div>`;
    setTotals(0,0,0); return;
  }
  el.innerHTML = window.cart.map(i => `
    <div class="cart-item">
      <div class="cart-emoji">${emojiFor(i.name)}</div>
      <div class="cart-info">
        <div class="cart-name" title="${i.name}">${i.name}</div>
        <div class="cart-meta">₹${i.price} × ${i.qty}</div>
      </div>
      <div class="cart-controls">
        <button class="qty-btn" onclick="changeQty(${i.id},-1)">−</button>
        <span class="qty-num">${i.qty}</span>
        <button class="qty-btn" onclick="changeQty(${i.id},+1)">+</button>
      </div>
      <span class="cart-price">₹${(i.price*i.qty).toFixed(2)}</span>
      <button class="cart-del" onclick="removeFromCart(${i.id})">✕</button>
    </div>`).join('');
  const sub = window.cart.reduce((s,i) => s+i.price*i.qty, 0);
  setTotals(sub, sub*0.05, sub*1.05);
};

function setTotals(sub,gst,total) {
  const f = n => '₹'+n.toFixed(2);
  const s=document.getElementById('subtotal-val'); if(s) s.textContent=f(sub);
  const g=document.getElementById('gst-val');      if(g) g.textContent=f(gst);
  const t=document.getElementById('total-val');    if(t) t.textContent=f(total);
}

// Alert count
async function loadAlertCount() {
  try {
    const r = await fetch('php/analytics.php?action=summary');
    const j = await r.json();
    if (j.success) { const el=document.getElementById('alert-count'); if(el) el.textContent=j.data.low_stock||0; }
  } catch(e) {}
}
loadAlertCount();
</script>
</body>
</html>
