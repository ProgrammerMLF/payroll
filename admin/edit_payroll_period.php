<?php
require_once 'include/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ID.");
}

$period_id = intval($_GET['id']);
$success = $error = '';

// Fetch existing data
$stmt = $mysqli->prepare("SELECT * FROM payroll_periods WHERE period_id = ?");
$stmt->bind_param("i", $period_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Payroll period not found.");
}

$row = $result->fetch_assoc();

// Handle update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $month = intval($_POST['month']);
    $year = intval($_POST['year']);

    if ($month < 1 || $month > 12 || $year < 2000) {
        $error = "Invalid month or year.";
    } else {
        $stmt = $mysqli->prepare("UPDATE payroll_periods SET month = ?, year = ? WHERE period_id = ?");
        $stmt->bind_param("iii", $month, $year, $period_id);
        if ($stmt->execute()) {
            $success = "Payroll period updated successfully.";
            // Refresh data
            $row['month'] = $month;
            $row['year'] = $year;
        } else {
            $error = "Error updating payroll period: ";
        }
    }
}
?>

<div class="main-container mt-4">
    <h4>Edit Payroll Period</h4>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="mt-3">
        <div class="mb-3">
            <label for="month" class="form-label">Month</label>
            <select name="month" id="month" class="form-select form-control" required>
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $selected = ($row['month'] == $m) ? 'selected' : '';
                    echo "<option value=\"$m\" $selected>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Year</label>
            <input type="number" name="year" id="year" class="form-control" value="<?= htmlspecialchars($row['year']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Period</button>
        <a href="payroll_periods.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
