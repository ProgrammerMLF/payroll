<?php
require_once 'include/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errors = [];
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $min_salary = floatval($_POST['min_salary']);
    $max_salary = floatval($_POST['max_salary']);
    $tax_rate = floatval($_POST['tax_rate']);

    if ($min_salary < 0 || $max_salary < 0 || $tax_rate < 0 || $tax_rate > 100) {
        $errors[] = "Invalid values provided.";
    } elseif ($min_salary > $max_salary) {
        $errors[] = "Minimum salary cannot be greater than maximum salary.";
    } else {
        $stmt = $mysqli->prepare("UPDATE tax_brackets SET min_salary = ?, max_salary = ?, tax_rate = ? WHERE tax_bracket_id = ?");
        $stmt->bind_param("dddi", $min_salary, $max_salary, $tax_rate, $id);

        if ($stmt->execute()) {
            $success = "Tax bracket updated successfully.";
        } else {
            $errors[] = "Failed to update tax bracket.";
        }
        $stmt->close();
    }
}

// Fetch current tax bracket data
$stmt = $mysqli->prepare("SELECT * FROM tax_brackets WHERE tax_bracket_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$tax = $result->fetch_assoc();
$stmt->close();

if (!$tax) {
    echo "<div class='alert alert-danger'>Tax bracket not found.</div>";
    require_once 'include/footer.php';
    exit;
}
?>

<div class="main-container mt-4">
    <h4 class="mb-3">Edit Tax Bracket</h4>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php elseif ($success): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="mb-3">
            <label for="min_salary" class="form-label">Minimum salary</label>
            <input type="number" step="0.01" class="form-control" id="min_salary" name="min_salary" value="<?= htmlspecialchars($tax['min_salary']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="max_salary" class="form-label">Maximum salary</label>
            <input type="number" step="0.01" class="form-control" id="max_salary" name="max_salary" value="<?= htmlspecialchars($tax['max_salary']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="tax_rate" class="form-label">Tax Rate (%)</label>
            <input type="number" step="0.01" class="form-control" id="tax_rate" name="tax_rate" value="<?= htmlspecialchars($tax['tax_rate']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Bracket</button>
        <a href="tax_brackets.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
