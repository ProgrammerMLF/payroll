<?php
require 'include/header.php';

// Fetch all employees ordered by creation date
$stmt = $mysqli->prepare("SELECT * FROM employees ORDER BY created_at DESC");
$stmt->execute();
$employees = $stmt->get_result();
?>

<div class="main-container">
    <div class="pd-20">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="text-blue h4">Manage Employees</h4>
            <div>
                <a href="add_user.php" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Employee
                </a>
            </div>
        </div>

        <div class="card-box mb-30">
            <div class="pb-20">
                <div class="table-responsive">
                    <table class="table table-striped table-hover nowrap" id="employees-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Job Title</th>
                                <th>Joined</th>
                                <th>Salary</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($emp = $employees->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($emp['full_name']) ?></td>
                                    <td><?= htmlspecialchars($emp['department']) ?></td>
                                    <td><?= htmlspecialchars($emp['job_title']) ?></td>
                                    <td>
                                        <div><?= date('M d, Y', strtotime($emp['date_of_joining'])) ?></div>
                                        <div class="text-muted small"><?= date('h:i A', strtotime($emp['created_at'])) ?></div>
                                    </td>
                                    <td>₦<?= number_format($emp['basic_salary'], 2) ?></td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="edit_employee.php?id=<?= $emp['employee_id'] ?>" class="dropdown-item">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="delete_employee.php?id=<?= $emp['employee_id'] ?>" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this employee?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'include/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#employees-table').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip>',
            pageLength: 25,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search employees...",
                lengthMenu: "Show _MENU_ employees",
                info: "Showing _START_ to _END_ of _TOTAL_ employees",
                infoEmpty: "No employees found",
                infoFiltered: "(filtered from _MAX_ total records)"
            },
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 2, targets: -1 },
                { responsivePriority: 3, targets: 1 }
            ]
        });
    });
</script>
