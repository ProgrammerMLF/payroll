<?php
require 'include/session.php';
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

$required = ['employee_id', 'full_name', 'department', 'job_title', 'date_of_joining', 'basic_salary'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        echo json_encode($response);
        exit;
    }
}

$employee_id = intval($_POST['employee_id']);
$full_name = trim($_POST['full_name']);
$department = trim($_POST['department']);
$job_title = trim($_POST['job_title']);
$date_of_joining = $_POST['date_of_joining'];
$basic_salary = floatval($_POST['basic_salary']);
$bank_account_number = isset($_POST['bank_account_number']) ? trim($_POST['bank_account_number']) : null;

$stmt = $mysqli->prepare("
    UPDATE employees SET full_name = ?, department = ?, job_title = ?, date_of_joining = ?, bank_account_number = ?, basic_salary = ?, updated_at = NOW()
    WHERE employee_id = ?
");

if (!$stmt) {
    $response['message'] = 'Database error: ' . $mysqli->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param('ssssssi', $full_name, $department, $job_title, $date_of_joining, $bank_account_number, $basic_salary, $employee_id);

if ($stmt->execute()) {
    $response['status'] = 'success';
    $response['message'] = 'Employee updated successfully.';
} else {
    $response['message'] = 'Failed to update employee.';
}

$stmt->close();
echo json_encode($response);
