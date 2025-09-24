<?php
require 'include/session.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

// Required fields for allowance_types table
$required = ['allowance_name', 'calculation_type', 'calculation_value', 'id'];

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
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Validate calculation type
if (!in_array($calculation_type, ['fixed', 'percentage'])) {
    $response['message'] = 'Invalid calculation type. Must be "fixed" or "percentage".';
    echo json_encode($response);
    exit;
}
// update 

$stmt = $mysqli->prepare("UPDATE allowance_types SET allowance_name=?, calculation_type=?, calculation_value=? WHERE allowance_id=?");
$stmt->bind_param('ssdi', $allowance_name, $calculation_type, $calculation_value, $id);

// Execute
if ($stmt->execute()) {
    $response['status'] = 'success';
    $response['message'] = 'Allowance type added successfully.';
} else {
    $response['message'] = 'Failed to add allowance type.';
}

$stmt->close();
echo json_encode($response);
