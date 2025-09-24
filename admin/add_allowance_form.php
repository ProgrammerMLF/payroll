<?php
require_once 'include/header.php';
?>

<div class="main-container mt-4">
    <h4 class="mb-3">Add New Allowance Type</h4>

    <form id="addAllowanceForm" method="post" action="add_allowance_handler.php">
        <div class="mb-3">
            <label for="allowance_name" class="form-label">Allowance Name</label>
            <input type="text" class="form-control" id="allowance_name" name="allowance_name" required>
        </div>

        <div class="mb-3">
            <label for="calculation_type" class="form-label">Calculation Type</label>
            <select class="form-select form-control" id="calculation_type" name="calculation_type" required>
                <option value="">-- Select Type --</option>
                <option value="fixed">Fixed</option>
                <option value="percentage">Percentage</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="calculation_value" class="form-label">Calculation Value</label>
            <input type="number" step="0.01" class="form-control" id="calculation_value" name="calculation_value" required>
            <div class="form-text">E.g. enter 5000 for fixed amount or 10 for 10%</div>
        </div>

        <button type="submit" id="submitBtn" class="btn btn-primary">Add Allowance</button>
        <a href="allowances.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
<script>
    $(document).ready(function () {
        $('form').submit(function (e) {
            e.preventDefault();
            const form = $(this);

            $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');

            $.ajax({
                url: "add_allowance_handler.php",
                type: "POST",
                data: form.serialize(),
                dataType: "json",
                success: function (res) {
                    if (res.status === 'success') {
                        Swal.fire("Success", res.message, "success").then(() => {
                            window.location.href = "allowances.php";
                        });
                    } else {
                        Swal.fire("Error", res.message, "error");
                        $('#submitBtn').prop('disabled', false).html('<i class="dw dw-add"></i> Add Allowance');
                    }
                },
                error: function () {
                    Swal.fire("Error", "An unexpected error occurred.", "error");
                    $('#submitBtn').prop('disabled', false).html('<i class="dw dw-add"></i> Add Allowance');
                }
            });
        });
    });
</script>