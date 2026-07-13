<?php
session_start();
require 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

try {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    // Validate required fields
    $required_fields = ['name', 'email', 'address', 'phone', 'country'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(['status' => 'error', 'message' => "Field $field is required"]);
            exit;
        }
    }
    
    // Validate email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }
    
    $session_id = $data['session_id'] ?? session_id();
    $name = trim($data['name']);
    $email = trim($data['email']);
    $address = trim($data['address']);
    $phone = trim($data['phone']);
    $country = trim($data['country']);
    $password = $data['password'] ?? null;
    $create_account = $data['create_account'] ?? false;
    
    // Check if user already exists with this email
    $check_user = $mysqli->prepare("SELECT id, session_id FROM user_details WHERE email = ?");
    $check_user->bind_param("s", $email);
    $check_user->execute();
    $existing_user = $check_user->get_result()->fetch_assoc();
    
    $user_id = null;
    
    if ($existing_user) {
        // User exists, update their session_id and details
        $user_id = $existing_user['id'];
        $update_user = $mysqli->prepare("UPDATE user_details SET session_id = ?, name = ?, address = ?, phone = ?, country = ? WHERE id = ?");
        $update_user->bind_param("sssssi", $session_id, $name, $address, $phone, $country, $user_id);
        $update_user->execute();
    } else {
        // Create new user
        if ($create_account && $password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_user = $mysqli->prepare("INSERT INTO user_details (session_id, name, email, address, phone, country, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert_user->bind_param("sssssss", $session_id, $name, $email, $address, $phone, $country, $hashed_password);
        } else {
            $insert_user = $mysqli->prepare("INSERT INTO user_details (session_id, name, email, address, phone, country) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_user->bind_param("ssssss", $session_id, $name, $email, $address, $phone, $country);
        }
        
        $insert_user->execute();
        $user_id = $mysqli->insert_id;
    }
    
    // Get cart items from temp_cart table
    $cart_query = $mysqli->prepare("SELECT * FROM temp_cart WHERE session_id = ?");
    $cart_query->bind_param("s", $session_id);
    $cart_query->execute();
    $cart_items = $cart_query->get_result()->fetch_all(MYSQLI_ASSOC);
    
    if (empty($cart_items)) {
        echo json_encode(['status' => 'error', 'message' => 'Cart is empty. Please add some items to your cart first.']);
        exit;
    }
    
    // Calculate total
    $order_total = 0;
    foreach ($cart_items as $item) {
        $order_total += $item['price'] * $item['quantity'];
    }
    
    // Create order
    $order_query = $mysqli->prepare("INSERT INTO orders (user_detail_id, order_total, status) VALUES (?, ?, 'Complete')");
    $order_query->bind_param("id", $user_id, $order_total);
    $order_query->execute();
    $order_id = $mysqli->insert_id;
    
    // Insert order items
    $order_item_query = $mysqli->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($cart_items as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $order_item_query->bind_param("iisidi", $order_id, $item['product_id'], $item['name'], $item['price'], $item['quantity'], $item_total);
        $order_item_query->execute();
    }
    
    // Clear temp cart
    $clear_cart = $mysqli->prepare("DELETE FROM temp_cart WHERE session_id = ?");
    $clear_cart->bind_param("s", $session_id);
    $clear_cart->execute();
    
    // Clear localStorage cart
    echo json_encode([
        'status' => 'success', 
        'message' => 'Order placed successfully!',
        'order_id' => $order_id,
        'order_total' => $order_total,
        'clear_cart' => true
    ]);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
?>
