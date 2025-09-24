<?php
require_once 'include/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $min_salary = floatval($_POST['min_salary']);
    $max_salary = floatval($_POST['max_salary']);
    $tax_rate = floatval($_POST['tax_rate']);

    // Validation: Ensure values make sense
    if ($min_salary < 0 || $max_salary < 0 || $tax_rate < 0 || $tax_rate > 100) {
?>
        <script>
            alert("Invalid values provided.");
            window.history.back();
        </script>
    <?php
    }

    if ($min_salary > $max_salary) {
    ?>
        <script>
            alert("Minimum salary cannot be greater than maximum salary.");
            window.history.back();
        </script>
<?php
    }

    // Insert into tax_brackets table
    $stmt = $mysqli->prepare("INSERT INTO tax_brackets (min_salary, max_salary, tax_rate) VALUES (?, ?, ?)");
    $result = $stmt->execute([$min_salary, $max_salary, $tax_rate]);

    if ($result) {
        ?>
        <script>
            alert("Tax bracket added successfully.");
            window.history.back();
        </script>
<?php
    } else {
        ?>
        <script>
            alert("Failed to add tax bracket.");
            window.history.back();
        </script>
<?php
    }
} else {
    ?>
        <script>
            alert("Invalid request method.");
            window.history.back();
        </script>
<?php
}
