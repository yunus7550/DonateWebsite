<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

require('includes/mysqli_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donation_id']) && is_numeric($_POST['donation_id'])) {
    $donation_id = $_POST['donation_id'];

    $q = "DELETE FROM donations WHERE donation_id = ?";
    $stmt = mysqli_prepare($dbc, $q);
    mysqli_stmt_bind_param($stmt, 'i', $donation_id);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: admin_dashboard.php?msg=Donation+Deleted');
    } else {
        echo '<p class="error">Error deleting the donation.</p>';
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($dbc);
?>
