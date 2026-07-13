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
    
    $session_id = $data['session_id'] ?? session_id();
    
    // Get user data by session_id
    $user_query = $mysqli->prepare("SELECT name, email, address, phone, country FROM user_details WHERE session_id = ? ORDER BY created_at DESC LIMIT 1");
    $user_query->bind_param("s", $session_id);
    $user_query->execute();
    $user = $user_query->get_result()->fetch_assoc();
    
    if ($user) {
        echo json_encode([
            'status' => 'success',
            'user' => $user
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No user data found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
?>
