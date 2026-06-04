<?php
// php/voice.php
// Tanglish Voice Command Parser
// Handles: "4 saram headandshoulder", "coke price 45", "2 lays vendum"
// ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ── Parse a voice command ─────────────────
    case 'parse':
        $text = strtolower(trim($_POST['text'] ?? $_GET['text'] ?? ''));
        if (!$text) jsonResponse(false, null, 'No text provided');

        $result = parseVoiceCommand($text);
        jsonResponse(true, $result, $result['type'] === 'unknown' ? 'Command not understood' : 'Parsed');
        break;

    default:
        jsonResponse(false, null, 'Unknown action');
}

// ─────────────────────────────────────────────
// Voice Command Parser
// ─────────────────────────────────────────────
function parseVoiceCommand(string $text): array {
    $db = getDB();

    // Normalize Tanglish words → standard product keywords
    $tanglish_map = [
        'saram'         => ['head', 'shoulder', 'shampoo'],
        'vendum'        => [],      // "want" — quantity word, ignored
        'onnu'          => ['1'],
        'rendu'         => ['2'],
        'moonu'         => ['3'],
        'naalu'         => ['4'],
        'aanju'         => ['5'],
        'aaru'          => ['6'],
        'ezhu'          => ['7'],
        'ettu'          => ['8'],
        'ombothu'       => ['9'],
        'pathu'         => ['10'],
        'paalu'         => ['milk'],
        'thanneer'      => ['water'],
        'biscuit'       => ['biscuit', 'parle'],
        'chips'         => ['lays', 'chips'],
        'soap'          => ['soap', 'lifebuoy'],
        'toothpaste'    => ['colgate', 'toothpaste'],
    ];

    // Tamil number words → digits
    $tamil_numbers = [
        'onnu'=>1,'rendu'=>2,'moonu'=>3,'naalu'=>4,'aanju'=>5,
        'aaru'=>6,'ezhu'=>7,'ettu'=>8,'ombothu'=>9,'pathu'=>10,
    ];

    $words = preg_split('/[\s,]+/', $text);
    $expanded = [];
    foreach ($words as $w) {
        if (isset($tanglish_map[$w]) && !empty($tanglish_map[$w])) {
            $expanded = array_merge($expanded, $tanglish_map[$w]);
        } else {
            $expanded[] = $w;
        }
    }

    // Detect PRICE UPDATE command: "coke price 45"
    if (in_array('price', $expanded) || in_array('vilai', $expanded)) {
        $price_val = 0;
        $product_words = [];
        $skip_next = false;
        foreach ($expanded as $i => $w) {
            if ($skip_next) { $skip_next = false; continue; }
            if ($w === 'price' || $w === 'vilai') {
                $price_val = floatval($expanded[$i+1] ?? 0);
                $skip_next = true;
            } else {
                $product_words[] = $w;
            }
        }
        $product = findProduct($db, $product_words);
        return [
            'type'        => 'price_update',
            'product'     => $product,
            'new_price'   => $price_val,
            'original'    => $text,
        ];
    }

    // Detect BILLING command: "<qty> <product>" or "<product> <qty>"
    $quantity = 1;
    $search_words = [];

    foreach ($expanded as $w) {
        if (is_numeric($w) && intval($w) > 0) {
            $quantity = intval($w);
        } elseif (isset($tamil_numbers[$w])) {
            $quantity = $tamil_numbers[$w];
        } elseif (!in_array($w, ['vendum', 'venumm', 'kudu', 'add'])) {
            $search_words[] = $w;
        }
    }

    $product = findProduct($db, $search_words);

    return [
        'type'        => $product ? 'billing' : 'unknown',
        'product'     => $product,
        'quantity'    => $quantity,
        'search_used' => implode(' ', $search_words),
        'original'    => $text,
    ];
}

function findProduct(PDO $db, array $words): ?array {
    if (empty($words)) return null;

    // Try each word as a search term, take best match
    foreach ($words as $w) {
        if (strlen($w) < 2) continue;
        $stmt = $db->prepare("SELECT * FROM products WHERE is_active=1 AND (LOWER(name) LIKE ? OR barcode = ?) ORDER BY name LIMIT 1");
        $stmt->execute(["%$w%", $w]);
        $r = $stmt->fetch();
        if ($r) return $r;
    }
    // Full phrase attempt
    $full = implode(' ', $words);
    $stmt = $db->prepare("SELECT * FROM products WHERE is_active=1 AND LOWER(name) LIKE ? LIMIT 1");
    $stmt->execute(["%$full%"]);
    return $stmt->fetch() ?: null;
}
