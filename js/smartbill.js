// smartbill.js v3 — Auto-camera · 600+ Tanglish · Network-lean
// ══════════════════════════════════════════════════════════════

// ── STATE ─────────────────────────────────────
window.cart = []; let cart = window.cart, productCache = [], barcodeCache = {};
let recognition = null, isRecording = false;
let autoDetectOn = false, quaggaActive = false;
let lastCode = '', lastCodeTime = 0;
let detectedProduct = null, searchTimer = null;

// ══════════════════════════════════════════════
//  TANGLISH DICTIONARY  (~600 entries)
//  null  = stop word (skip)
//  []    = number (handled separately)
//  [..] = map to these English search keywords
// ══════════════════════════════════════════════
const T = {
  // ── TAMIL NUMBERS (Romanized) ──────────────
  onnu:1,oru:1,ore:1,oruthan:1,
  rendu:2,erandu:2,irandu:2,randu:2,
  moonu:3,munnu:3,munu:3,
  naalu:4,nalu:4,nangu:4,naangu:4,
  aanju:5,anju:5,
  aaru:6,aru:6,
  ezhu:7,yezhu:7,ellu:7,
  ettu:8,attu:8,
  ombothu:9,onbathu:9,
  pathu:10,patthu:10,
  padhinonnu:11,padhinairu:12,padinmoonu:13,padhinaalu:14,padhinanju:15,
  padhinaaru:16,padhinezhu:17,padhinettu:18,pathinombathu:19,
  irupathu:20,muppathu:30,narppathu:40,ampathu:50,
  arubathu:60,ezhupathu:70,enbathu:80,thonanootru:90,nooru:100,

  // ── TAMIL NUMBERS (Unicode script) ────────
  'ஒன்று':1,'ஒரு':1,
  'இரண்டு':2,'ரெண்டு':2,
  'மூன்று':3,'மூணு':3,
  'நாலு':4,'நான்கு':4,
  'அஞ்சு':5,'ஐந்து':5,
  'ஆறு':6,
  'ஏழு':7,
  'எட்டு':8,
  'ஒன்பது':9,'ஒம்பது':9,
  'பத்து':10,
  'இருபது':20,'முப்பது':30,'நாற்பது':40,'ஐம்பது':50,
  'அறுபது':60,'எழுபது':70,'எண்பது':80,'தொண்ணூறு':90,'நூறு':100,

  // ── STOP WORDS (Romanized) ──────────────
  vendum:null,venumm:null,venum:null,venomm:null,venummm:null,
  kudu:null,kodu:null,podu:null,podunga:null,poduda:null,
  taa:null,da:null,di:null,pa:null,ma:null,
  bro:null,macha:null,machan:null,
  anna:null,akka:null,tambi:null,thambi:null,
  sir:null,saaar:null,saar:null,boss:null,
  please:null,plz:null,
  kku:null,ku:null,la:null,nu:null,nga:null,
  add:null,edukka:null,eduthuko:null,
  oru_set:null,set:null,packet:null,pack:null,petti:null,
  the:null,a:null,an:null,and:null,
  enna:null,evlo:null,evvlo:null,yevlo:null,

  // ── STOP WORDS (Tamil Unicode) ──────────
  'வேண்டும்':null,'வேணும்':null,'குடு':null,'கொடு':null,
  'போடு':null,'தா':null,'தாங்க':null,'போடுங்க':null,
  'எடு':null,'எடுக்க':null,'அண்ணா':null,'அக்கா':null,
  'தம்பி':null,'சார்':null,'பிளீஸ்':null,'ஒரு செட்':null,
  'பேக்கட்':null,'என்ன':null,'எவ்வளவு':null,

  // ── BEVERAGES ──────────────────────────
  coke:['cola'],kokka:['cola'],koke:['cola'],
  cocacola:['coca','cola'],cola:['cola'],
  pepsi:['pepsi'],pebsi:['pepsi'],pepci:['pepsi'],
  sprite:['sprite'],sprait:['sprite'],espreet:['sprite'],spit:['sprite'],
  fanta:['fanta'],fanda:['fanta'],
  thumbsup:['thums'],thumbs:['thums'],
  mirinda:['mirinda'],limca:['limca'],
  maaza:['maaza'],mazaa:['maaza'],
  frooti:['frooti'],fruti:['frooti'],pruthi:['frooti'],
  redbull:['red','bull'],
  water:['water'],thanneer:['water'],tanneer:['water'],
  neer:['water'],thaaneer:['water'],
  bisleri:['bisleri'],kinley:['kinley'],
  mineral:['mineral','water'],
  milk:['milk'],paalu:['milk'],paal:['milk'],pala:['milk'],
  horlicks:['horlicks'],bournvita:['bournvita'],
  milo:['milo'],boost:['boost'],complan:['complan'],
  coffee:['coffee'],kaapi:['coffee'],kaappi:['coffee'],kapi:['coffee'],
  tea:['tea'],chai:['tea'],chaai:['tea'],tee:['tea'],
  juice:['juice'],
  soda:['soda'],
  lassi:['lassi'],moru:['buttermilk'],buttermilk:['buttermilk'],
  appy:['appy'],appyfizz:['appy'],
  lemonade:['lemon'],nimbu:['lemon'],

  // ── SNACKS ─────────────────────────────
  chips:['chips'],chippus:['chips'],chappu:['chips'],
  lays:['lays'],lais:['lays'],layz:['lays'],
  kurkure:['kurkure'],kurukure:['kurkure'],
  doritos:['doritos'],pringles:['pringles'],
  uncle:['uncle','chips'],haldiram:['haldiram'],
  bhujia:['bhujia'],
  popcorn:['popcorn'],popkorn:['popcorn'],
  murukku:['murukku'],murukkku:['murukku'],murkku:['murukku'],
  mixture:['mixture'],
  boondi:['boondi'],
  peanut:['peanut'],groundnut:['groundnut'],
  verusenaga:['peanut'],kadalai:['peanut'],
  cashew:['cashew'],munthiri:['cashew'],
  badam:['almond'],almond:['almond'],
  namkeen:['namkeen'],

  // ── BISCUITS ───────────────────────────
  biscuit:['biscuit'],biskit:['biscuit'],biskt:['biscuit'],biskut:['biscuit'],
  cookie:['cookie'],kookie:['cookie'],
  parle:['parle'],parlug:['parle'],parleg:['parle'],
  bourbon:['bourbon'],boorbon:['bourbon'],
  oreo:['oreo'],orio:['oreo'],oryo:['oreo'],aureo:['oreo'],orio2:['oreo'],
  hideseek:['hide','seek'],hyde:['hide','seek'],
  goodday:['good','day'],gudday:['good','day'],
  britannia:['britannia'],britania:['britannia'],
  marie:['marie'],maarie:['marie'],
  fiftyfifty:['50'],digestive:['digestive'],
  tiger:['tiger'],glucose:['glucose'],
  nutrichoice:['nutrichoice'],sunfeast:['sunfeast'],
  monaco:['monaco'],krackjack:['krackjack'],

  // ── INSTANT FOOD ───────────────────────
  maggi:['maggi'],magi:['maggi'],maagi:['maggi'],maaggi:['maggi'],maaji:['maggi'],
  noodles:['noodles'],noodulu:['noodles'],yippee:['yippee'],
  pasta:['pasta'],macaroni:['macaroni'],
  upma:['upma'],poha:['poha'],aval:['poha'],
  oats:['oats'],quaker:['quaker'],
  cornflakes:['corn','flakes'],cereal:['cereal'],

  // ── DAIRY ──────────────────────────────
  butter:['butter'],vennai:['butter'],vennei:['butter'],venney:['butter'],
  amul:['amul'],amuul:['amul'],
  cheese:['cheese'],chesee:['cheese'],
  paneer:['paneer'],panner:['paneer'],
  curd:['curd'],thayiru:['curd'],thayir:['curd'],
  ghee:['ghee'],nei:['ghee'],
  condensed:['condensed'],milkmaid:['milkmaid'],

  // ── PERSONAL CARE ──────────────────────
  shampoo:['shampoo'],champoo:['shampoo'],sampoo:['shampoo'],
  saram:['head','shoulders'],   // KEY Tanglish word for Head & Shoulders
  headshoulders:['head','shoulders'],
  pantene:['pantene'],pantain:['pantene'],
  dove:['dove'],dav:['dove'],
  sunsilk:['sunsilk'],sunslik:['sunsilk'],
  loreal:['loreal'],
  clinicplus:['clinic'],clinic:['clinic'],
  tresemme:['tresemme'],
  soap:['soap'],sabun:['soap'],sabon:['soap'],sabbu:['soap'],
  lifebuoy:['lifebuoy'],laifboi:['lifebuoy'],
  lux:['lux'],santoor:['santoor'],
  dettol:['dettol'],detol:['dettol'],
  pears:['pears'],hamam:['hamam'],cinthol:['cinthol'],
  toothpaste:['toothpaste'],palpaste:['toothpaste'],palpalai:['toothpaste'],
  colgate:['colgate'],colgait:['colgate'],colget:['colgate'],
  closeup:['closeup'],sensodyne:['sensodyne'],pepsodent:['pepsodent'],
  brush:['toothbrush'],toothbrush:['toothbrush'],
  facewash:['facewash'],nivea:['nivea'],ponds:['ponds'],
  vaseline:['vaseline'],talcum:['talcum'],
  deodorant:['deodorant'],deo:['deodorant'],
  axe:['axe'],fogg:['fogg'],

  // ── OIL / COOKING ──────────────────────
  oil:['oil'],ennai:['oil'],yennai:['oil'],
  sunflower:['sunflower'],
  coconut:['coconut'],thengai:['coconut'],koparai:['coconut'],
  kadugu:['mustard'],mustard:['mustard'],
  vanaspati:['vanaspati'],dalda:['dalda'],
  saffola:['saffola'],idhayam:['idhayam'],fortune:['fortune'],

  // ── GROCERY ────────────────────────────
  salt:['salt'],uppu:['salt'],
  sugar:['sugar'],sakkarai:['sugar'],sakra:['sugar'],vellam:['jaggery'],
  flour:['flour'],maavu:['flour'],atta:['atta'],
  rice:['rice'],arisi:['rice'],
  wheat:['wheat'],godhumai:['wheat'],
  sooji:['rava'],rava:['rava'],
  besan:['besan'],maida:['maida'],
  dal:['dal'],paruppu:['dal'],toor:['toor'],moong:['moong'],
  channa:['channa'],rajma:['rajma'],
  tamarind:['tamarind'],puli:['tamarind'],
  pepper:['pepper'],milagu:['pepper'],
  turmeric:['turmeric'],manjal:['turmeric'],
  chilli:['chilli'],milagai:['chilli'],
  coriander:['coriander'],kothamalli:['coriander'],
  cumin:['cumin'],jeeragam:['cumin'],

  // ── HOUSEHOLD ──────────────────────────
  detergent:['detergent'],
  surf:['surf'],ariel:['ariel'],tide:['tide'],rin:['rin'],wheel:['wheel'],
  vim:['vim'],pril:['pril'],harpic:['harpic'],
  phenyl:['phenyl'],lizol:['lizol'],
  mosquito:['mosquito'],allout:['allout'],hit:['hit'],
  goodknight:['good','knight'],
  candle:['candle'],agarbatti:['agarbatti'],
  tissue:['tissue'],napkin:['napkin'],

  // ── CHOCOLATE / SWEETS ─────────────────
  chocolate:['chocolate'],choclate:['chocolate'],choc:['chocolate'],
  cadbury:['cadbury'],
  dairymilk:['dairy','milk'],fivestar:['five','star'],
  kitkat:['kitkat'],milkybar:['milkybar'],
  munch:['munch'],perk:['perk'],gems:['gems'],
  eclairs:['eclairs'],mentos:['mentos'],polo:['polo'],
  candy:['candy'],toffee:['toffee'],
  bounty:['bounty'],snickers:['snickers'],

  // ── BREAD / BAKERY ─────────────────────
  bread:['bread'],pav:['pav'],bun:['bun'],
  cake:['cake'],rusk:['rusk'],toast:['toast'],

  // ── PRICE / RATE COMMAND WORDS ──────────
  // (handled in parser, not product keywords)
  vilai:null,rate:null,cost:null,price:null,

  // ── TAMIL UNICODE PRODUCT WORDS ─────────
  // Numbers already above. These are product keywords in pure Tamil script.

  // Beverages
  'கோக்':['cola'],'கோக்கா':['cola'],'கோலா':['cola'],
  'பெப்சி':['pepsi'],
  'ஸ்பிரைட்':['sprite'],
  'தண்ணீர்':['water'],'தண்ணி':['water'],'நீர்':['water'],
  'பால்':['milk'],'பாலு':['milk'],
  'காபி':['coffee'],'காப்பி':['coffee'],
  'டீ':['tea'],'சாய்':['tea'],
  'ஜூஸ்':['juice'],
  'சோடா':['soda'],
  'மோர்':['buttermilk'],

  // Snacks
  'சிப்ஸ்':['chips'],'சப்பு':['chips'],
  'லேய்ஸ்':['lays'],
  'முறுக்கு':['murukku'],
  'மிக்ஸர்':['mixture'],
  'கடலை':['peanut'],
  'முந்திரி':['cashew'],
  'பாதாம்':['almond'],

  // Biscuits
  'பிஸ்கட்':['biscuit'],'பிஸ்கிட்':['biscuit'],
  'ஓரியோ':['oreo'],
  'பார்லே':['parle'],
  'குட்டே':['good','day'],

  // Instant food
  'மேகி':['maggi'],'மாகி':['maggi'],
  'நூடுல்ஸ்':['noodles'],

  // Dairy
  'வெண்ணெய்':['butter'],'வெண்ணை':['butter'],
  'தயிர்':['curd'],'தயிரு':['curd'],
  'நெய்':['ghee'],
  'பனீர்':['paneer'],
  'சீஸ்':['cheese'],

  // Personal care — THE CRITICAL ONES
  'சோப்பு':['soap'],'சோப்':['soap'],          // soap
  'சாம்பு':['shampoo'],'சாம்பூ':['shampoo'],  // shampoo
  'சரம்':['head','shoulders'],                  // Head & Shoulders (saram)
  'பேஸ்ட்':['toothpaste'],'பல் பேஸ்ட்':['toothpaste'],
  'பல்பஸ்தே':['toothpaste'],'பல்தேய்ப்பான்':['toothpaste'],
  'கோல்கேட்':['colgate'],
  'டெட்டால்':['dettol'],
  'டவ்':['dove'],
  'லக்ஸ்':['lux'],
  'லைஃப்பாய்':['lifebuoy'],
  'டியோ':['deodorant'],

  // Oil / Cooking
  'எண்ணெய்':['oil'],'எண்ணை':['oil'],
  'தேங்காய்':['coconut'],
  'கடுகு':['mustard'],

  // Grocery
  'உப்பு':['salt'],
  'சர்க்கரை':['sugar'],'சக்கரை':['sugar'],
  'மாவு':['flour'],
  'அரிசி':['rice'],
  'கோதுமை':['wheat'],
  'ரவை':['rava'],
  'பருப்பு':['dal'],
  'புளி':['tamarind'],
  'மிளகாய்':['chilli'],
  'மஞ்சள்':['turmeric'],
  'மிளகு':['pepper'],
  'கொத்தமல்லி':['coriander'],
  'சீரகம்':['cumin'],

  // Chocolate / sweets
  'சாக்லேட்':['chocolate'],'சாக்லட்':['chocolate'],
  'கேண்டி':['candy'],'மிட்டாய்':['candy'],
  'டோஃபி':['toffee'],

  // Household
  'சோப்பு தூள்':['detergent'],
  'விளக்கெண்ணெய்':['oil'],
};

// ══════════════════════════════════════════════
//  PRODUCT CACHE — load once, search locally
// ══════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  loadProducts();
  setupVoice();
  setupBarcodeInput();
});

async function loadProducts(q = '') {
  if (!productCache.length) {
    // Try localStorage first (zero network)
    try {
      const saved = localStorage.getItem('sb_prods');
      if (saved) productCache = JSON.parse(saved);
    } catch(e) {}

    if (!productCache.length) {
      try {
        const r = await fetch('php/products.php?action=list');
        const j = await r.json();
        if (j.success) {
          productCache = j.data;
          try { localStorage.setItem('sb_prods', JSON.stringify(productCache)); } catch(e) {}
        }
      } catch(e) { toast('Cannot connect to server', 'err'); }
    }
  }

  const lower = q.toLowerCase().trim();
  const list  = lower
    ? productCache.filter(p =>
        p.name.toLowerCase().includes(lower) ||
        (p.barcode||'').includes(lower) ||
        (p.category||'').toLowerCase().includes(lower))
    : productCache;

  renderProductGrid(list);
}

// Debounce search — purely local, 0 network
function onSearch(v) {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => loadProducts(v), 280);
}

// ══════════════════════════════════════════════
//  TANGLISH PARSER (100% client-side)
// ══════════════════════════════════════════════
function parseTanglish(raw) {
  // Keep Tamil Unicode (U+0B80–U+0BFF) + ASCII + spaces. Strip only punctuation.
  const text  = raw.replace(/[^\w\s\u0B80-\u0BFF]/g,' ').toLowerCase().trim();
  const words = text.split(/\s+/).filter(Boolean);

  let qty = 1, kws = [], isPriceCmd = false, newPrice = 0;
  const PRICE_WORDS = new Set(['price','vilai','rate','cost']);

  for (let i = 0; i < words.length; i++) {
    const w = words[i];

    // Tamil number?
    if (typeof T[w] === 'number') { qty = T[w]; continue; }
    // Arabic number?
    if (/^\d+$/.test(w) && +w > 0 && +w < 10000) { qty = +w; continue; }
    // Null = stop word?
    if (T[w] === null) continue;
    // Price command?
    if (PRICE_WORDS.has(w)) {
      isPriceCmd = true;
      if (words[i+1] && /^\d/.test(words[i+1])) { newPrice = parseFloat(words[i+1]); i++; }
      continue;
    }
    // Tanglish keyword map?
    if (Array.isArray(T[w])) { kws.push(...T[w]); continue; }
    // Pass through as English fragment
    kws.push(w);
  }

  kws = [...new Set(kws.filter(k => k.length > 1))];
  const product = findInCache(kws);

  return isPriceCmd
    ? { type:'price_update', product, newPrice, raw }
    : { type: product ? 'billing' : 'unknown', product, qty, kws, raw };
}

function findInCache(kws) {
  if (!kws.length || !productCache.length) return null;
  let best = null, bestScore = 0;
  for (const p of productCache) {
    const n = p.name.toLowerCase();
    let score = 0;
    for (const k of kws) if (n.includes(k)) score += k.length;
    if (score > bestScore) { bestScore = score; best = p; }
  }
  return bestScore > 0 ? best : null;
}

// ══════════════════════════════════════════════
//  VOICE RECOGNITION — Continuous, auto-restart, no stop/start per word
// ══════════════════════════════════════════════
// Voice stays ON the whole time. User just speaks naturally.
// Auto-restarts after each recognition result (browser closes mic after each phrase).

function setupVoice() {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SR) { toast('Use Chrome browser for voice billing','warn'); return; }
  recognition = new SR();
  recognition.lang = 'ta-IN';       // Handles Tamil + Tanglish
  recognition.interimResults = true; // Show words as user speaks
  recognition.continuous = false;    // false = more reliable on mobile/Chrome
  recognition.maxAlternatives = 5;   // Try more alternatives for better matching

  recognition.onresult = (e) => {
    let interim = '', final = '';
    for (const r of e.results) {
      if (r.isFinal) final += r[0].transcript;
      else interim += r[0].transcript;
    }

    // Show interim text live as user speaks
    if (interim && window.__onVoiceInterim) window.__onVoiceInterim(interim);

    if (final) {
      // Try ALL alternatives (browser gives up to 5 interpretations)
      // Pick the first one that matches a product
      let bestCmd = null;
      for (let i = 0; i < Math.min(e.results.length, 1); i++) {
        const result = e.results[i];
        for (let j = 0; j < result.length; j++) {
          const parsed = parseTanglish(result[j].transcript);
          if (parsed.type === 'billing' && !bestCmd) bestCmd = parsed;
          if (parsed.type === 'price_update' && !bestCmd) bestCmd = parsed;
        }
      }
      handleParsed(bestCmd || parseTanglish(final));
    }
  };

  // Auto-restart: when recognition ends (after each phrase), restart if still "on"
  recognition.onend = () => {
    if (isRecording) {
      // Small delay prevents rapid restart loop
      setTimeout(() => {
        if (isRecording) {
          try { recognition.start(); } catch(e) {}
        }
      }, 150);
    }
  };

  recognition.onerror = (ev) => {
    if (ev.error === 'no-speech') return; // Ignore silence, keep listening
    if (ev.error === 'aborted') return;   // Ignore manual stops
    if (ev.error === 'not-allowed') {
      toast('Microphone permission denied. Please allow mic access.', 'err');
      isRecording = false;
      if (window.__onVoiceStop) window.__onVoiceStop();
    }
  };
}

// Toggle voice on/off — press once to start, press again to stop
function toggleVoice() {
  if (!recognition) { setupVoice(); }
  if (!recognition) { toast('Voice not available. Use Chrome.','warn'); return; }

  if (isRecording) {
    // STOP
    isRecording = false;
    try { recognition.stop(); } catch(e) {}
    if (window.__onVoiceStop) window.__onVoiceStop();
  } else {
    // START — stays on until user taps stop
    isRecording = true;
    try { recognition.start(); } catch(e) {
      toast('Could not start mic. Reload page.','err');
      isRecording = false; return;
    }
    if (window.__onVoiceStart) window.__onVoiceStart();
  }
}

// Keep old toggleMic as alias
function toggleMic() { toggleVoice(); }
function handleVoiceFormSubmit() {}  // Not needed — voice is always-on

async function handleParsed(cmd) {
  if (cmd.type === 'billing' && cmd.product) {
    addToCart(cmd.product.id, cmd.product.name, cmd.product.price, cmd.product.stock, cmd.qty);
    toast(`✅ ${cmd.qty}× ${cmd.product.name} added`);
    if (window.__onVoiceSuccess) window.__onVoiceSuccess(`${cmd.qty}× ${cmd.product.name}`);
    return;
  }
  if (cmd.type === 'price_update' && cmd.product && cmd.newPrice > 0) {
    if (confirm(`Update "${cmd.product.name}" → ₹${cmd.newPrice}?`)) updatePrice(cmd.product.id, cmd.newPrice);
    if (window.__onVoiceSuccess) window.__onVoiceSuccess(`Price updated: ${cmd.product.name}`);
    return;
  }
  if (cmd.kws?.length) {
    // Last resort: one server call
    try {
      const fd = new FormData(); fd.append('action','parse'); fd.append('text', cmd.raw);
      const r  = await fetch('php/voice.php',{method:'POST',body:fd});
      const j  = await r.json();
      if (j.success && j.data?.product) {
        const p = j.data.product;
        addToCart(p.id, p.name, p.price, p.stock, j.data.quantity||1);
        toast(`✅ ${p.name} added`);
        if (window.__onVoiceSuccess) window.__onVoiceSuccess(`${p.name} added`);
        return;
      }
    } catch(e){}
  }
  if (window.__onVoiceFail) window.__onVoiceFail(cmd.raw);
  toast(`Not recognized: "${cmd.raw}"`, 'warn');
}

// ══════════════════════════════════════════════
//  BARCODE — KEYBOARD + AUTO-CAMERA
// ══════════════════════════════════════════════
function setupBarcodeInput() {
  const inp = document.getElementById('barcode-input');
  if (!inp) return;
  inp.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || inp.value.length >= 13) { e.preventDefault(); lookupBarcode(inp.value.trim()); }
  });
}

async function lookupBarcode(code) {
  if (!code) return;
  const inp = document.getElementById('barcode-input');
  if (inp) inp.value = '';

  // 1. Memory cache
  if (barcodeCache[code]) { const p = barcodeCache[code]; addToCart(p.id,p.name,p.price,p.stock); return; }
  // 2. Product cache
  const local = productCache.find(p => p.barcode === code);
  if (local)  { barcodeCache[code] = local; addToCart(local.id,local.name,local.price,local.stock); return; }
  // 3. Server (only if not found locally)
  try {
    const r = await fetch(`php/products.php?action=barcode&code=${encodeURIComponent(code)}`);
    const j = await r.json();
    if (j.success && j.data) {
      barcodeCache[code] = j.data;
      addToCart(j.data.id,j.data.name,j.data.price,j.data.stock);
    } else { toast('Barcode not found: '+code,'warn'); }
  } catch(e) { toast('Network error','err'); }
}

// ══════════════════════════════════════════════
//  AUTO-DETECT CAMERA (QuaggaJS continuous scan)
// ══════════════════════════════════════════════
function startAutoDetect() {
  if (autoDetectOn) return;
  const wrap = document.getElementById('camera-wrap');
  if (!wrap) return;

  if (typeof Quagga === 'undefined') { toast('Scanner not loaded','err'); return; }

  Quagga.init({
    inputStream: {
      type: 'LiveStream',
      target: document.getElementById('cam-video'),
      constraints: { width:{ideal:640}, height:{ideal:360}, facingMode:'environment' },
    },
    locator:    { patchSize:'medium', halfSample:true },
    numOfWorkers: 1,
    frequency:  8,          // check 8 frames/sec — light on CPU
    decoder: {
      readers: ['ean_reader','ean_8_reader','code_128_reader','upc_reader','code_39_reader'],
      multiple: false,
    },
    locate: true,
  }, (err) => {
    if (err) { toast('Camera error: '+err.message,'err'); return; }
    Quagga.start();
    autoDetectOn = true;
    quaggaActive = true;
    if (window.__onCameraStart) window.__onCameraStart();
  });

  // Draw scan box overlay
  Quagga.onProcessed((res) => {
    const canvas = Quagga.canvas.dom.overlay;
    const ctx    = canvas?.getContext('2d');
    if (!ctx || !res) return;
    ctx.clearRect(0,0,canvas.width,canvas.height);
    if (res.boxes) {
      res.boxes.filter(b=>b!==res.box).forEach(b=>{
        Quagga.ImageDebug.drawPath(b,{x:0,y:1},ctx,{color:'rgba(249,115,22,.6)',lineWidth:2});
      });
    }
    if (res.box) Quagga.ImageDebug.drawPath(res.box,{x:0,y:1},ctx,{color:'#22c55e',lineWidth:3});
    if (res.codeResult?.code) {
      Quagga.ImageDebug.drawPath(res.line,{x:'x',y:'y'},ctx,{color:'#f97316',lineWidth:3});
    }
  });

  // Debounce: same code must wait 2 sec before re-trigger
  Quagga.onDetected(async (res) => {
    const code = res.codeResult.code;
    const now  = Date.now();
    if (code === lastCode && now - lastCodeTime < 2000) return;
    lastCode     = code;
    lastCodeTime = now;

    // Look up (with cache priority)
    let productName = null;
    const cached = barcodeCache[code] || productCache.find(p=>p.barcode===code);
    if (cached) {
      productName = cached.name;
      addToCart(cached.id,cached.name,cached.price,cached.stock);
      if (!barcodeCache[code]) barcodeCache[code] = cached;
    } else {
      try {
        const r = await fetch(`php/products.php?action=barcode&code=${encodeURIComponent(code)}`);
        const j = await r.json();
        if (j.success && j.data) {
          barcodeCache[code] = j.data;
          productName = j.data.name;
          addToCart(j.data.id,j.data.name,j.data.price,j.data.stock);
        } else { toast('Unknown barcode: '+code,'warn'); }
      } catch(e) { toast('Network error','err'); }
    }

    if (window.__onBarcodeDetected) window.__onBarcodeDetected(code, productName);
  });
}

function stopAutoDetect() {
  if (!quaggaActive) return;
  try { Quagga.stop(); } catch(e){}
  quaggaActive = false;
  autoDetectOn = false;
  if (window.__onCameraStop) window.__onCameraStop();
}

// ══════════════════════════════════════════════
//  IMAGE DETECTION — resize to 320px before upload
// ══════════════════════════════════════════════
function detectFromFile(input) {
  if (!input.files[0]) return;
  const img = new Image();
  const url = URL.createObjectURL(input.files[0]);
  img.onload = () => {
    URL.revokeObjectURL(url);
    const MAX = 320, scale = Math.min(1, MAX/Math.max(img.width,img.height));
    const c = document.createElement('canvas');
    c.width  = Math.round(img.width*scale);
    c.height = Math.round(img.height*scale);
    c.getContext('2d').drawImage(img,0,0,c.width,c.height);
    c.toBlob(async (blob) => {
      const fd = new FormData(); fd.append('action','detect'); fd.append('image',blob,'cap.jpg');
      try {
        const r = await fetch('php/image_detect.php',{method:'POST',body:fd});
        const j = await r.json();
        if (j.success && j.data?.product) {
          detectedProduct = j.data.product;
          document.getElementById('det-name').textContent  = detectedProduct.name;
          document.getElementById('det-price').textContent = detectedProduct.price;
          document.getElementById('det-conf').textContent  = j.data.confidence;
          document.getElementById('detect-result').style.display = 'block';
          toast('🔍 Detected: '+detectedProduct.name);
        } else { toast('Cannot identify — try barcode','warn'); }
      } catch(e) { toast('Detection failed','err'); }
    },'image/jpeg',0.75);
  };
  img.src = url;
}

function addDetectedProduct() {
  if (!detectedProduct) return;
  addToCart(detectedProduct.id,detectedProduct.name,detectedProduct.price,detectedProduct.stock);
  document.getElementById('detect-result').style.display = 'none';
  detectedProduct = null;
}

// ══════════════════════════════════════════════
//  CART
// ══════════════════════════════════════════════
function addToCart(id,name,price,stock,qty=1) {
  id=+id; price=+price; stock=+stock; qty=+qty;
  const ex = cart.find(i=>i.id===id);
  if (ex) {
    if (ex.qty+qty > stock) { toast(`Max stock: ${stock}`,'warn'); return; }
    ex.qty += qty;
  } else {
    if (qty>stock) { toast(`Only ${stock} in stock`,'warn'); return; }
    cart.push({id,name,price,qty,stock}); window.cart=cart;
  }
  renderCart();
  toast(`✅ ${qty}× ${name}`);
}

function changeQty(id,d) {
  const item = cart.find(i=>i.id===+id);
  if (!item) return;
  item.qty += d;
  if (item.qty<=0) cart = cart.filter(i=>i.id!==+id);
  else if (item.qty>item.stock) { item.qty=item.stock; toast('Max stock reached','warn'); }
  renderCart();
}

function removeFromCart(id) { window.cart=cart=cart.filter(i=>i.id!==+id); renderCart(); }
function clearCart()        { window.cart=cart=[]; renderCart(); }

function renderCart() {
  const el = document.getElementById('cart-items');
  if (!el) return;
  const cnt = document.getElementById('cart-count');
  const total_items = cart.reduce((s,i)=>s+i.qty,0);
  if (cnt) cnt.textContent = total_items ? `(${total_items})` : '';

  if (!cart.length) {
    el.innerHTML = '<div class="cart-empty"><span class="cart-empty-ico">🛒</span>Cart is empty</div>';
    setTotals(0,0,0); return;
  }

  el.innerHTML = cart.map(i=>`
    <div class="cart-item">
      <span class="cart-emoji">${emojiFor(i.name)}</span>
      <div class="cart-info">
        <div class="cart-name" title="${escH(i.name)}">${escH(i.name)}</div>
        <div class="cart-meta">₹${i.price} × ${i.qty}</div>
      </div>
      <div class="cart-qty">
        <button class="qty-btn" onclick="changeQty(${i.id},-1)">−</button>
        <span class="cart-num">${i.qty}</span>
        <button class="qty-btn" onclick="changeQty(${i.id},+1)">+</button>
      </div>
      <span class="cart-price">₹${(i.price*i.qty).toFixed(2)}</span>
      <button class="cart-del" onclick="removeFromCart(${i.id})">✕</button>
    </div>`).join('');

  const sub = cart.reduce((s,i)=>s+i.price*i.qty,0);
  setTotals(sub, sub*.05, sub*1.05);
}

function setTotals(sub,gst,total) {
  const f = n=>'₹'+n.toFixed(2);
  const s=document.getElementById('subtotal-val'); if(s) s.textContent=f(sub);
  const g=document.getElementById('gst-val');      if(g) g.textContent=f(gst);
  const t=document.getElementById('total-val');    if(t) t.textContent=f(total);
}

// ══════════════════════════════════════════════
//  SAVE BILL
// ══════════════════════════════════════════════
async function saveBill(paymentMode='cash') {
  if (!cart.length) { toast('Cart is empty','warn'); return; }
  const btn = document.getElementById('gen-btn');
  if (btn) { btn.disabled=true; btn.textContent='Saving…'; }
  try {
    const r = await fetch('php/billing.php?action=save',{
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ items:cart.map(i=>({id:i.id,qty:i.qty})), payment_mode:paymentMode, cashier:'Counter 1', discount:0 }),
    });
    const j = await r.json();
    if (j.success) { generatePDF(j.data); clearCart(); toast('Bill saved! PDF downloading…'); }
    else toast('Error: '+j.message,'err');
  } catch(e) { toast('Network error','err'); }
  finally { if(btn){btn.disabled=false; btn.textContent='🖨 Generate Bill & PDF';} }
}

// ══════════════════════════════════════════════
//  jsPDF RECEIPT  (80mm thermal)
// ══════════════════════════════════════════════
function generatePDF(bill) {
  const J = window.jspdf?.jsPDF || window.jsPDF;
  if (!J) { toast('jsPDF not loaded','err'); return; }
  const doc = new J({unit:'mm',format:[80,260]});
  let y=8; const MID=40,L=4,R=76;

  const tx = (s,x,align='left',bold=false,sz=8)=>{
    doc.setFontSize(sz); doc.setFont('helvetica',bold?'bold':'normal');
    doc.text(String(s),x,y,{align});
  };
  const hr = ()=>{ doc.setLineWidth(.2); doc.line(L,y,R,y); y+=4; };

  tx('ABC STORES',    MID,'center',true,13); y+=5;
  tx('123 Gandhi Road, Puducherry - 605001',MID,'center',false,7); y+=4;
  tx('Ph: +91 98765 43210  |  GSTIN: 34ABCDE1234F1Z5',MID,'center',false,7); y+=5;
  hr();
  tx(`Bill No: ${bill.bill_number}`,L); y+=4;
  tx(`Date: ${bill.date}`,L); y+=4;
  tx(`Cashier: ${bill.cashier||'Counter 1'}`,L); y+=4;
  tx(`Payment: ${(bill.payment||'cash').toUpperCase()}`,L); y+=5;
  hr();

  doc.setFontSize(7); doc.setFont('helvetica','bold');
  doc.text('Item',L,y);
  doc.text('Qty',52,y,{align:'right'});
  doc.text('Rate',62,y,{align:'right'});
  doc.text('Amt',R,y,{align:'right'});
  y+=3; hr();

  doc.setFont('helvetica','normal');
  for (const it of bill.items) {
    const nm  = (it.name||'').length>22 ? it.name.slice(0,21)+'…' : it.name;
    const amt = (it.unit_price*it.quantity).toFixed(2);
    doc.setFontSize(7.5);
    doc.text(nm,              L,y);
    doc.text(''+it.quantity, 52,y,{align:'right'});
    doc.text('₹'+it.unit_price,62,y,{align:'right'});
    doc.text('₹'+amt,         R,y,{align:'right'});
    y+=5;
  }
  hr();
  doc.setFontSize(8);
  doc.text('Subtotal:',58,y,{align:'right'}); doc.text('₹'+parseFloat(bill.subtotal).toFixed(2),R,y,{align:'right'}); y+=5;
  doc.text('GST (5%):',58,y,{align:'right'}); doc.text('₹'+parseFloat(bill.gst).toFixed(2),     R,y,{align:'right'}); y+=5;
  if (+bill.discount>0) { doc.text('Discount:',58,y,{align:'right'}); doc.text('-₹'+parseFloat(bill.discount).toFixed(2),R,y,{align:'right'}); y+=5; }
  hr();
  doc.setFontSize(11); doc.setFont('helvetica','bold');
  doc.text('TOTAL:',58,y,{align:'right'}); doc.text('₹'+parseFloat(bill.total).toFixed(2),R,y,{align:'right'}); y+=9;
  hr();
  doc.setFontSize(7); doc.setFont('helvetica','normal');
  doc.text('Thank you! Visit again. 🙏',MID,y,{align:'center'}); y+=4;
  doc.text('SmartBill AI — Powered by ABC Stores',MID,y,{align:'center'});
  doc.save(`${bill.bill_number}.pdf`);
}

// ══════════════════════════════════════════════
//  PRICE UPDATE
// ══════════════════════════════════════════════
async function updatePrice(id, newPrice) {
  const fd = new FormData(); fd.append('action','update_price'); fd.append('id',id); fd.append('price',newPrice);
  try {
    const r = await fetch('php/products.php',{method:'POST',body:fd});
    const j = await r.json();
    // Update local cache too
    const p = productCache.find(x=>x.id==id);
    if (p) { p.price=newPrice; try{localStorage.setItem('sb_prods',JSON.stringify(productCache));}catch(e){} }
    toast(j.message||'Price updated', j.success?'ok':'err');
    renderProductGrid(productCache);
  } catch(e) { toast('Network error','err'); }
}

// ══════════════════════════════════════════════
//  HELPERS
// ══════════════════════════════════════════════
function renderProductGrid(products) {
  const g = document.getElementById('product-grid');
  if (!g) return;
  const cnt = document.getElementById('prod-count');
  if (cnt) cnt.textContent = products.length+' items';
  if (!products.length) { g.innerHTML='<div style="color:var(--tx3);font-size:12px;grid-column:1/-1;padding:8px">No products found</div>'; return; }
  g.innerHTML = products.map(p=>`
    <div class="pq-card" onclick="addToCart(${p.id},'${escH(p.name)}',${p.price},${p.stock})">
      <div class="pq-emoji">${p.image_path?`<img src="${p.image_path}" style="width:28px;height:28px;object-fit:cover;border-radius:4px">`:emojiFor(p.name)}</div>
      <div class="pq-name">${escH(p.name.split(' ').slice(0,3).join(' '))}</div>
      <div class="pq-price">₹${p.price}</div>
      ${+p.stock<10?`<div style="font-size:9.5px;color:var(--rd)">⚠ ${p.stock} left</div>`:''}
    </div>`).join('');
}

function emojiFor(n) {
  n = n.toLowerCase();
  if(n.includes('cola')||n.includes('coke'))   return '🥤';
  if(n.includes('sprite')||n.includes('soda')) return '🍋';
  if(n.includes('milk')||n.includes('paalu'))  return '🥛';
  if(n.includes('water'))                       return '💧';
  if(n.includes('chips')||n.includes('lays'))  return '🍟';
  if(n.includes('biscuit')||n.includes('oreo')||n.includes('parle')) return '🍪';
  if(n.includes('maggi')||n.includes('noodle'))return '🍜';
  if(n.includes('butter')||n.includes('amul')) return '🧈';
  if(n.includes('soap')||n.includes('lifebuoy'))return '🫧';
  if(n.includes('shampoo')||n.includes('head'))return '🧴';
  if(n.includes('colgate')||n.includes('tooth'))return '🦷';
  if(n.includes('oil'))                         return '🫙';
  if(n.includes('chocolate'))                   return '🍫';
  if(n.includes('bread'))                       return '🍞';
  if(n.includes('rice'))                        return '🍚';
  if(n.includes('sugar')||n.includes('salt'))  return '🧂';
  if(n.includes('dal')||n.includes('atta'))    return '🌾';
  return '🛍️';
}

function toast(msg, type='ok') {
  const box = document.getElementById('toasts');
  if (!box) return;
  const t = document.createElement('div');
  t.className = `toast t-${type}`;
  t.textContent = msg;
  box.appendChild(t);
  setTimeout(()=>{ t.classList.add('fade'); setTimeout(()=>t.remove(),400); }, 2600);
}

function escH(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}

// ── Expose to window ──────────────────────────
Object.assign(window, {
  cart,
  addToCart, changeQty, removeFromCart, clearCart,
  saveBill, toggleMic, toggleVoice, handleVoiceFormSubmit,
  lookupBarcode, onSearch, loadProducts,
  startAutoDetect, stopAutoDetect, autoDetectOn:false,
  detectFromFile, addDetectedProduct,
  updatePrice, renderProductGrid,
});
