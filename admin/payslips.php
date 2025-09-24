<?php
require_once 'include/header.php';

$page_title = "Payslips";

// Fetch all processed payrolls
$sql = "SELECT ep.*, e.*, pp.month, pp.year 
        FROM employee_payroll ep
        JOIN employees e ON ep.employee_id = e.employee_id
        JOIN payroll_periods pp ON ep.period_id = pp.period_id
        ORDER BY pp.year DESC, pp.month DESC";

$payslips = $mysqli->query($sql);
?>


<div class="main-container">
    <h3 class="mb-4">Employee Payslips</h3>

    <?php if ($payslips && $payslips->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Employee</th>
                        <th>Month</th>
                        <th>Year</th>
                        <th>Basic Salary</th>
                        <th>Total Allowances</th>
                        <th>Total Deductions</th>
                        <th>Tax</th>
                        <th>Gross Pay</th>
                        <th>Net Pay</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $payslips->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= date('F', mktime(0, 0, 0, $row['month'], 10)) ?></td>
                            <td><?= $row['year'] ?></td>
                            <td>₦<?= number_format($row['basic_salary_at_run'], 2) ?></td>
                            <td>₦<?= number_format($row['total_allowances'], 2) ?></td>
                            <td>₦<?= number_format($row['total_deductions'], 2) ?></td>
                            <td>₦<?= number_format($row['total_tax'], 2) ?></td>
                            <td>₦<?= number_format($row['gross_pay'], 2) ?></td>
                            <td>₦<?= number_format($row['net_pay'], 2) ?></td>
                            <td>
                                <a href="view_payslip.php?id=<?= $row['payroll_id'] ?>" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No payslips found.</div>
    <?php endif; ?>
</div>

<?php include 'include/footer.php'; ?>
