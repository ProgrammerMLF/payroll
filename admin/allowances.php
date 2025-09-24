<?php
require 'include/header.php';

// Fetch all allowances joined with employee names
$query = "
    SELECT * FROM allowance_types ORDER BY created_at DESC
";
$allowances = $mysqli->query($query);
?>

<div class="main-container">
    <div class="pd-20">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="text-blue h4">Manage Allowances</h4>
            <div>
                <a href="add_allowance_form.php" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add Allowance
                </a>
            </div>
        </div>

        <div class="card-box mb-30">
            <div class="pb-20">
                <div class="table-responsive">
                    <table class="table table-striped table-hover nowrap" id="allowances-table">
                        <thead>
                            <tr>
                                <th>Allowance Name</th>
                                <th>Allowance Type</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $allowances->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['allowance_name']) ?></td>
                                    <td><?= htmlspecialchars($row['calculation_type']) ?></td>
                                    <td>₦<?= number_format($row['calculation_value'], 2) ?></td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                                Actions
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="edit_allowance.php?id=<?= $row['allowance_id'] ?>" class="dropdown-item">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="delete_allowance.php?id=<?= $row['allowance_id'] ?>" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this allowance?')">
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
        $('#allowances-table').DataTable({
            responsive: true,
            dom: '<"top"lf>rt<"bottom"ip>',
            pageLength: 25,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search allowances...",
                lengthMenu: "Show _MENU_ allowances",
                info: "Showing _START_ to _END_ of _TOTAL_ allowances",
                infoEmpty: "No allowances found",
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
