<?php
// php/products.php
// Products API: search, barcode lookup, add, update price, upload image
// ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ── GET all products ──────────────────────
    case 'list':
        $db   = getDB();
        $cat  = $_GET['category'] ?? '';
        $q    = $_GET['q'] ?? '';
        $sql  = "SELECT * FROM products WHERE is_active = 1";
        $params = [];
        if ($cat) { $sql .= " AND category = ?"; $params[] = $cat; }
        if ($q)   { $sql .= " AND (name LIKE ? OR barcode = ?)"; $params[] = "%$q%"; $params[] = $q; }
        $sql .= " ORDER BY name ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        jsonResponse(true, $stmt->fetchAll());
        break;

    // ── Barcode lookup ────────────────────────
    case 'barcode':
        $barcode = $_GET['code'] ?? '';
        if (!$barcode) jsonResponse(false, null, 'Barcode required');
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM products WHERE barcode = ? AND is_active = 1");
        $stmt->execute([$barcode]);
        $product = $stmt->fetch();
        if ($product) jsonResponse(true, $product);
        else jsonResponse(false, null, 'Product not found');
        break;

    // ── Add new product ───────────────────────
    case 'add':
        $name    = trim($_POST['name']    ?? '');
        $barcode = trim($_POST['barcode'] ?? '') ?: null;
        $price   = floatval($_POST['price']   ?? 0);
        $stock   = intval($_POST['stock']     ?? 0);
        $cat     = trim($_POST['category']    ?? '');
        $unit    = trim($_POST['unit']        ?? 'pcs');
        $gst     = floatval($_POST['gst_rate'] ?? 5);

        if (!$name || $price <= 0) jsonResponse(false, null, 'Name and price required');

        // Handle optional image upload
        $img_path = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'products/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $filename);
            $img_path = 'uploads/' . $filename;
        }

        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO products (name, barcode, price, stock, category, image_path, unit, gst_rate) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $barcode, $price, $stock, $cat, $img_path, $unit, $gst]);
        jsonResponse(true, ['id' => $db->lastInsertId()], 'Product added');
        break;

    // ── Update price (voice command / admin) ──
    case 'update_price':
        $id       = intval($_POST['id']    ?? 0);
        $new_price = floatval($_POST['price'] ?? 0);
        if (!$id || $new_price <= 0) jsonResponse(false, null, 'Invalid data');

        $db   = getDB();
        // Log old price
        $stmt = $db->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetchColumn();

        $db->prepare("INSERT INTO price_history (product_id, old_price, new_price) VALUES (?,?,?)")
           ->execute([$id, $old, $new_price]);
        $db->prepare("UPDATE products SET price = ? WHERE id = ?")
           ->execute([$new_price, $id]);

        jsonResponse(true, null, "Price updated: ₹$old → ₹$new_price");
        break;

    // ── Update stock ──────────────────────────
    case 'update_stock':
        $id    = intval($_POST['id']    ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        if (!$id) jsonResponse(false, null, 'Invalid product ID');
        getDB()->prepare("UPDATE products SET stock = ? WHERE id = ?")
               ->execute([$stock, $id]);
        jsonResponse(true, null, 'Stock updated');
        break;

    default:
        jsonResponse(false, null, 'Unknown action');
}
