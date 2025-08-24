<?php
session_start();
$page_title = 'Register';
include('includes/header.html');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require('includes/mysqli_connect.php');
    $errors = [];

    $fn = !empty($_POST['first_name']) ? trim($_POST['first_name']) : $errors[] = 'Enter your first name.';
    $ln = !empty($_POST['last_name']) ? trim($_POST['last_name']) : $errors[] = 'Enter your last name.';
    $email = !empty($_POST['email']) ? trim($_POST['email']) : $errors[] = 'Enter your email.';
    $pass1 = !empty($_POST['pass1']) ? $_POST['pass1'] : $errors[] = 'Enter your password.';
    $pass2 = ($_POST['pass1'] === $_POST['pass2']) ? $_POST['pass1'] : $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $hashed_password = password_hash($pass1, PASSWORD_DEFAULT);
        $q = "INSERT INTO users (first_name, last_name, email, password) VALUES ('$fn', '$ln', '$email', '$hashed_password')";
        $r = mysqli_query($dbc, $q);

        if ($r) {
            echo '<h1>Thank you for registering!</h1>';
        } else {
            echo '<h1>System Error</h1>';
        }
        mysqli_close($dbc);
        exit();
    } else {
        foreach ($errors as $msg) {
            echo "<p>$msg</p>";
        }
    }
}
?>
<h1>Register</h1>
<form action="register.php" method="post">
    <p>First Name: <input type="text" name="first_name"></p>
    <p>Last Name: <input type="text" name="last_name"></p>
    <p>Email: <input type="email" name="email"></p>
    <p>Password: <input type="password" name="pass1"></p>
    <p>Confirm Password: <input type="password" name="pass2"></p>
    <p><input type="submit" value="Register"></p>
</form>
<?php include('includes/footer.html'); ?>
