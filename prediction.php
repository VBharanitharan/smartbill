<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartBill — Predictions</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#0d0d0d;--s1:#171717;--s2:#202020;--s3:#2a2a2a;--b1:rgba(255,255,255,.07);--b2:rgba(255,255,255,.13);--tx:#f0ede8;--tx2:#9a9390;--tx3:#5a5450;--or:#f97316;--orb:rgba(249,115,22,.13);--gr:#22c55e;--grb:rgba(34,197,94,.1);--rd:#ef4444;--rdb:rgba(239,68,68,.1);--yw:#eab308;--ywb:rgba(234,179,8,.1);--bl:#3b82f6;--blb:rgba(59,130,246,.1);--pu:#a855f7;--pub:rgba(168,85,247,.1);--font:'Segoe UI',system-ui,sans-serif}
body{background:var(--bg);color:var(--tx);font-family:var(--font);font-size:14px}
.app{display:flex;height:100vh;overflow:hidden}
.sidebar{width:200px;background:var(--s1);border-right:.5px solid var(--b1);display:flex;flex-direction:column;flex-shrink:0}
.logo{padding:18px 16px 14px;border-bottom:.5px solid var(--b1)}
.logo-name{font-size:16px;font-weight:700;color:var(--or)}
.logo-sub{font-size:11px;color:var(--tx3);margin-top:2px}
.nav{padding:10px 6px}
.nav a{display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:8px;text-decoration:none;color:var(--tx2);font-size:13px;margin-bottom:2px;transition:.15s}
.nav a:hover,.nav a.active{background:var(--orb);color:var(--or)}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden}
.topbar{height:54px;background:var(--s1);border-bottom:.5px solid var(--b1);display:flex;align-items:center;padding:0 18px}
.topbar-title{font-size:15px;font-weight:600}
.page{flex:1;overflow-y:auto;padding:18px}
.pred-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px}
.pred-card{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:18px}
.pred-icon{font-size:30px;margin-bottom:10px}
.pred-title{font-size:14px;font-weight:700;margin-bottom:6px}
.pred-desc{font-size:12.5px;color:var(--tx2);line-height:1.6}
.pred-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:6px;font-size:11.5px;font-weight:600;margin-top:10px}
.alerts-panel{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:18px}
.alerts-title{font-size:13px;font-weight:600;margin-bottom:14px;display:flex;align-items:center;gap:8px}
.alert-item{display:flex;align-items:flex-start;gap:10px;padding:11px 13px;border-radius:8px;font-size:13px;margin-bottom:8px}
.alert-crit{background:var(--rdb);color:var(--rd);border:.5px solid rgba(239,68,68,.2)}
.alert-warn{background:var(--ywb);color:var(--yw);border:.5px solid rgba(234,179,8,.2)}
.alert-ok{background:var(--grb);color:var(--gr);border:.5px solid rgba(34,197,94,.2)}
.alert-info{background:var(--blb);color:var(--bl);border:.5px solid rgba(59,130,246,.2)}
.alert-ico{font-size:16px;flex-shrink:0;margin-top:1px}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:var(--s3);border-radius:4px}
</style>
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="logo"><div class="logo-name">🛒 SmartBill</div><div class="logo-sub">AI Retail System</div></div>
  <nav class="nav">
    <a href="index.php">🧾 Billing</a>
    <a href="inventory.php">📦 Inventory</a>
    <a href="analytics.php">📊 Analytics</a>
    <a href="prediction.php" class="active">🔮 Predictions</a>
    <a href="history.php">🗂 Bill History</a>
  </nav>
</aside>
<div class="main">
  <div class="topbar"><div class="topbar-title">Smart Predictions & Alerts</div></div>
  <div class="page">
    <div class="pred-grid">
      <div class="pred-card">
        <div class="pred-icon">📦</div>
        <div class="pred-title">Restock Prediction</div>
        <div class="pred-desc">Based on 30-day sales velocity, critical items will run out within 3–5 days. Immediate reorder recommended.</div>
        <div class="pred-badge" style="background:var(--rdb);color:var(--rd)">⚠ 3 items critical</div>
      </div>
      <div class="pred-card">
        <div class="pred-icon">📈</div>
        <div class="pred-title">Weekend Demand Forecast</div>
        <div class="pred-desc">Cold drinks, chips and biscuits demand predicted to rise 30–40% this weekend based on seasonal trends.</div>
        <div class="pred-badge" style="background:var(--grb);color:var(--gr)">📈 High demand weekend</div>
      </div>
      <div class="pred-card">
        <div class="pred-icon">💰</div>
        <div class="pred-title">Revenue Forecast</div>
        <div class="pred-desc">Projected monthly revenue based on current daily trends: ₹1.4L (up from ₹1.2L last month, +16%).</div>
        <div class="pred-badge" style="background:var(--blb);color:var(--bl)">💰 ₹1.4L projected</div>
      </div>
      <div class="pred-card">
        <div class="pred-icon">⏰</div>
        <div class="pred-title">Peak Time Insight</div>
        <div class="pred-desc">Highest customer footfall predicted 6–8 PM daily. Ensure sufficient staff and stock stocked during this window.</div>
        <div class="pred-badge" style="background:var(--pub);color:var(--pu)">⏰ 6–8 PM peak hours</div>
      </div>
    </div>
    <div class="alerts-panel">
      <div class="alerts-title">🔔 Live Stock Alerts <span id="crit-badge" style="background:var(--rdb);color:var(--rd);font-size:11px;padding:2px 8px;border-radius:10px;font-weight:600"></span></div>
      <div id="alerts-list"><div style="color:var(--tx3);font-size:13px">Loading alerts…</div></div>
    </div>
  </div>
</div>
</div>
<script>
async function loadPredictions(){
  try{
    const r=await fetch('php/analytics.php?action=predictions');
    const j=await r.json();
    const el=document.getElementById('alerts-list');
    const badge=document.getElementById('crit-badge');
    if(j.success&&j.data){
      const d=j.data;
      const all=[
        ...d.critical_alerts.map(a=>({level:'crit',ico:'🚨',msg:`<strong>${a.product}</strong> — Only ${a.stock} units left. Runs out in ~${a.days} days. Reorder NOW.`})),
        ...d.restock_soon.map(a=>({level:'warn',ico:'⚠️',msg:`<strong>${a.product}</strong> — ${a.stock} units. Reorder within ${a.days} days.`})),
      ];
      badge.textContent=d.critical_alerts.length+' critical';
      if(!all.length) el.innerHTML='<div class="alert-item alert-ok"><span class="alert-ico">✅</span>All stock levels are healthy!</div>';
      else el.innerHTML=all.map(a=>`<div class="alert-item alert-${a.level}"><span class="alert-ico">${a.ico}</span><span>${a.msg}</span></div>`).join('');
    }
  }catch(e){
    // Demo data fallback
    document.getElementById('alerts-list').innerHTML=`
      <div class="alert-item alert-crit"><span class="alert-ico">🚨</span><span><strong>Head &amp; Shoulders 200ml</strong> — Only 3 units. Runs out in ~2 days. Reorder NOW.</span></div>
      <div class="alert-item alert-crit"><span class="alert-ico">🚨</span><span><strong>Coca-Cola 500ml</strong> — 5 units. Fast-moving. Reorder today.</span></div>
      <div class="alert-item alert-warn"><span class="alert-ico">⚠️</span><span><strong>Sunflower Oil 1L</strong> — 8 units. Reorder within 3 days.</span></div>
      <div class="alert-item alert-warn"><span class="alert-ico">⚠️</span><span><strong>Britannia GoodDay</strong> — 12 units. Reorder within 5 days.</span></div>
      <div class="alert-item alert-ok"><span class="alert-ico">✅</span><span><strong>Parle-G Biscuit</strong> — 74 units. Well stocked.</span></div>
      <div class="alert-item alert-ok"><span class="alert-ico">✅</span><span><strong>Lays Classic</strong> — 58 units. Well stocked.</span></div>
      <div class="alert-item alert-info"><span class="alert-ico">💡</span><span>Tip: Weekend demand for cold drinks rises 35%. Stock up Coke, Sprite, Fanta.</span></div>
    `;
    document.getElementById('crit-badge').textContent='2 critical';
  }
}
loadPredictions();
</script>
</body>
</html>
