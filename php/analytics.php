<?php
// php/analytics.php
// Analytics + Smart Sales Prediction Engine
// ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/config.php';

$action = $_GET['action'] ?? '';

switch ($action) {

    // ── Dashboard summary ─────────────────────
    case 'summary':
        $db = getDB();
        $today     = date('Y-m-d');
        $thisMonth = date('Y-m');

        // Today's total
        $stmt = $db->prepare("SELECT COALESCE(SUM(total),0) AS today_sales, COUNT(*) AS today_bills FROM bills WHERE DATE(bill_date) = ?");
        $stmt->execute([$today]);
        $today_data = $stmt->fetch();

        // Month total
        $stmt = $db->prepare("SELECT COALESCE(SUM(total),0) AS month_sales FROM bills WHERE DATE_FORMAT(bill_date,'%Y-%m') = ?");
        $stmt->execute([$thisMonth]);
        $month_data = $stmt->fetch();

        // Low stock count
        $low_stock = $db->query("SELECT COUNT(*) FROM products WHERE stock < 10 AND is_active=1")->fetchColumn();

        // Average bill value
        $avg = $db->query("SELECT COALESCE(AVG(total),0) FROM bills WHERE DATE(bill_date) >= DATE_SUB(CURDATE(),INTERVAL 7 DAY)")->fetchColumn();

        jsonResponse(true, [
            'today_sales'  => round($today_data['today_sales'], 2),
            'today_bills'  => $today_data['today_bills'],
            'month_sales'  => round($month_data['month_sales'], 2),
            'low_stock'    => (int)$low_stock,
            'avg_bill'     => round($avg, 2),
        ]);
        break;

    // ── Weekly sales chart data ───────────────
    case 'weekly':
        $db   = getDB();
        $stmt = $db->query("
            SELECT DATE(bill_date) AS day, COALESCE(SUM(total),0) AS total
            FROM bills
            WHERE bill_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(bill_date)
            ORDER BY day ASC
        ");
        jsonResponse(true, $stmt->fetchAll());
        break;

    // ── Top selling products ──────────────────
    case 'top_products':
        $db   = getDB();
        $stmt = $db->query("
            SELECT p.name, SUM(bi.quantity) AS qty_sold, SUM(bi.total) AS revenue
            FROM bill_items bi
            JOIN products p ON bi.product_id = p.id
            JOIN bills b ON bi.bill_id = b.id
            WHERE b.bill_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY p.id
            ORDER BY qty_sold DESC
            LIMIT 10
        ");
        jsonResponse(true, $stmt->fetchAll());
        break;

    // ── Peak hours chart data ─────────────────
    case 'peak_hours':
        $db   = getDB();
        $stmt = $db->query("
            SELECT HOUR(bill_date) AS hour, COUNT(*) AS bill_count, COALESCE(SUM(total),0) AS revenue
            FROM bills
            WHERE bill_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY HOUR(bill_date)
            ORDER BY hour ASC
        ");
        jsonResponse(true, $stmt->fetchAll());
        break;

    // ── Smart Prediction Engine ───────────────
    case 'predictions':
        $db = getDB();

        // Average daily sales per product (last 30 days)
        $stmt = $db->query("
            SELECT p.id, p.name, p.stock, p.category,
                   COALESCE(SUM(sl.quantity),0) / 30 AS daily_avg
            FROM products p
            LEFT JOIN sales_log sl ON p.id = sl.product_id
                AND sl.sale_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            WHERE p.is_active = 1
            GROUP BY p.id
            ORDER BY daily_avg DESC
        ");
        $products = $stmt->fetchAll();

        $alerts       = [];
        $restock_soon = [];

        foreach ($products as $p) {
            $days_left = ($p['daily_avg'] > 0) ? round($p['stock'] / $p['daily_avg']) : 999;

            if ($days_left <= 3) {
                $alerts[] = [
                    'product' => $p['name'],
                    'stock'   => $p['stock'],
                    'days'    => $days_left,
                    'level'   => 'critical',
                ];
            } elseif ($days_left <= 7) {
                $restock_soon[] = [
                    'product' => $p['name'],
                    'stock'   => $p['stock'],
                    'days'    => $days_left,
                    'level'   => 'warning',
                ];
            }
        }

        // Weekend demand prediction (simple: Sat/Sun bills vs weekday average)
        $weekend_stmt = $db->query("
            SELECT AVG(daily_total) AS avg
            FROM (
                SELECT DATE(bill_date) AS d, SUM(total) AS daily_total
                FROM bills
                WHERE DAYOFWEEK(bill_date) IN (1,7)
                  AND bill_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(bill_date)
            ) t
        ");
        $weekday_stmt = $db->query("
            SELECT AVG(daily_total) AS avg
            FROM (
                SELECT DATE(bill_date) AS d, SUM(total) AS daily_total
                FROM bills
                WHERE DAYOFWEEK(bill_date) NOT IN (1,7)
                  AND bill_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                GROUP BY DATE(bill_date)
            ) t
        ");
        $wkend_avg = round($weekend_stmt->fetchColumn() ?? 0, 2);
        $wkday_avg = round($weekday_stmt->fetchColumn() ?? 0, 2);
        $weekend_boost = $wkday_avg > 0 ? round((($wkend_avg - $wkday_avg) / $wkday_avg) * 100) : 0;

        jsonResponse(true, [
            'critical_alerts' => $alerts,
            'restock_soon'    => $restock_soon,
            'weekend_boost'   => $weekend_boost,
            'top_products'    => array_slice($products, 0, 5),
        ]);
        break;

    default:
        jsonResponse(false, null, 'Unknown action');
}
