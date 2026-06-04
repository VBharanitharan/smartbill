<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartBill — Bill History</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#0d0d0d;--s1:#171717;--s2:#202020;--s3:#2a2a2a;--b1:rgba(255,255,255,.07);--b2:rgba(255,255,255,.13);--tx:#f0ede8;--tx2:#9a9390;--tx3:#5a5450;--or:#f97316;--orb:rgba(249,115,22,.13);--gr:#22c55e;--grb:rgba(34,197,94,.1);--font:'Segoe UI',system-ui,sans-serif}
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
.topbar{height:54px;background:var(--s1);border-bottom:.5px solid var(--b1);display:flex;align-items:center;padding:0 18px;gap:10px}
.topbar-title{font-size:15px;font-weight:600;flex:1}
.page{flex:1;overflow-y:auto;padding:18px}
.table-wrap{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;overflow:hidden}
table{width:100%;border-collapse:collapse}
thead th{padding:11px 14px;text-align:left;font-size:11.5px;font-weight:600;color:var(--tx3);text-transform:uppercase;letter-spacing:.4px;border-bottom:.5px solid var(--b1);background:var(--s2)}
tbody td{padding:12px 14px;font-size:13px;border-bottom:.5px solid var(--b1)}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:var(--s2)}
.pay-badge{display:inline-flex;padding:2px 8px;border-radius:5px;font-size:11px;font-weight:500}
.pay-cash{background:var(--grb);color:var(--gr)}
.pay-upi{background:var(--orb);color:var(--or)}
.pay-card{background:rgba(59,130,246,.1);color:#3b82f6}
.pay-credit{background:rgba(168,85,247,.1);color:#a855f7}
.btn{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:6px;border:.5px solid var(--b2);background:transparent;color:var(--tx2);cursor:pointer;font-size:12px;transition:.15s;font-family:var(--font)}
.btn:hover{background:var(--s2);color:var(--tx)}
.empty{text-align:center;padding:48px;color:var(--tx3)}
.empty-ico{font-size:32px;display:block;margin-bottom:10px}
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
    <a href="prediction.php">🔮 Predictions</a>
    <a href="history.php" class="active">🗂 Bill History</a>
  </nav>
</aside>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Bill History</div>
    <span id="total-bills" style="font-size:12px;color:var(--tx3)"></span>
  </div>
  <div class="page">
    <div class="table-wrap">
      <table>
        <thead><tr><th>Bill No</th><th>Date &amp; Time</th><th>Items</th><th>Subtotal</th><th>GST</th><th>Total</th><th>Payment</th><th>Action</th></tr></thead>
        <tbody id="bill-table"><tr><td colspan="8" style="text-align:center;padding:32px;color:var(--tx3)">Loading bills…</td></tr></tbody>
      </table>
    </div>
  </div>
</div>
</div>
<script>
async function loadHistory(){
  try{
    const r=await fetch('php/billing.php?action=history&limit=100');
    const j=await r.json();
    const tbody=document.getElementById('bill-table');
    if(j.success&&j.data.length){
      document.getElementById('total-bills').textContent=j.data.length+' bills total';
      const payClass={cash:'pay-cash',upi:'pay-upi',card:'pay-card',credit:'pay-credit'};
      tbody.innerHTML=j.data.map(b=>`
        <tr>
          <td style="font-family:monospace;font-size:12px;color:var(--or)">${b.bill_number}</td>
          <td style="color:var(--tx2);font-size:12px">${new Date(b.bill_date).toLocaleString('en-IN')}</td>
          <td style="color:var(--tx2)">${b.item_count||0} items</td>
          <td>₹${parseFloat(b.subtotal).toFixed(2)}</td>
          <td style="color:var(--tx2)">₹${parseFloat(b.gst_amount).toFixed(2)}</td>
          <td style="font-weight:700;color:var(--or)">₹${parseFloat(b.total).toFixed(2)}</td>
          <td><span class="pay-badge ${payClass[b.payment_mode]||'pay-cash'}">${(b.payment_mode||'cash').toUpperCase()}</span></td>
          <td><button class="btn" onclick="viewBill(${b.id})">🧾 View</button></td>
        </tr>`).join('');
    } else {
      tbody.innerHTML=`<tr><td colspan="8"><div class="empty"><span class="empty-ico">🧾</span>No bills yet. Start billing from the counter!</div></td></tr>`;
    }
  }catch(e){
    document.getElementById('bill-table').innerHTML=`<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--tx3)">No bills yet — start from Billing Counter.</td></tr>`;
  }
}

async function viewBill(id){
  try{
    const r=await fetch('php/billing.php?action=get&id='+id);
    const j=await r.json();
    if(j.success) alert('Bill: '+j.data.bill_number+'\nTotal: ₹'+j.data.total+'\nItems: '+j.data.items.length);
  }catch(e){}
}

loadHistory();
</script>
</body>
</html>
