<?php
require "include/session.php";

if (!isset($_GET['id'])) {
?>
    <script>
        alert("Invalid selection");
        window.history.back();
    </script>
    <?php
} else {
    $id = $_GET['id'];

    try {
        $query = $mysqli->prepare("delete from allowance_types where allowance_id = ?");
        $query->bind_param("i", $id);
        if ($query->execute()) {
    ?>
            <script>
                alert("Successfully deleted");
                window.history.back();
            </script>
        <?php
        } else {
        ?>
            <script>
                alert("Please try again later");
                window.history.back();
            </script>
        <?php
        }
    } catch (Exception $exception) {
        ?>
        <script>
            alert("Check database config ");
            window.history.back();
        </script>
<?php
    }
}

?>