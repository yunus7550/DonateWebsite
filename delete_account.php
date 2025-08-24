<?php
session_start();
$page_title = 'Delete Account';
include('includes/header.html');
require('mysqli_connect.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $q = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($dbc, $q);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);

    if (mysqli_stmt_execute($stmt)) {
        session_destroy();
        header('Location: index.php');
    } else {
        echo '<p class="error">Error: ' . mysqli_error($dbc) . '</p>';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    exit();
}
?>

<h1>Delete Account</h1>
<p>Are you sure you want to delete your account? This action cannot be undone.</p>
<form action="delete_account.php" method="post">
    <p><input type="submit" value="Delete Account"></p>
</form>

<?php include('includes/footer.html'); ?>
