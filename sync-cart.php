<?php
session_start();
header('Content-Type: application/json');
require 'config.php';

try {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    $session_id = $data['session_id'] ?? session_id();
    $cart = $data['cart'] ?? [];

    // If cart empty, clear DB
    if (empty($cart)) {
        $stmt = $mysqli->prepare("DELETE FROM temp_cart WHERE session_id = ?");
        $stmt->bind_param("s", $session_id);
        $stmt->execute();
        $stmt->close();
        echo json_encode(["status" => "success", "message" => "Cart cleared"]);
        exit;
    }

    // Clean old items not present in local cart (except current ones)
    $product_ids = array_column($cart, 'id');
    if (!empty($product_ids)) {
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $types = str_repeat('i', count($product_ids));
        $params = array_merge([$types], $product_ids);
        $stmt = $mysqli->prepare("DELETE FROM temp_cart WHERE session_id = ? AND product_id NOT IN ($placeholders)");
        $stmt->bind_param("s" . $types, $session_id, ...$product_ids);
        $stmt->execute();
        $stmt->close();
    }

    // 🔹 Insert or Update all current items
    $stmt = $mysqli->prepare("
        INSERT INTO temp_cart (product_id, session_id, name, price, quantity, image)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            quantity = VALUES(quantity),
            name = VALUES(name),
            price = VALUES(price),
            image = VALUES(image)
    ");

    foreach ($cart as $item) {
        $product_id = (int)($item['id'] ?? 0);
        $name = $item['name'] ?? '';
        $price = (float)($item['price'] ?? 0);
        $quantity = (int)($item['quantity'] ?? 1);
        $image = $item['image'] ?? '';

        $stmt->bind_param("issdis", $product_id, $session_id, $name, $price, $quantity, $image);
        $stmt->execute();
    }

    echo json_encode([
        "status" => "success",
        "message" => "✅ Cart synced successfully",
        "cart_count" => count($cart)
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "❌ Exception: " . $e->getMessage()
    ]);
}
?>
