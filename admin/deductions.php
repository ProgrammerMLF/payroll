<?php
require_once 'include/header.php';

// Fetch all deduction types
$sql = "SELECT * FROM deduction_types ORDER BY deduction_id DESC";
$result = $mysqli->query($sql);
?>

<div class="main-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Manage Deduction Types</h4>
        <a href="add_deduction_form.php" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Deduction
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Deduction Name</th>
                    <th>Calculation Type</th>
                    <th>Calculation Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $sn = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $sn++; ?></td>
                            <td><?= htmlspecialchars($row['deduction_name']); ?></td>
                            <td><?= ucfirst($row['calculation_type']); ?></td>
                            <td>
                                <?= ($row['calculation_type'] == 'percentage') 
                                    ? $row['calculation_value'] . '%' 
                                    : '₦' . number_format($row['calculation_value'], 2); ?>
                            </td>
                            <td>
                                <a href="edit_deduction.php?id=<?= $row['deduction_id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $row['deduction_id']; ?>)">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No deductions found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'include/footer.php'; ?>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "This deduction type will be deleted permanently.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "delete_deduction.php?id=" + id;
            }
        });
    }
</script>
