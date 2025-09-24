<?php
require 'include/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>window.location.href = 'employees.php';</script>";
    exit;
}

$employee_id = intval($_GET['id']);

// Fetch employee data
$stmt = $mysqli->prepare("SELECT * FROM employees WHERE employee_id = ?");
$stmt->bind_param('i', $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Employee not found.'); window.location.href = 'employees.php';</script>";
    exit;
}

$employee = $result->fetch_assoc();
?>

<div class="main-container">
    <div class="pd-20">
        <h4 class="text-blue h4 mb-4">Edit Employee</h4>
        <div class="card-box p-4">
            <form id="editEmployeeForm">
                <input type="hidden" name="employee_id" value="<?= $employee['employee_id'] ?>">

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($employee['full_name']) ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Department *</label>
                        <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($employee['department']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Job Title *</label>
                        <input type="text" name="job_title" class="form-control" value="<?= htmlspecialchars($employee['job_title']) ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Date of Joining *</label>
                        <input type="date" name="date_of_joining" class="form-control" value="<?= $employee['date_of_joining'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Bank Account Number</label>
                        <input type="text" name="bank_account_number" class="form-control" value="<?= htmlspecialchars($employee['bank_account_number']) ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Basic Salary *</label>
                        <input type="number" step="0.01" name="basic_salary" class="form-control" value="<?= $employee['basic_salary'] ?>" required>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-success" id="updateBtn">
                        <i class="fa fa-save"></i> Update Employee
                    </button>
                    <a href="employees.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'include/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#editEmployeeForm').submit(function (e) {
            e.preventDefault();
            const form = $(this);

            $('#updateBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

            $.ajax({
                url: "update_employee_handler.php",
                type: "POST",
                data: form.serialize(),
                dataType: "json",
                success: function (res) {
                    if (res.status === 'success') {
                        Swal.fire("Success", res.message, "success").then(() => {
                            window.location.href = "employees.php";
                        });
                    } else {
                        Swal.fire("Error", res.message, "error");
                        $('#updateBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Update Employee');
                    }
                },
                error: function () {
                    Swal.fire("Error", "An unexpected error occurred.", "error");
                    $('#updateBtn').prop('disabled', false).html('<i class="fa fa-save"></i> Update Employee');
                }
            });
        });
    });
</script>
