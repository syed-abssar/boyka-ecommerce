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
    
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Email and password are required']);
        exit;
    }
    
    // Check if user exists
    $user_query = $mysqli->prepare("SELECT id, name, email, address, phone, country, password FROM user_details WHERE email = ? AND password IS NOT NULL");
    $user_query->bind_param("s", $email);
    $user_query->execute();
    $user = $user_query->get_result()->fetch_assoc();
    
    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
        exit;
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
        exit;
    }
    
    // Update session_id for this user
    $session_id = session_id();
    $update_session = $mysqli->prepare("UPDATE user_details SET session_id = ? WHERE id = ?");
    $update_session->bind_param("si", $session_id, $user['id']);
    $update_session->execute();
    
    // Return user data for auto-filling form
    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful',
        'user' => [
            'name' => $user['name'],
            'email' => $user['email'],
            'address' => $user['address'],
            'phone' => $user['phone'],
            'country' => $user['country']
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
?>
