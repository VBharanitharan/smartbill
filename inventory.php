<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SmartBill — Inventory</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#0d0d0d;--s1:#171717;--s2:#202020;--s3:#2a2a2a;--b1:rgba(255,255,255,.07);--b2:rgba(255,255,255,.13);--tx:#f0ede8;--tx2:#9a9390;--tx3:#5a5450;--or:#f97316;--or2:#fb923c;--orb:rgba(249,115,22,.13);--gr:#22c55e;--grb:rgba(34,197,94,.1);--rd:#ef4444;--rdb:rgba(239,68,68,.1);--yw:#eab308;--ywb:rgba(234,179,8,.1);--font:'Segoe UI',system-ui,sans-serif}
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
.topbar{height:54px;background:var(--s1);border-bottom:.5px solid var(--b1);display:flex;align-items:center;padding:0 18px;gap:10px;flex-shrink:0}
.topbar-title{font-size:15px;font-weight:600;flex:1}
.page{flex:1;overflow-y:auto;padding:18px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px}
.stat{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:14px 16px}
.stat-l{font-size:11px;color:var(--tx3);text-transform:uppercase;letter-spacing:.5px}
.stat-v{font-size:22px;font-weight:700;margin-top:6px}
.stat-s{font-size:12px;color:var(--gr);margin-top:4px}
.btn{display:inline-flex;align-items:center;gap:6px;padding:7px 13px;border-radius:8px;border:.5px solid var(--b2);background:transparent;color:var(--tx2);cursor:pointer;font-size:12.5px;transition:.15s;font-family:var(--font)}
.btn:hover{background:var(--s2);color:var(--tx)}
.btn-or{background:var(--or);border-color:var(--or);color:#fff;font-weight:600}
.btn-or:hover{background:var(--or2)}
.filters{display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;align-items:center}
.search-inp{padding:8px 12px;background:var(--s1);border:.5px solid var(--b2);border-radius:8px;color:var(--tx);font-size:13px;width:220px}
.search-inp:focus{outline:none;border-color:var(--or)}
.cat-btn{padding:6px 12px;border-radius:20px;border:.5px solid var(--b1);background:var(--s1);color:var(--tx2);cursor:pointer;font-size:12px;transition:.15s}
.cat-btn.active,.cat-btn:hover{background:var(--orb);color:var(--or);border-color:var(--or)}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px}
.card{background:var(--s1);border:.5px solid var(--b1);border-radius:10px;padding:14px;cursor:pointer;transition:.15s}
.card:hover{border-color:var(--b2);background:var(--s2)}
.card-emoji{font-size:28px;margin-bottom:10px}
.card-name{font-size:13px;font-weight:600}
.card-sku{font-size:11px;color:var(--tx3);margin-top:2px}
.card-footer{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
.card-price{font-size:14px;font-weight:700;color:var(--or)}
.badge{font-size:11px;padding:3px 8px;border-radius:6px;font-weight:500}
.badge-ok{background:var(--grb);color:var(--gr)}
.badge-low{background:var(--rdb);color:var(--rd)}
.badge-med{background:var(--ywb);color:var(--yw)}
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.7);display:none;align-items:center;justify-content:center;z-index:100}
.modal-bg.open{display:flex}
.modal{background:var(--s1);border:.5px solid var(--b2);border-radius:12px;padding:24px;width:400px;max-height:90vh;overflow-y:auto}
.modal h3{font-size:15px;font-weight:700;margin-bottom:16px}
.form-row{margin-bottom:12px}
.form-row label{font-size:12px;color:var(--tx2);display:block;margin-bottom:5px}
.form-inp{width:100%;padding:9px 11px;background:var(--s2);border:.5px solid var(--b2);border-radius:8px;color:var(--tx);font-size:13px}
.form-inp:focus{outline:none;border-color:var(--or)}
.form-row-2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.form-btns{display:flex;gap:8px;margin-top:16px}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:var(--s3);border-radius:4px}
#toasts{position:fixed;bottom:20px;right:20px;z-index:999;display:flex;flex-direction:column;gap:7px}
.toast{padding:9px 16px;border-radius:8px;font-size:13px;font-weight:500;max-width:280px;transition:opacity .4s}
.t-ok{background:#22c55e;color:#fff}.t-err{background:#ef4444;color:#fff}.t-warn{background:#eab308;color:#000}
.toast.fade{opacity:0}
</style>
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="logo"><div class="logo-name">🛒 SmartBill</div><div class="logo-sub">AI Retail System</div></div>
  <nav class="nav">
    <a href="index.php">🧾 Billing</a>
    <a href="inventory.php" class="active">📦 Inventory</a>
    <a href="analytics.php">📊 Analytics</a>
    <a href="prediction.php">🔮 Predictions</a>
    <a href="history.php">🗂 Bill History</a>
  </nav>
</aside>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Inventory Management</div>
    <button class="btn btn-or" onclick="document.getElementById('add-modal').classList.add('open')">➕ Add Product</button>
  </div>
  <div class="page">
    <div class="stats">
      <div class="stat"><div class="stat-l">Total Products</div><div class="stat-v" id="total-prods">—</div><div class="stat-s">In database</div></div>
      <div class="stat"><div class="stat-l">Low Stock</div><div class="stat-v" id="low-stock" style="color:var(--rd)">—</div><div class="stat-s" style="color:var(--rd)">⚠ Restock needed</div></div>
      <div class="stat"><div class="stat-l">Out of Stock</div><div class="stat-v" id="out-stock" style="color:var(--yw)">—</div><div class="stat-s">Need immediate restock</div></div>
      <div class="stat"><div class="stat-l">Categories</div><div class="stat-v" id="cat-count">—</div><div class="stat-s">Product categories</div></div>
    </div>
    <div class="filters">
      <input class="search-inp" placeholder="🔍 Search products…" oninput="filterGrid(this.value)">
      <div id="cat-filters"></div>
    </div>
    <div class="grid" id="inv-grid"><div style="color:var(--tx3);font-size:13px">Loading…</div></div>
  </div>
</div>
</div>

<!-- Add Product Modal -->
<div class="modal-bg" id="add-modal">
  <div class="modal">
    <h3>➕ Add New Product</h3>
    <div class="form-row"><label>Product Name *</label><input class="form-inp" id="f-name" placeholder="e.g. Coca-Cola 500ml"></div>
    <div class="form-row"><label>Barcode</label><input class="form-inp" id="f-barcode" placeholder="EAN-13 barcode number"></div>
    <div class="form-row-2">
      <div class="form-row"><label>Price (₹) *</label><input class="form-inp" id="f-price" type="number" placeholder="0.00"></div>
      <div class="form-row"><label>Stock Qty *</label><input class="form-inp" id="f-stock" type="number" placeholder="0"></div>
    </div>
    <div class="form-row-2">
      <div class="form-row"><label>Category</label><input class="form-inp" id="f-cat" placeholder="Beverages"></div>
      <div class="form-row"><label>Unit</label><select class="form-inp" id="f-unit"><option>pcs</option><option>bottle</option><option>kg</option><option>g</option><option>L</option><option>ml</option></select></div>
    </div>
    <div class="form-row"><label>GST Rate (%)</label><select class="form-inp" id="f-gst"><option value="0">0% (Exempt)</option><option value="5" selected>5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></div>
    <div class="form-btns">
      <button class="btn btn-or" style="flex:1;justify-content:center" onclick="addProduct()">✅ Save Product</button>
      <button class="btn" onclick="document.getElementById('add-modal').classList.remove('open')">Cancel</button>
    </div>
  </div>
</div>

<div id="toasts"></div>
<script>
let allProds = [], filteredProds = [];

function emojiFor(n){n=n.toLowerCase();if(n.includes('cola')||n.includes('coke'))return'🥤';if(n.includes('sprite'))return'🍋';if(n.includes('milk'))return'🥛';if(n.includes('water'))return'💧';if(n.includes('chips')||n.includes('lays'))return'🍟';if(n.includes('biscuit')||n.includes('oreo')||n.includes('parle'))return'🍪';if(n.includes('maggi'))return'🍜';if(n.includes('butter')||n.includes('amul'))return'🧈';if(n.includes('soap'))return'🫧';if(n.includes('shampoo')||n.includes('head'))return'🧴';if(n.includes('colgate')||n.includes('tooth'))return'🦷';if(n.includes('oil'))return'🫙';if(n.includes('chocolate'))return'🍫';if(n.includes('rice'))return'🍚';if(n.includes('salt')||n.includes('sugar'))return'🧂';return'🛍️';}

async function loadInventory(){
  try{
    const r=await fetch('php/products.php?action=list');
    const j=await r.json();
    if(j.success){
      allProds=j.data;filteredProds=j.data;
      renderStats();renderCatFilters();renderGrid(allProds);
    }
  }catch(e){toast('Cannot load products','err');}
}

function renderStats(){
  document.getElementById('total-prods').textContent=allProds.length;
  document.getElementById('low-stock').textContent=allProds.filter(p=>p.stock>0&&p.stock<10).length;
  document.getElementById('out-stock').textContent=allProds.filter(p=>p.stock===0).length;
  const cats=new Set(allProds.map(p=>p.category).filter(Boolean));
  document.getElementById('cat-count').textContent=cats.size;
}

function renderCatFilters(){
  const cats=['All',...new Set(allProds.map(p=>p.category).filter(Boolean))];
  document.getElementById('cat-filters').innerHTML=cats.map((c,i)=>`
    <button class="cat-btn ${i===0?'active':''}" onclick="filterCat('${c}',this)">${c}</button>`).join('');
}

function filterCat(cat,el){
  document.querySelectorAll('.cat-btn').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  filteredProds=cat==='All'?allProds:allProds.filter(p=>p.category===cat);
  renderGrid(filteredProds);
}

function filterGrid(q){
  const l=q.toLowerCase();
  renderGrid(filteredProds.filter(p=>p.name.toLowerCase().includes(l)||(p.barcode||'').includes(l)));
}

function renderGrid(prods){
  const g=document.getElementById('inv-grid');
  if(!prods.length){g.innerHTML='<div style="color:var(--tx3);font-size:13px;grid-column:1/-1">No products found</div>';return;}
  g.innerHTML=prods.map(p=>`
    <div class="card">
      <div class="card-emoji">${p.image_path?`<img src="${p.image_path}" style="width:40px;height:40px;object-fit:cover;border-radius:6px">`:emojiFor(p.name)}</div>
      <div class="card-name">${p.name}</div>
      <div class="card-sku">${p.barcode||'No barcode'} · ${p.category||'—'}</div>
      <div class="card-footer">
        <div class="card-price">₹${p.price}</div>
        <div class="badge ${p.stock===0?'badge-low':p.stock<10?'badge-med':'badge-ok'}">${p.stock===0?'Out of Stock':p.stock<10?'⚠ Low: '+p.stock:'✓ '+p.stock}</div>
      </div>
      <div style="display:flex;gap:6px;margin-top:10px">
        <input type="number" placeholder="New stock" style="flex:1;padding:5px 8px;background:var(--s2);border:.5px solid var(--b2);border-radius:6px;color:var(--tx);font-size:12px" id="stock-${p.id}">
        <button class="btn" style="padding:5px 10px;font-size:12px" onclick="updateStock(${p.id})">Update</button>
      </div>
    </div>`).join('');
}

async function updateStock(id){
  const inp=document.getElementById('stock-'+id);
  const val=parseInt(inp.value);
  if(isNaN(val)||val<0){toast('Invalid stock value','warn');return;}
  try{
    const fd=new FormData();fd.append('action','update_stock');fd.append('id',id);fd.append('stock',val);
    const r=await fetch('php/products.php',{method:'POST',body:fd});
    const j=await r.json();
    if(j.success){toast('Stock updated ✅');const p=allProds.find(x=>x.id==id);if(p)p.stock=val;inp.value='';renderGrid(filteredProds);}
    else toast(j.message,'err');
  }catch(e){toast('Network error','err');}
}

async function addProduct(){
  const name=document.getElementById('f-name').value.trim();
  const price=document.getElementById('f-price').value;
  const stock=document.getElementById('f-stock').value;
  if(!name||!price||!stock){toast('Name, price & stock required','warn');return;}
  const fd=new FormData();
  fd.append('action','add');fd.append('name',name);
  fd.append('barcode',document.getElementById('f-barcode').value);
  fd.append('price',price);fd.append('stock',stock);
  fd.append('category',document.getElementById('f-cat').value);
  fd.append('unit',document.getElementById('f-unit').value);
  fd.append('gst_rate',document.getElementById('f-gst').value);
  try{
    const r=await fetch('php/products.php',{method:'POST',body:fd});
    const j=await r.json();
    if(j.success){toast('Product added ✅');document.getElementById('add-modal').classList.remove('open');loadInventory();}
    else toast(j.message,'err');
  }catch(e){toast('Network error','err');}
}

function toast(msg,type='ok'){const box=document.getElementById('toasts');if(!box)return;const t=document.createElement('div');t.className=`toast t-${type}`;t.textContent=msg;box.appendChild(t);setTimeout(()=>{t.classList.add('fade');setTimeout(()=>t.remove(),400);},2600);}

loadInventory();
</script>
</body>
</html>
