<?php
require_once 'include/header.php';

// Add Payroll Period
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_period'])) {
    $month = (int) $_POST['month'];
    $year = (int) $_POST['year'];

    // Check for duplicates
    $stmt = $mysqli->prepare("SELECT * FROM payroll_periods WHERE month = ? AND year = ?");
    $stmt->bind_param("ii", $month, $year);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $error = "Payroll period for $month/$year already exists.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO payroll_periods (month, year) VALUES (?, ?)");
        $stmt->bind_param("ii", $month, $year);
        $stmt->execute();
        $success = "Payroll period added successfully.";
    }
}

// Delete Payroll Period
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $mysqli->prepare("DELETE FROM payroll_periods WHERE period_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: payroll_periods.php");
    exit;
}

// Fetch All Periods
$periods = $mysqli->query("SELECT * FROM payroll_periods ORDER BY year DESC, month DESC");
?>

<div class="main-container">
    <h2>Payroll Periods</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3 mb-4">
        <input type="hidden" name="add_period" value="1">
        <div class="col-md-3">
            <label for="month" class="form-label">Month</label>
            <select name="month" id="month" class="form-select form-control" required>
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $monthName = date("F", mktime(0, 0, 0, $m, 10));
                    echo "<option value=\"$m\">$monthName</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="year" class="form-label">Year</label>
            <input type="number" name="year" id="year" class="form-control" value="<?= date('Y') ?>" required>
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary">Add Period</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Month</th>
                <th>Year</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $periods->fetch_assoc()): ?>
                <tr>
                    <td><?= date("F", mktime(0, 0, 0, $row['month'], 10)) ?></td>
                    <td><?= $row['year'] ?></td>
                    <td><?= $row['is_processed'] ? 'Processed' : 'Not Processed' ?></td>
                    <td>
                        <a href="payroll_periods.php?delete=<?= $row['period_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</div>
</body>
</html>
