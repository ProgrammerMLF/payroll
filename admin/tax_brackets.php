<?php
require_once 'include/header.php';

// Fetch all tax brackets
$query = "SELECT * FROM tax_brackets";
$result = $mysqli->query($query);
?>

<div class="main-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tax Brackets</h4>
        <a href="add_tax_bracket_form.php" class="btn btn-success">
            <i class="fa fa-plus"></i> Add Tax Bracket
        </a>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Minimum salary (₦)</th>
                        <th>Maximum salary (₦)</th>
                        <th>Tax Rate (%)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sn = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $sn++; ?></td>
                            <td><?= number_format($row['min_salary'], 2); ?></td>
                            <td><?= number_format($row['max_salary'], 2); ?></td>
                            <td><?= number_format($row['tax_rate'], 2); ?></td>
                            <td>
                                <a href="edit_tax_bracket.php?id=<?= $row['tax_bracket_id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="delete_tax_bracket.php?id=<?= $row['tax_bracket_id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this bracket?');">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No tax brackets defined yet.</div>
    <?php endif; ?>
</div>

<?php require_once 'include/footer.php'; ?>
