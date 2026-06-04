<?php
// php/billing.php
// Billing API: save bill, fetch bill history
// ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ── Save a new bill ───────────────────────
    case 'save':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) jsonResponse(false, null, 'Invalid JSON payload');

        $items   = $input['items']        ?? [];
        $payment = $input['payment_mode'] ?? 'cash';
        $cashier = $input['cashier']      ?? 'Counter 1';
        $discount = floatval($input['discount'] ?? 0);

        if (empty($items)) jsonResponse(false, null, 'Cart is empty');

        $db = getDB();

        // Calculate totals
        $subtotal   = 0;
        $gst_total  = 0;
        $bill_items = [];

        foreach ($items as $item) {
            $pid  = intval($item['id']);
            $qty  = intval($item['qty']);

            $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$pid]);
            $product = $stmt->fetch();
            if (!$product) continue;

            if ($product['stock'] < $qty) {
                jsonResponse(false, null, "Insufficient stock for: " . $product['name']);
            }

            $line_total = $product['price'] * $qty;
            $gst_amt    = $line_total * ($product['gst_rate'] / 100);
            $subtotal  += $line_total;
            $gst_total += $gst_amt;

            $bill_items[] = [
                'product_id' => $pid,
                'quantity'   => $qty,
                'unit_price' => $product['price'],
                'gst_rate'   => $product['gst_rate'],
                'total'      => $line_total,
                'name'       => $product['name'],
            ];
        }

        $total       = $subtotal + $gst_total - $discount;
        $bill_number = 'BILL-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        $db->beginTransaction();
        try {
            // Insert bill
            $stmt = $db->prepare("INSERT INTO bills (bill_number, subtotal, gst_amount, discount, total, payment_mode, cashier_name) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$bill_number, $subtotal, $gst_total, $discount, $total, $payment, $cashier]);
            $bill_id = $db->lastInsertId();

            // Insert bill items + update stock + log sales
            foreach ($bill_items as $bi) {
                $db->prepare("INSERT INTO bill_items (bill_id, product_id, quantity, unit_price, gst_rate, total) VALUES (?,?,?,?,?,?)")
                   ->execute([$bill_id, $bi['product_id'], $bi['quantity'], $bi['unit_price'], $bi['gst_rate'], $bi['total']]);

                $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                   ->execute([$bi['quantity'], $bi['product_id']]);

                $db->prepare("INSERT INTO sales_log (product_id, quantity, sale_date) VALUES (?,?,CURDATE())")
                   ->execute([$bi['product_id'], $bi['quantity']]);
            }

            $db->commit();

            jsonResponse(true, [
                'bill_id'     => $bill_id,
                'bill_number' => $bill_number,
                'subtotal'    => $subtotal,
                'gst'         => $gst_total,
                'discount'    => $discount,
                'total'       => $total,
                'items'       => $bill_items,
                'date'        => date('d-m-Y H:i:s'),
                'cashier'     => $cashier,
                'payment'     => $payment,
            ], 'Bill saved successfully');

        } catch (Exception $e) {
            $db->rollBack();
            jsonResponse(false, null, 'Error saving bill: ' . $e->getMessage());
        }
        break;

    // ── Fetch bill history ────────────────────
    case 'history':
        $db    = getDB();
        $limit = intval($_GET['limit'] ?? 50);
        $stmt  = $db->prepare("SELECT b.*, COUNT(bi.id) AS item_count FROM bills b LEFT JOIN bill_items bi ON b.id = bi.bill_id GROUP BY b.id ORDER BY b.bill_date DESC LIMIT ?");
        $stmt->execute([$limit]);
        jsonResponse(true, $stmt->fetchAll());
        break;

    // ── Fetch single bill with items ──────────
    case 'get':
        $id   = intval($_GET['id'] ?? 0);
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM bills WHERE id = ?");
        $stmt->execute([$id]);
        $bill = $stmt->fetch();
        if (!$bill) jsonResponse(false, null, 'Bill not found');

        $stmt = $db->prepare("SELECT bi.*, p.name FROM bill_items bi JOIN products p ON bi.product_id = p.id WHERE bi.bill_id = ?");
        $stmt->execute([$id]);
        $bill['items'] = $stmt->fetchAll();
        jsonResponse(true, $bill);
        break;

    default:
        jsonResponse(false, null, 'Unknown action');
}
