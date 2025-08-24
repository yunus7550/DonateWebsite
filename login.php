<?php
session_start();
$page_title = 'Login';
include('includes/header.html');
require('includes/mysqli_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];

    $email = !empty($_POST['email']) ? trim($_POST['email']) : $errors[] = 'Enter your email.';
    $password = !empty($_POST['password']) ? trim($_POST['password']) : $errors[] = 'Enter your password.';

    if (empty($errors)) {
        // Prepare the query
        $q = "SELECT user_id, first_name, role, password FROM users WHERE email='$email'";
        $r = mysqli_query($dbc, $q);

        if ($r && mysqli_num_rows($r) > 0) {
            $row = mysqli_fetch_array($r, MYSQLI_ASSOC);

            // Verify the password
            if (password_verify($password, $row['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['first_name'] = $row['first_name'];
                $_SESSION['role'] = $row['role'];

                // Redirect based on role
                if ($row['role'] == 'admin') {
                    header('Location: admin_dashboard.php');
                } else {
                    header('Location: donate.php');
                }
                exit();
            } else {
                echo '<p class="error">Invalid email or password.</p>';
            }
        } else {
            echo '<p class="error">Invalid email or password.</p>';
        }
    } else {
        foreach ($errors as $msg) {
            echo "<p>$msg</p>";
        }
    }
}
?>
<h1>Login</h1>
<form action="login.php" method="post">
    <p>Email: <input type="email" name="email"></p>
    <p>Password: <input type="password" name="password"></p>
    <p><input type="submit" value="Login"></p>
</form>
<?php include('includes/footer.html'); ?>
