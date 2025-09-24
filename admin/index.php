<?php
require 'include/header.php';

// Dashboard statistics
$totalEmployees = $mysqli->query("SELECT COUNT(*) FROM employees")->fetch_row()[0];
$totalPayrollRecords = $mysqli->query("SELECT COUNT(*) FROM employee_payroll")->fetch_row()[0];
$totalPayrollPeriods = $mysqli->query("SELECT COUNT(*) FROM payroll_periods WHERE is_processed = 1")->fetch_row()[0];
$totalAllowances = $mysqli->query("SELECT IFNULL(SUM(amount), 0) FROM payroll_allowances")->fetch_row()[0];
$totalDeductions = $mysqli->query("SELECT IFNULL(SUM(amount), 0) FROM payroll_deductions")->fetch_row()[0];
$totalNetPay = $mysqli->query("SELECT IFNULL(SUM(net_pay), 0) FROM employee_payroll")->fetch_row()[0];

// Recent employees
$stmt = $mysqli->prepare("SELECT employee_id, full_name, department, job_title, date_of_joining FROM employees ORDER BY date_of_joining DESC LIMIT 5");
$stmt->execute();
$recentEmployees = $stmt->get_result();

// Recent payroll periods
$stmt = $mysqli->prepare("SELECT p.period_id, p.month, p.year, COUNT(ep.payroll_id) as payroll_count 
                         FROM payroll_periods p 
                         LEFT JOIN employee_payroll ep ON p.period_id = ep.period_id 
                         GROUP BY p.period_id 
                         ORDER BY p.year DESC, p.month DESC 
                         LIMIT 5");
$stmt->execute();
$recentPeriods = $stmt->get_result();

// Department distribution
$stmt = $mysqli->prepare("SELECT department, COUNT(*) as count FROM employees GROUP BY department");
$stmt->execute();
$departmentData = $stmt->get_result();
?>

<div class="main-container">
    <div class="pd-ltr-20">
        <div class="row">
            <div class="col-xl-12 mb-30">
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="page-title">Payroll Dashboard</h3>
                            <p class="page-text">Welcome back, Admin! Here's what's happening with your payroll system.</p>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <div class="d-inline-block mr-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input class="form-control date-picker" placeholder="Select Date" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Stat Cards -->
            <div class="col-xl-3 col-lg-3 col-md-6 mb-30">
                <div class="card-box stat-card shadow-sm">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h5 class="stat-title">Employees</h5>
                        <h2 class="stat-number"><?= $totalEmployees ?></h2>
                        <div class="stat-change text-success">
                            <i class="fas fa-arrow-up"></i> 5.2% from last month
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 mb-30">
                <div class="card-box stat-card shadow-sm">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div class="stat-content">
                        <h5 class="stat-title">Payroll Records</h5>
                        <h2 class="stat-number"><?= $totalPayrollRecords ?></h2>
                        <div class="stat-change text-success">
                            <i class="fas fa-arrow-up"></i> 12.7% from last month
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 mb-30">
                <div class="card-box stat-card shadow-sm">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h5 class="stat-title">Processed Periods</h5>
                        <h2 class="stat-number"><?= $totalPayrollPeriods ?></h2>
                        <div class="stat-change text-danger">
                            <i class="fas fa-arrow-down"></i> 2.3% from last month
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 mb-30">
                <div class="card-box stat-card shadow-sm">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-content">
                        <h5 class="stat-title">Total Net Pay</h5>
                        <h2 class="stat-number">$<?= number_format($totalNetPay, 2) ?></h2>
                        <div class="stat-change text-success">
                            <i class="fas fa-arrow-up"></i> 8.1% from last month
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content Area -->
            <div class="col-xl-12 mb-30">
                <!-- Payroll Summary Chart -->
                <div class="card shadow-sm mb-30">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="card-title mb-0">Payroll Summary</h5>
                            </div>
                            <div class="col-auto">
                                <select class="form-control form-control-sm">
                                    <option>Last 6 Months</option>
                                    <option>This Year</option>
                                    <option>Last Year</option>
                                    <option>Custom Range</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="payrollChart" height="300"></canvas>
                    </div>
                </div>

                <!-- Recent Payroll Periods -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="card-title mb-0">Recent Payroll Periods</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Period</th>
                                        <th>Status</th>
                                        <th>Employees</th>
                                        <th>Total Net Pay</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($recentPeriods->num_rows > 0): ?>
                                        <?php while ($period = $recentPeriods->fetch_assoc()): 
                                            $periodName = date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year']));
                                            $stmt = $mysqli->prepare("SELECT SUM(net_pay) as total FROM employee_payroll WHERE period_id = ?");
                                            $stmt->bind_param("i", $period['period_id']);
                                            $stmt->execute();
                                            $total = $stmt->get_result()->fetch_assoc()['total'];
                                            $stmt->close();
                                        ?>
                                            <tr>
                                                <td><?= $periodName ?></td>
                                                <td><span class="badge badge-success">Processed</span></td>
                                                <td><?= $period['payroll_count'] ?></td>
                                                <td> =N=<?= number_format($total ?? 0, 2) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No payroll periods found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<?php require 'include/footer.php'; ?>

<?php
// Helper function to generate random colors for charts
function getRandomColor() {
    $colors = ['#6366F1', '#10B981', '#3B82F6', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316', '#64748B'];
    return $colors[array_rand($colors)];
}
?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Payroll Summary Chart
    const payrollCtx = document.getElementById('payrollChart').getContext('2d');
    const payrollChart = new Chart(payrollCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [
                {
                    label: 'Gross Pay',
                    data: [120000, 125000, 130000, 135000, 140000, 145000],
                    backgroundColor: '#6366F1',
                    borderColor: '#6366F1',
                    borderWidth: 1
                },
                {
                    label: 'Net Pay',
                    data: [95000, 98000, 102000, 105000, 110000, 115000],
                    backgroundColor: '#10B981',
                    borderColor: '#10B981',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += '$' + context.parsed.y.toLocaleString();
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });

    // Department Distribution Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    const deptChart = new Chart(deptCtx, {
        type: 'doughnut',
        data: {
            labels: [
                <?php 
                $departmentData->data_seek(0); // Reset pointer
                while ($dept = $departmentData->fetch_assoc()): 
                    echo "'" . htmlspecialchars($dept['department']) . "',";
                endwhile; 
                ?>
            ],
            datasets: [{
                data: [
                    <?php 
                    $departmentData->data_seek(0); // Reset pointer
                    while ($dept = $departmentData->fetch_assoc()): 
                        echo $dept['count'] . ",";
                    endwhile; 
                    ?>
                ],
                backgroundColor: [
                    <?php 
                    $departmentData->data_seek(0); // Reset pointer
                    while ($dept = $departmentData->fetch_assoc()): 
                        echo "'" . getRandomColor() . "',";
                    endwhile; 
                    ?>
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            cutout: '70%'
        }
    });
});
</script>