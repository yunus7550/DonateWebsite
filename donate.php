<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$page_title = 'Donate';
include('includes/header.html');
require('includes/mysqli_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    $item = !empty($_POST['item']) ? $_POST['item'] : $errors[] = 'Select an item to donate.';
    $quantity = !empty($_POST['quantity']) ? (int)$_POST['quantity'] : $errors[] = 'Enter the quantity.';

    if (empty($errors)) {
    $user_id = $_SESSION['user_id'];
    $item_type = $_POST['item']; // Assuming 'item' corresponds to 'item_type'
    $description = "Quantity: $quantity"; // Or another appropriate description

    $q = "INSERT INTO donations (user_id, item_type, description) VALUES ($user_id, '$item_type', '$description')";
    $r = mysqli_query($dbc, $q);

    if ($r) {
        echo '<h1>Thank you for your donation!</h1>';
    } else {
        echo '<p>System error. Try again later.</p>';
    }
}
}
?>
<h1>Donate</h1>
<form action="donate.php" method="post">
    <p>Item: 
        <select name="item">
            <option value="">--Select--</option>
            <option value="clothes">Clothes</option>
            <option value="food">Food</option>
            <option value="books">Books</option>
        </select>
    </p>
    <p>Quantity: <input type="number" name="quantity"></p>
    <p><input type="submit" value="Donate"></p>
</form>
<?php include('includes/footer.html'); ?>
