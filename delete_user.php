<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

require('includes/mysqli_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && is_numeric($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // Prevent admin from deleting their own account
    if ($user_id == $_SESSION['user_id']) {
        header('Location: admin_dashboard.php?msg=Cannot+delete+your+own+account');
        exit();
    }

    $q = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($dbc, $q);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: admin_dashboard.php?msg=User+Deleted');
    } else {
        echo '<p class="error">Error deleting the user.</p>';
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($dbc);
?>
