<?php
require 'include/session.php';

$response = ['status' => '', 'message' => ''];

try {
    // Check if POST variables are set
    if (!isset($_POST['name'], $_POST['email'], $_POST['password'])) {
        $response['status'] = 'error';
        $response['message'] = "All required fields must be filled. ";
    } else {
        // Collect and sanitize user input
        $fullName = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt1 = $mysqli->prepare("SELECT * FROM users WHERE email = ? AND user_id != ?");
        $stmt1->bind_param('si', $email, $userId);
        $stmt1->execute();
        $res1 = $stmt1->get_result();

        // Input validation
        if (empty($fullName) || empty($email) || empty($password)) {
            $response['status'] = 'error';
            $response['message'] = "All fields must be filled.";
        }  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['status'] = 'error';
            $response['message'] = "Invalid Email Format.";
        } elseif ($res1->num_rows > 0) {
            $response['status'] = 'error';
            $response['message'] = "Email already exists.";
        } else {

            $stmt2 = $mysqli->prepare("UPDATE users SET full_name = ?, email = ?, password = ? WHERE user_id = ?");
            $stmt2->bind_param('sssi', $fullName, $email, $password, $userId);

            $amount = 0.00;

            if ($stmt2->execute()) {
                $_SESSION['user_name'] = $fullName;
                $response['status'] = 'success';
                $response['message'] = "You have successfully updated your details.";
            } else {
                $response['status'] = 'error';
                $response['message'] = "Failed to create account. Please try again.";
            }
        }
    }
} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}

// Send JSON response
header('Content-Type: application/json');
echo json_encode($response);
