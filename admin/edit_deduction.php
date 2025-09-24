<?php
require_once 'include/header.php';

// Get ID from URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>window.location.href='deductions.php';</script>";
    exit;
}

// Fetch current data
$stmt = $mysqli->prepare("SELECT * FROM deduction_types WHERE deduction_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$deduction = $result->fetch_assoc();
$stmt->close();

if (!$deduction) {
    echo "<script>window.location.href='deductions.php';</script>";
    exit;
}

$name = $deduction['deduction_name'];
$type = $deduction['calculation_type'];
$value = $deduction['calculation_value'];
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['deduction_name']);
    $type = $_POST['calculation_type'] ?? '';
    $value = $_POST['calculation_value'];

    // Validation
    if (empty($name)) $errors[] = 'Deduction name is required.';
    if (!in_array($type, ['fixed', 'percentage'])) $errors[] = 'Invalid calculation type.';
    if (!is_numeric($value) || $value < 0) $errors[] = 'Calculation value must be a non-negative number.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE deduction_types SET deduction_name = ?, calculation_type = ?, calculation_value = ? WHERE deduction_id = ?");
        $stmt->bind_param("ssdi", $name, $type, $value, $id);
        if ($stmt->execute()) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Deduction type updated successfully.',
                    confirmButtonText: 'OK'
                }).then(() => window.location.href = 'deductions.php');
            </script>";
            exit;
        } else {
            $errors[] = 'Database error: ' . $mysqli->error;
        }
        $stmt->close();
    }
}
?>

<div class="main-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Edit Deduction Type</h4>
        <a href="deductions.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="card card-body shadow-sm">
        <div class="mb-3">
            <label for="deduction_name" class="form-label">Deduction Name</label>
            <input type="text" name="deduction_name" id="deduction_name" class="form-control" value="<?= htmlspecialchars($name); ?>" required>
        </div>

        <div class="mb-3">
            <label for="calculation_type" class="form-label">Calculation Type</label>
            <select name="calculation_type" id="calculation_type" class="form-select form-control" required>
                <option value="">-- Select Type --</option>
                <option value="fixed" <?= $type === 'fixed' ? 'selected' : ''; ?>>Fixed</option>
                <option value="percentage" <?= $type === 'percentage' ? 'selected' : ''; ?>>Percentage</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="calculation_value" class="form-label">Calculation Value</label>
            <input type="number" step="0.01" name="calculation_value" id="calculation_value" class="form-control" value="<?= htmlspecialchars($value); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Deduction</button>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
