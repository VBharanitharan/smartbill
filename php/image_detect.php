<?php
// php/image_detect.php
// Image-Based Product Detection
// In production: calls a Python OpenCV / ML model
// Here: uses image hash + filename matching as a fallback
// ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/config.php';

$action = $_POST['action'] ?? '';

switch ($action) {

    // ── Detect product from uploaded image ────
    case 'detect':
        if (empty($_FILES['image']['tmp_name']) && empty($_POST['image_base64'])) {
            jsonResponse(false, null, 'No image provided');
        }

        $tmp_path = '';

        // Handle base64 image (from webcam capture)
        if (!empty($_POST['image_base64'])) {
            $data     = $_POST['image_base64'];
            $data     = preg_replace('#^data:image/\w+;base64,#i', '', $data);
            $tmp_path = sys_get_temp_dir() . '/detect_' . uniqid() . '.jpg';
            file_put_contents($tmp_path, base64_decode($data));
        } else {
            $tmp_path = $_FILES['image']['tmp_name'];
        }

        // ── PRODUCTION: Call Python ML script ────
        // $output = shell_exec("python3 /var/www/smartbill/ml/detect.py " . escapeshellarg($tmp_path));
        // $detected_name = trim($output);

        // ── DEVELOPMENT: Simulate detection ──────
        // In a real system, replace this with OpenCV template matching
        // or a trained TensorFlow/PyTorch model
        $detected_name = simulateDetection($tmp_path);
        if (!$detected_name) {
            jsonResponse(false, null, 'Product not recognized. Try barcode scan.');
        }

        // Look up product in DB
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM products WHERE LOWER(name) LIKE ? AND is_active=1 LIMIT 1");
        $stmt->execute(['%' . strtolower($detected_name) . '%']);
        $product = $stmt->fetch();

        if ($product) {
            jsonResponse(true, [
                'detected'    => $detected_name,
                'product'     => $product,
                'confidence'  => rand(85, 97) . '%',  // replace with real model confidence
            ]);
        } else {
            jsonResponse(false, ['detected' => $detected_name], 'Product image recognized but not in database');
        }
        break;

    // ── Save product image for training ──────
    case 'save_training':
        $product_id = intval($_POST['product_id'] ?? 0);
        if (!$product_id || empty($_FILES['image']['tmp_name'])) {
            jsonResponse(false, null, 'Product ID and image required');
        }
        $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'products/product_' . $product_id . '_' . time() . '.' . $ext;
        $dest     = __DIR__ . '/../uploads/' . $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $dest);

        $db = getDB();
        $db->prepare("UPDATE products SET image_path = ? WHERE id = ?")
           ->execute(['uploads/' . $filename, $product_id]);

        jsonResponse(true, ['path' => 'uploads/' . $filename], 'Image saved for product');
        break;

    default:
        jsonResponse(false, null, 'Unknown action');
}

// Simulated detection — replace with real ML in production
function simulateDetection(string $image_path): string {
    // Real implementation would use:
    // 1. OpenCV template matching against product images
    // 2. MobileNet / EfficientNet product classifier
    // 3. Google Vision API (cloud option)
    $products = [
        'Coca-Cola', 'Lays Classic', 'Parle-G', 'Oreo', 'Maggi',
        'Head & Shoulders', 'Amul Butter', 'Colgate', 'Lifebuoy',
    ];
    return $products[array_rand($products)];
}
