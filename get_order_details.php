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
    
    $order_id = (int)($data['order_id'] ?? 0);
    $session_id = $_SESSION['session_id'] ?? session_id();
    
    if (!$order_id) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid order ID']);
        exit;
    }
    
    // Get order details
    $order_query = $mysqli->prepare("
        SELECT o.id, o.order_total, o.status, o.created_at,
               ud.name, ud.email, ud.address, ud.phone, ud.country
        FROM orders o 
        JOIN user_details ud ON o.user_detail_id = ud.id 
        WHERE o.id = ? AND ud.session_id = ?
    ");
    $order_query->bind_param("is", $order_id, $session_id);
    $order_query->execute();
    $order = $order_query->get_result()->fetch_assoc();
    
    if (!$order) {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }
    
    // Get order items
    $items_query = $mysqli->prepare("
        SELECT product_id, product_name, price, quantity, total
        FROM order_items 
        WHERE order_id = ?
    ");
    $items_query->bind_param("i", $order_id);
    $items_query->execute();
    $items = $items_query->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Generate HTML
    $html = '
    <div class="row">
        <div class="col-md-6">
            <h6>Order Information</h6>
            <p><strong>Order ID:</strong> #' . $order['id'] . '</p>
            <p><strong>Date:</strong> ' . date('M d, Y H:i', strtotime($order['created_at'])) . '</p>
            <p><strong>Status:</strong> <span class="badge badge-' . ($order['status'] === 'Complete' ? 'success' : 'warning') . '">' . $order['status'] . '</span></p>
            <p><strong>Total:</strong> $' . number_format($order['order_total'], 2) . '</p>
        </div>
        <div class="col-md-6">
            <h6>Customer Information</h6>
            <p><strong>Name:</strong> ' . htmlspecialchars($order['name']) . '</p>
            <p><strong>Email:</strong> ' . htmlspecialchars($order['email']) . '</p>
            <p><strong>Phone:</strong> ' . htmlspecialchars($order['phone']) . '</p>
            <p><strong>Country:</strong> ' . htmlspecialchars($order['country']) . '</p>
            <p><strong>Address:</strong> ' . htmlspecialchars($order['address']) . '</p>
        </div>
    </div>
    
    <hr>
    
    <h6>Order Items</h6>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($items as $item) {
        $html .= '
                <tr>
                    <td>' . $item['product_id'] . '</td>
                    <td>' . htmlspecialchars($item['product_name']) . '</td>
                    <td>$' . number_format($item['price'], 2) . '</td>
                    <td>' . $item['quantity'] . '</td>
                    <td>$' . number_format($item['total'], 2) . '</td>
                </tr>';
    }
    
    $html .= '
            </tbody>
        </table>
    </div>';
    
    echo json_encode([
        'status' => 'success',
        'html' => $html
    ]);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
?>
