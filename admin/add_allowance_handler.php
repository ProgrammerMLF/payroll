<?php
require 'include/session.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

// Required fields for allowance_types table
$required = ['allowance_name', 'calculation_type', 'calculation_value'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        echo json_encode($response);
        exit;
    }
}

// Sanitize and assign values
$allowance_name = trim($_POST['allowance_name']);
$calculation_type = trim($_POST['calculation_type']);
$calculation_value = floatval($_POST['calculation_value']);

// Validate calculation type
if (!in_array($calculation_type, ['fixed', 'percentage'])) {
    $response['message'] = 'Invalid calculation type. Must be "fixed" or "percentage".';
    echo json_encode($response);
    exit;
}

// Prepare SQL insert
$stmt = $mysqli->prepare("
    INSERT INTO allowance_types (allowance_name, calculation_type, calculation_value, created_at)
    VALUES (?, ?, ?, NOW())
");

if (!$stmt) {
    $response['message'] = 'Database error: ' . $mysqli->error;
    echo json_encode($response);
    exit;
}

// Bind parameters
$stmt->bind_param('ssd', $allowance_name, $calculation_type, $calculation_value);

// Execute
if ($stmt->execute()) {
    $response['status'] = 'success';
    $response['message'] = 'Allowance type added successfully.';
} else {
    $response['message'] = 'Failed to add allowance type.';
}

$stmt->close();
echo json_encode($response);
