`<?php
session_start();
$page_title = 'Edit Profile';
include('includes/header.html');
require('includes/mysqli_connect.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$first_name = '';
$last_name = '';
$current_role = '';

// Fetch current user details
$q = "SELECT first_name, last_name, role FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($dbc, $q);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $first_name, $last_name, $current_role);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
} else {
    echo '<p class="error">Error preparing statement: ' . mysqli_error($dbc) . '</p>';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $errors = [];
        $fn = !empty($_POST['first_name']) ? trim($_POST['first_name']) : $errors[] = 'First name is required.';
        $ln = !empty($_POST['last_name']) ? trim($_POST['last_name']) : $errors[] = 'Last name is required.';
        $new_role = $_POST['role'];

        if (empty($errors)) {
            $q = "UPDATE users SET first_name = ?, last_name = ?, role = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($dbc, $q);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'sssi', $fn, $ln, $new_role, $user_id);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['role'] = $new_role; // Update session role
                    echo '<p>Your profile has been updated.</p>';
                } else {
                    echo '<p class="error">Error: ' . mysqli_error($dbc) . '</p>';
                }
                mysqli_stmt_close($stmt);
            } else {
                echo '<p class="error">Error preparing statement: ' . mysqli_error($dbc) . '</p>';
            }
        } else {
            echo '<p>Error(s):</p><ul>';
            foreach ($errors as $msg) echo "<li>$msg</li>";
            echo '</ul>';
        }
    }
}

mysqli_close($dbc);
?>

<h1>Profile</h1>
<form action="profile.php" method="post">
    <p>First Name: <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>"></p>
    <p>Last Name: <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>"></p>
    <p>Role: 
        <select name="role">
            <option value="user" <?php if ($current_role == 'user') echo 'selected'; ?>>User</option>
            <option value="admin" <?php if ($current_role == 'admin') echo 'selected'; ?>>Admin</option>
            <!-- Add more roles as needed -->
        </select>
    </p>
    <p><input type="submit" name="update" value="Update"></p>
</form>

<?php include('includes/footer.html'); ?>
