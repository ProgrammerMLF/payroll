<?php
require_once 'include/header.php';

// Fetch payroll periods
$sql = "SELECT * FROM payroll_periods ORDER BY year DESC, month DESC";
$result = $mysqli->query($sql);
?>

<div class="main-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Payroll Periods</h4>
        <a href="add_payroll_period_form.php" class="btn btn-primary">Add Payroll Period</a>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Month</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sn = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $sn++ ?></td>
                            <td><?= date('F', mktime(0, 0, 0, $row['month'], 1)) ?></td>
                            <td><?= $row['year'] ?></td>
                            <td>
                                <?= $row['is_processed'] ? '<span class="badge bg-success">Processed</span>' : '<span class="badge bg-warning text-dark">Pending</span>' ?>
                            </td>
                            <td><?= date('Y-m-d H:i:s', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="edit_payroll_period.php?id=<?= $row['period_id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                <form method="post" action="delete_payroll_period.php" onsubmit="return confirm('Are you sure you want to delete this period?');" style="display:inline-block;">
                                    <input type="hidden" name="id" value="<?= $row['period_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No payroll periods found.</div>
    <?php endif; ?>
</div>

<?php require_once 'include/footer.php'; ?>