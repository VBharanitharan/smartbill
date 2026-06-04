# 🛒 SmartBill — AI-Assisted Tanglish Voice, Image & Barcode Retail Billing System

## What This Project Does

A complete smart billing system for Indian local retail shops with:
- **Tanglish Voice Billing** — say "4 saram headandshoulder" or "rendu coke vendum"
- **Auto-Camera Barcode Scan** — camera runs continuously, auto-detects any barcode
- **Image-Based Product Detection** — upload/capture photo for damaged/unpackaged items
- **Manual / Quick-Add** — search locally (no network after load)
- **PDF Bill Generation** — 80mm thermal receipt via jsPDF
- **Inventory Management** — stock tracking, low-stock alerts
- **Analytics Dashboard** — daily/weekly sales, top products, peak hours
- **Smart Predictions** — restock alerts, demand forecast, revenue projection

---

## Setup Instructions (XAMPP)

### 1. Install XAMPP
Download from: https://www.apachefriends.org/
Start **Apache** and **MySQL** from XAMPP Control Panel.

### 2. Copy Project
```
Copy this folder → C:\xampp\htdocs\smartbill\
```

### 3. Create Database
- Open: http://localhost/phpmyadmin
- Click **Import**
- Choose `database.sql` from this folder
- Click **Go**

### 4. Configure DB (if needed)
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // XAMPP default = empty
define('DB_NAME', 'smartbill');
```

### 5. Open App
Go to: **http://localhost/smartbill/**

---

## File Structure

```
smartbill/
├── index.php              ← Billing Counter (main page)
├── inventory.php          ← Inventory Management
├── analytics.php          ← Sales Analytics Dashboard
├── prediction.php         ← Smart Predictions & Alerts
├── history.php            ← Bill History
├── database.sql           ← MySQL schema + sample data
│
├── includes/
│   └── config.php         ← DB config & shared functions
│
├── php/
│   ├── products.php       ← Products API (list, barcode, add, price)
│   ├── billing.php        ← Save bill, fetch history
│   ├── voice.php          ← Tanglish voice parser (server fallback)
│   ├── analytics.php      ← Analytics & prediction engine
│   └── image_detect.php   ← Image-based product detection
│
├── js/
│   └── smartbill.js       ← All frontend logic (voice, camera, cart, PDF)
│
├── css/
│   └── style.css          ← UI styles
│
└── uploads/
    └── products/          ← Product images stored here
```

---

## Network Strategy (Minimal Data Usage)

| Action | Network calls |
|--------|--------------|
| Product search | 0 (local cache) |
| Barcode scan (known) | 0 (memory cache) |
| Barcode scan (new) | 1 call, cached after |
| Voice billing | 0 (100% client-side parser) |
| Unknown voice word | 1 fallback call |
| Image detection | 1 call (320px compressed) |
| Save bill | 1 call |
| Product load | 1 call at startup, then localStorage |

---

## Tanglish Voice Commands (Examples)

| What you say | What it does |
|-------------|-------------|
| `2 coke vendum` | Adds 2× Coca-Cola |
| `4 saram headandshoulder` | Adds 4× Head & Shoulders |
| `naalu parle biscuit kudu` | Adds 4× Parle-G |
| `rendu maggi podu` | Adds 2× Maggi |
| `oreo onnu` | Adds 1× Oreo |
| `moonu lays chips` | Adds 3× Lays |
| `aanju soap da` | Adds 5× Lifebuoy |
| `pathu toor dal` | Adds 10× Toor Dal |
| `coke vilai 45` | Updates Coke price to ₹45 |
| `maggi rate 16` | Updates Maggi price to ₹16 |

---

## Technologies Used

| Module | Technology |
|--------|-----------|
| Frontend | HTML5 / CSS3 / Vanilla JS |
| Backend | PHP 8+ |
| Database | MySQL (via XAMPP) |
| Voice | Web Speech API (ta-IN) |
| Barcode | QuaggaJS (auto-camera) |
| Image Detection | PHP + OpenCV (Python hook) |
| PDF Generation | jsPDF (80mm thermal) |
| Charts | Pure CSS bar charts |
| Server | XAMPP (Apache + MySQL) |

---

## Camera Barcode Scanning

The camera starts **automatically** when you switch to the Barcode tab.
- Scans **8 frames/second** (low CPU)
- Supports EAN-13, EAN-8, UPC-A, Code-128, Code-39
- Same barcode waits **2 seconds** before re-scanning
- Found products are **cached in memory** — no repeated server calls
- Green overlay box shows detection in real-time

---

## Image Detection (Production Setup)

For real AI detection, replace `simulateDetection()` in `php/image_detect.php` with:

**Option A — Python OpenCV:**
```php
$output = shell_exec("python3 /var/www/smartbill/ml/detect.py " . escapeshellarg($tmp_path));
```

**Option B — Google Vision API:**
```php
// Use Google Cloud Vision API with product search
```

**Option C — TensorFlow.js (frontend):**
Run MobileNet directly in browser — zero server calls.

---

## PDF Receipt Sample

```
      ABC STORES
  123 Gandhi Road, Puducherry
  GSTIN: 34ABCDE1234F1Z5

Bill No: BILL-20240115-0042
Date: 15-01-2024 14:32:10
Payment: CASH
─────────────────────────
Item           Qty  Rate   Amt
Coca-Cola 50…   2  ₹45   ₹90.00
Parle-G Bisc…   3  ₹10   ₹30.00
Lays Classic    1  ₹20   ₹20.00
─────────────────────────
Subtotal:              ₹140.00
GST (5%):               ₹7.00
─────────────────────────
TOTAL:                 ₹147.00
─────────────────────────
   Thank you! Visit again. 🙏
```

---

*Built for local Indian retail shops. Supports Tanglish, Tamil number words, and common retail slang.*
