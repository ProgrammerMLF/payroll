<?php
require_once 'include/header.php';

$payroll_id = intval($_GET['id'] ?? 0);

if (!$payroll_id) {
    die("Invalid payslip ID.");
}

// Fetch payslip details
$sql = "SELECT ep.*, e.*, pp.month, pp.year 
        FROM employee_payroll ep
        JOIN employees e ON ep.employee_id = e.employee_id
        JOIN payroll_periods pp ON ep.period_id = pp.period_id
        WHERE ep.payroll_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $payroll_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Payslip not found.");
}

$payslip = $result->fetch_assoc();
?>

<div class="main-container mt-5" id="payslip-content">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Payslip for <?= htmlspecialchars($payslip['full_name']) ?></h4>
        </div>
        <div class="card-body">

            <div class="mb-4">
                <strong>Employee:</strong> <?= htmlspecialchars($payslip['full_name']) ?><br>
                <strong>Month:</strong> <?= date('F', mktime(0, 0, 0, $payslip['month'], 10)) ?> <?= $payslip['year'] ?>
            </div>

            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Description</th>
                        <th>Amount (₦)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td><?= number_format($payslip['basic_salary_at_run'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Total Allowances</td>
                        <td><?= number_format($payslip['total_allowances'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Total Deductions</td>
                        <td><?= number_format($payslip['total_deductions'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Tax</td>
                        <td><?= number_format($payslip['total_tax'], 2) ?></td>
                    </tr>
                    <tr class="table-primary">
                        <td><strong>Gross Pay</strong></td>
                        <td><strong><?= number_format($payslip['gross_pay'], 2) ?></strong></td>
                    </tr>
                    <tr class="table-success">
                        <td><strong>Net Pay</strong></td>
                        <td><strong><?= number_format($payslip['net_pay'], 2) ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="text-end">
                <button class="btn btn-secondary" onclick="window.print()">🖨️ Print Payslip</button>
                <a href="payslips.php" class="btn btn-dark">← Back</a>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
