<?php
require_once 'include/header.php';

// Fetch distinct payroll periods for the filter
$periods = $mysqli->query("SELECT * FROM payroll_periods");

// Check if filter is applied
$filter_period = $_GET['period_id'] ?? null;
$where_clause = $filter_period ? "WHERE ep.period_id = $filter_period" : "";
?>

<div class="main-container mt-4">
    <h3>Payroll Reports</h3>

    <form method="get" class="mb-3">
        <label for="period_id">Filter by Payroll Period:</label>
        <select name="period_id" id="period_id" onchange="this.form.submit()" class="form-select form-control" style="width: 250px;">
            <option value="">-- All Periods --</option>
            <?php while ($row = $periods->fetch_assoc()): ?>
                <option value="<?= $row['period_id'] ?>" <?= ($filter_period == $row['period_id']) ? 'selected' : '' ?>>
                    <?= date("F", mktime(0, 0, 0, $row['month'], 10)) . " " . $row['year'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payroll Period</th>
                <th>Total Gross Pay</th>
                <th>Total Allowances</th>
                <th>Total Deductions</th>
                <th>Total Tax</th>
                <th>Total Net Pay</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "
                SELECT 
                    pp.month, pp.year,
                    SUM(ep.gross_pay) AS total_gross,
                    SUM(ep.total_allowances) AS total_allowances,
                    SUM(ep.total_deductions) AS total_deductions,
                    SUM(ep.total_tax) AS total_tax,
                    SUM(ep.net_pay) AS total_net
                FROM employee_payroll ep
                JOIN payroll_periods pp ON ep.period_id = pp.period_id
                $where_clause
                GROUP BY pp.month, pp.year
                ORDER BY pp.year DESC, pp.month DESC
            ";

            $result = $mysqli->query($sql);
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= date("F", mktime(0, 0, 0, $row['month'], 10)) . " " . $row['year'] ?></td>
                    <td>₦<?= number_format($row['total_gross'], 2) ?></td>
                    <td>₦<?= number_format($row['total_allowances'], 2) ?></td>
                    <td>₦<?= number_format($row['total_deductions'], 2) ?></td>
                    <td>₦<?= number_format($row['total_tax'], 2) ?></td>
                    <td>₦<?= number_format($row['total_net'], 2) ?></td>
                </tr>
            <?php endwhile; else: ?>
                <tr><td colspan="6" class="text-center">No payroll data available.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'include/footer.php'; ?>
