<?php require 'include/header.php'; ?>
<style>
    .invalid-feedback {
        display: block;
        font-size: 0.8rem;
        color: #dc3545;
    }
</style>

<div class="main-container">
    <div class="pd-20">
        <h4 class="text-blue h4 mb-4">Add New Employee</h4>
        <div class="card-box p-4">
            <form id="addEmployeeForm">
                <div class="col--12">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Department *</label>
                            <input type="text" name="department" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Job Title *</label>
                            <input type="text" name="job_title" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Date of Joining *</label>
                            <input type="date" name="date_of_joining" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Bank Account Number</label>
                            <input type="text" name="bank_account_number" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Basic Salary *</label>
                            <input type="number" step="0.01" name="basic_salary" class="form-control" required>
                        </div>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="dw dw-add"></i> Add Employee
                        </button>
                        <a href="employees.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'include/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#addEmployeeForm').submit(function (e) {
            e.preventDefault();
            const form = $(this);

            $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');

            $.ajax({
                url: "add_employee_handler.php",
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
                        $('#submitBtn').prop('disabled', false).html('<i class="dw dw-add"></i> Add Employee');
                    }
                },
                error: function () {
                    Swal.fire("Error", "An unexpected error occurred.", "error");
                    $('#submitBtn').prop('disabled', false).html('<i class="dw dw-add"></i> Add Employee');
                }
            });
        });
    });
</script>
