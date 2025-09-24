<?php
require 'include/session.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

// Required fields for employees table
$required = ['full_name', 'department', 'job_title', 'date_of_joining', 'basic_salary'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        echo json_encode($response);
        exit;
    }
}

// Sanitize and assign values
$full_name = trim($_POST['full_name']);
$department = trim($_POST['department']);
$job_title = trim($_POST['job_title']);
$date_of_joining = $_POST['date_of_joining'];
$basic_salary = floatval($_POST['basic_salary']);
$bank_account_number = isset($_POST['bank_account_number']) ? trim($_POST['bank_account_number']) : null;

// Prepare SQL insert
$stmt = $mysqli->prepare("
    INSERT INTO employees (full_name, department, job_title, date_of_joining, bank_account_number, basic_salary, created_at)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");

if (!$stmt) {
    $response['message'] = 'Database error: ' . $mysqli->error;
    echo json_encode($response);
    exit;
}

// Bind parameters
$stmt->bind_param('sssssd', $full_name, $department, $job_title, $date_of_joining, $bank_account_number, $basic_salary);

// Execute
if ($stmt->execute()) {
    $response['status'] = 'success';
    $response['message'] = 'Employee added successfully.';
} else {
    $response['message'] = 'Failed to add employee.';
}

$stmt->close();
echo json_encode($response);
