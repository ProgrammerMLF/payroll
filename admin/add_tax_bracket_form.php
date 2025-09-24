<?php
require_once 'include/header.php';
?>

<div class="main-container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Add New Tax Bracket</h4>
        <a href="tax_brackets.php" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back to Tax Brackets
        </a>
    </div>

    <form action="add_tax_bracket_handler.php" method="POST" class="row g-3 bg-light p-4 border rounded">
        <div class="col-md-4">
            <label for="min_salary" class="form-label">Minimum salary (₦)</label>
            <input type="number" step="0.01" min="0" class="form-control" id="min_salary" name="min_salary" required>
        </div>

        <div class="col-md-4">
            <label for="max_salary" class="form-label">Maximum salary (₦)</label>
            <input type="number" step="0.01" min="0" class="form-control" id="max_salary" name="max_salary" required>
        </div>

        <div class="col-md-4">
            <label for="tax_rate" class="form-label">Tax Rate (%)</label>
            <input type="number" step="0.01" min="0" max="100" class="form-control" id="tax_rate" name="tax_rate" required>
        </div>

        <div class="col-12 text-end">
            <button type="submit" class="btn btn-success">
                <i class="fa fa-save"></i> Save Bracket
            </button>
        </div>
    </form>
</div>

<?php require_once 'include/footer.php'; ?>
