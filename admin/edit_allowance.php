<?php
require_once 'include/header.php';

$allowance_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($allowance_id <= 0) {
    echo "<div class='alert alert-danger'>Invalid allowance ID.</div>";
    require_once 'include/footer.php';
    exit;
}

// Fetch allowance from database
$stmt = $mysqli->prepare("SELECT * FROM allowance_types WHERE allowance_id = ?");
$stmt->bind_param('i', $allowance_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'>Allowance not found.</div>";
    require_once 'include/footer.php';
    exit;
}

$allowance = $result->fetch_assoc();
?>

<div class="main-container mt-4">
    <h4 class="mb-3">Edit Allowance Type</h4>

    <form id="editAllowanceForm" method="post" action="edit_allowance_handler.php">
        <input type="hidden" name="id" value="<?= $allowance['allowance_id'] ?>">

        <div class="mb-3">
            <label for="allowance_name" class="form-label">Allowance Name</label>
            <input type="text" class="form-control" id="allowance_name" name="allowance_name" value="<?= htmlspecialchars($allowance['allowance_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="calculation_type" class="form-label">Calculation Type</label>
            <select class="form-select form-control" id="calculation_type" name="calculation_type" required>
                <option value="">-- Select Type --</option>
                <option value="fixed" <?= $allowance['calculation_type'] === 'fixed' ? 'selected' : '' ?>>Fixed</option>
                <option value="percentage" <?= $allowance['calculation_type'] === 'percentage' ? 'selected' : '' ?>>Percentage</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="calculation_value" class="form-label">Calculation Value</label>
            <input type="number" step="0.01" class="form-control" id="calculation_value" name="calculation_value" value="<?= $allowance['calculation_value'] ?>" required>
            <div class="form-text">E.g. enter 5000 for fixed amount or 10 for 10%</div>
        </div>

        <button type="submit" id="submitBtn" class="btn btn-primary">Update Allowance</button>
        <a href="allowances.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#editAllowanceForm').submit(function (e) {
            e.preventDefault();
            const form = $(this);

            $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');

            $.ajax({
                url: "edit_allowance_handler.php",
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
                        $('#submitBtn').prop('disabled', false).html('Update Allowance');
                    }
                },
                error: function () {
                    Swal.fire("Error", "An unexpected error occurred.", "error");
                    $('#submitBtn').prop('disabled', false).html('Update Allowance');
                }
            });
        });
    });
</script>
