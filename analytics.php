<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartBill — Analytics</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#0d0d0d;--s1:#171717;--s2:#202020;--s3:#2a2a2a;--b1:rgba(255,255,255,.07);--b2:rgba(255,255,255,.13);--tx:#f0ede8;--tx2:#9a9390;--tx3:#5a5450;--or:#f97316;--orb:rgba(249,115,22,.13);--gr:#22c55e;--grb:rgba(34,197,94,.1);--rd:#ef4444;--bl:#3b82f6;--font:'Segoe UI',system-ui,sans-serif}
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
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px}
.stat{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:14px 16px}
.stat-l{font-size:11px;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px}
.stat-v{font-size:22px;font-weight:700;margin-top:6px}
.stat-s{font-size:12px;color:var(--gr);margin-top:4px}
.charts{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.chart-card{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:16px}
.chart-card.wide{grid-column:1/-1}
.chart-title{font-size:13px;font-weight:600;margin-bottom:14px}
.bar-wrap{display:flex;align-items:flex-end;gap:6px;height:130px}
.bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
.bar{width:100%;border-radius:4px 4px 0 0;min-height:3px;cursor:pointer;transition:.2s}
.bar:hover{filter:brightness(1.3)}
.bar-lbl{font-size:10px;color:var(--tx3);text-align:center}
.tp-row{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.tp-rank{font-size:12px;font-weight:700;color:var(--tx3);width:16px}
.tp-name{font-size:12px;min-width:90px}
.tp-bg{flex:1;height:6px;background:var(--s2);border-radius:3px;overflow:hidden}
.tp-fill{height:100%;border-radius:3px;background:var(--or)}
.tp-val{font-size:12px;font-weight:600;color:var(--or);min-width:55px;text-align:right}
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
    <a href="analytics.php" class="active">📊 Analytics</a>
    <a href="prediction.php">🔮 Predictions</a>
    <a href="history.php">🗂 Bill History</a>
  </nav>
</aside>
<div class="main">
  <div class="topbar"><div class="topbar-title">Analytics Dashboard</div></div>
  <div class="page">
    <div class="stats">
      <div class="stat"><div class="stat-l">Today's Sales</div><div class="stat-v" id="s-today">₹—</div><div class="stat-s" id="s-bills">— bills</div></div>
      <div class="stat"><div class="stat-l">Monthly Revenue</div><div class="stat-v" id="s-month">₹—</div><div class="stat-s">This month</div></div>
      <div class="stat"><div class="stat-l">Avg Bill Value</div><div class="stat-v" id="s-avg">₹—</div><div class="stat-s">Last 7 days</div></div>
      <div class="stat"><div class="stat-l">Low Stock Items</div><div class="stat-v" id="s-low" style="color:var(--rd)">—</div><div class="stat-s" style="color:var(--rd)">Need restock</div></div>
    </div>
    <div class="charts">
      <div class="chart-card"><div class="chart-title">📅 Weekly Sales (₹)</div><div class="bar-wrap" id="weekly-chart"></div></div>
      <div class="chart-card"><div class="chart-title">🏆 Top Selling Products</div><div id="top-products"></div></div>
      <div class="chart-card wide"><div class="chart-title">🕐 Peak Sales Hours</div><div class="bar-wrap" id="hourly-chart"></div></div>
    </div>
  </div>
</div>
</div>
<script>
async function loadSummary(){
  try{
    const r=await fetch('php/analytics.php?action=summary');
    const j=await r.json();
    if(j.success){
      const d=j.data;
      document.getElementById('s-today').textContent='₹'+d.today_sales.toLocaleString('en-IN');
      document.getElementById('s-bills').textContent=d.today_bills+' bills today';
      document.getElementById('s-month').textContent='₹'+d.month_sales.toLocaleString('en-IN');
      document.getElementById('s-avg').textContent='₹'+d.avg_bill;
      document.getElementById('s-low').textContent=d.low_stock;
    }
  }catch(e){}
}

async function loadWeekly(){
  try{
    const r=await fetch('php/analytics.php?action=weekly');
    const j=await r.json();
    const chart=document.getElementById('weekly-chart');
    if(j.success&&j.data.length){
      const vals=j.data.map(d=>+d.total),max=Math.max(...vals,1);
      chart.innerHTML=j.data.map(d=>`
        <div class="bar-col">
          <div class="bar" style="height:${Math.round((+d.total/max)*100)}%;background:var(--orb);border:.5px solid var(--or);" title="₹${d.total}"></div>
          <div class="bar-lbl">${new Date(d.day).toLocaleDateString('en-IN',{weekday:'short'})}</div>
        </div>`).join('');
    } else {
      // Show demo data if no sales yet
      const demo=[2800,3400,2600,4100,3800,5200,4820];
      const days=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
      const max=Math.max(...demo);
      chart.innerHTML=demo.map((v,i)=>`
        <div class="bar-col">
          <div class="bar" style="height:${Math.round((v/max)*100)}%;background:var(--orb);border:.5px solid var(--or);"></div>
          <div class="bar-lbl">${days[i]}</div>
        </div>`).join('');
    }
  }catch(e){}
}

async function loadTopProducts(){
  try{
    const r=await fetch('php/analytics.php?action=top_products');
    const j=await r.json();
    const el=document.getElementById('top-products');
    const data=j.success&&j.data.length?j.data:[
      {name:'Coca-Cola',qty_sold:48,revenue:2160},
      {name:'Parle-G',qty_sold:120,revenue:1200},
      {name:'Lays Classic',qty_sold:65,revenue:1300},
      {name:'Oreo Cookies',qty_sold:42,revenue:1470},
      {name:'Maggi Noodles',qty_sold:58,revenue:812},
    ];
    const maxR=Math.max(...data.map(d=>+d.revenue),1);
    el.innerHTML=data.slice(0,5).map((d,i)=>`
      <div class="tp-row">
        <div class="tp-rank">${i+1}</div>
        <div class="tp-name">${d.name}</div>
        <div class="tp-bg"><div class="tp-fill" style="width:${Math.round((+d.revenue/maxR)*100)}%"></div></div>
        <div class="tp-val">₹${(+d.revenue).toLocaleString('en-IN')}</div>
      </div>`).join('');
  }catch(e){}
}

async function loadHourly(){
  try{
    const r=await fetch('php/analytics.php?action=peak_hours');
    const j=await r.json();
    const chart=document.getElementById('hourly-chart');
    const demo=[
      {hour:9,bill_count:5},{hour:10,bill_count:8},{hour:11,bill_count:12},
      {hour:12,bill_count:18},{hour:13,bill_count:22},{hour:14,bill_count:14},
      {hour:15,bill_count:10},{hour:16,bill_count:16},{hour:17,bill_count:24},
      {hour:18,bill_count:32},{hour:19,bill_count:28},{hour:20,bill_count:15},
    ];
    const data=j.success&&j.data.length?j.data:demo;
    const max=Math.max(...data.map(d=>+d.bill_count),1);
    chart.innerHTML=data.map(d=>`
      <div class="bar-col">
        <div class="bar" style="height:${Math.round((+d.bill_count/max)*100)}%;background:${+d.bill_count===max?'var(--or)':'var(--orb)'};border:.5px solid var(--or);" title="${d.bill_count} bills"></div>
        <div class="bar-lbl">${d.hour}:00</div>
      </div>`).join('');
  }catch(e){}
}

loadSummary();loadWeekly();loadTopProducts();loadHourly();
</script>
</body>
</html>
