<?php
include 'header.php';
require 'config.php';

// Get user's orders
$session_id = $_SESSION['session_id'] ?? session_id();
$orders_query = $mysqli->prepare("
    SELECT o.id, o.order_total, o.status, o.created_at, 
           ud.name, ud.email, ud.address, ud.phone, ud.country
    FROM orders o 
    JOIN user_details ud ON o.user_detail_id = ud.id 
    WHERE ud.session_id = ? 
    ORDER BY o.created_at DESC
");
$orders_query->bind_param("s", $session_id);
$orders_query->execute();
$orders = $orders_query->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="content-wraper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-4">Order History</h2>
                
                <?php if (empty($orders)): ?>
                    <div class="text-center">
                        <p>No orders found. <a href="index.php">Start shopping!</a></p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($order['name']); ?></strong><br>
                                            <small><?php echo htmlspecialchars($order['email']); ?></small>
                                        </td>
                                        <td>$<?php echo number_format($order['order_total'], 2); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $order['status'] === 'Complete' ? 'success' : 'warning'; ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- Order details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function viewOrderDetails(orderId) {
    fetch('get_order_details.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: orderId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('orderDetailsContent').innerHTML = data.html;
            $('#orderDetailsModal').modal('show');
        } else {
            alert('Error loading order details: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error loading order details');
    });
}
</script>

<?php include 'footer.php'; ?>
