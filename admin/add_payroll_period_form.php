<?php
require_once 'include/header.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $month = (int) ($_POST['month'] ?? 0);
    $year = (int) ($_POST['year'] ?? 0);

    // Validate input
    if ($month < 1 || $month > 12) {
        $errors[] = "Invalid month selected.";
    }

    if ($year < 2000 || $year > 2100) {
        $errors[] = "Invalid year selected.";
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO payroll_periods (month, year) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ii", $month, $year);
            if ($stmt->execute()) {
                $success = "Payroll period for $month/$year added successfully.";
            } else {
                if ($mysqli->errno === 1062) {
                    $errors[] = "Payroll period for $month/$year already exists.";
                } else {
                    $errors[] = "Database error: " . $stmt->error;
                }
            }
            $stmt->close();
        } else {
            $errors[] = "Database connection error: " . $mysqli->error;
        }
    }
}
?>

<div class="main-container mt-4">
    <h4 class="mb-3">Add Payroll Period</h4>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="mb-3">
            <label for="month" class="form-label">Month</label>
            <select name="month" id="month" class="form-select form-control" required>
                <option value="">Select Month</option>
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= (isset($_POST['month']) && (int)$_POST['month'] === $m) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Year</label>
            <select name="year" id="year" class="form-select form-control" required>
                <option value="">Select Year</option>
                <?php
                $current_year = date('Y');
                for ($y = $current_year - 2; $y <= $current_year + 3; $y++): ?>
                    <option value="<?= $y ?>" <?= (isset($_POST['year']) && (int)$_POST['year'] === $y) ? 'selected' : '' ?>>
                        <?= $y ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Add Payroll Period</button>
        <a href="payroll_periods.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
