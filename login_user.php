<?php
require "model/connection.php";
session_start();

$response = ['status' => '', 'message' => ''];

header('Content-Type: application/json');

try {
    // Check if POST variables are set
    if (!isset($_POST['email'], $_POST['password'])) {
        $response['status'] = 'error';
        $response['message'] = "email and password are required.";
        echo json_encode($response);
        exit;
    }

    // Collect and sanitize user input
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Input validation
    if (empty($email) || empty($password)) {
        $response['status'] = 'error';
        $response['message'] = "All fields must be filled.";
        echo json_encode($response);
        exit;
    }

    // Check if email or email exists
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $response['status'] = 'error';
        $response['message'] = "Invalid email or password";
    } else {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Set session variables based on user role
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        $response['status'] = 'success';
        $response['message'] = "Login successful.";
    }

    $stmt->close();
} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = "An unexpected error occurred.";
}

// Send JSON response
echo json_encode($response);
