<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$page_title = 'Admin Dashboard';
include('includes/header.html');
require('includes/mysqli_connect.php');

// Fetch all donations
$q_donations = "SELECT donations.donation_id, users.first_name, users.last_name, donations.item_type, donations.description, donations.donation_date 
                FROM donations 
                INNER JOIN users ON donations.user_id = users.user_id 
                ORDER BY donations.donation_date ASC";
$r_donations = mysqli_query($dbc, $q_donations);

// Fetch all users
$q_users = "SELECT user_id, first_name, last_name, email, role, registration_date FROM users ORDER BY registration_date ASC";
$r_users = mysqli_query($dbc, $q_users);

echo '<h1>Admin Dashboard</h1>';

// Display Donations
echo '<h2>All Donations</h2>';
if ($r_donations && mysqli_num_rows($r_donations) > 0) {
    echo '<table border="1">
            <tr>
                <th>Donation ID</th>
                <th>Donor Name</th>
                <th>Item Type</th>
                <th>Description</th>
                <th>Date</th>
                <th>Action</th>
            </tr>';
    while ($row = mysqli_fetch_array($r_donations, MYSQLI_ASSOC)) {
        echo '<tr>
                <td>' . $row['donation_id'] . '</td>
                <td>' . $row['first_name'] . ' ' . $row['last_name'] . '</td>
                <td>' . $row['item_type'] . '</td>
                <td>' . $row['description'] . '</td>
                <td>' . $row['donation_date'] . '</td>
                <td>
                    <form action="delete_donation.php" method="post" style="display:inline;">
                        <input type="hidden" name="donation_id" value="' . $row['donation_id'] . '">
                        <input type="submit" value="Delete">
                    </form>
                </td>
              </tr>';
    }
    echo '</table>';
} else {
    echo '<p>No donations found.</p>';
}

// Display Users
echo '<h2>All Users</h2>';
if ($r_users && mysqli_num_rows($r_users) > 0) {
    echo '<table border="1">
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registration Date</th>
                <th>Action</th>
            </tr>';
    while ($row = mysqli_fetch_array($r_users, MYSQLI_ASSOC)) {
        echo '<tr>
                <td>' . $row['user_id'] . '</td>
                <td>' . $row['first_name'] . ' ' . $row['last_name'] . '</td>
                <td>' . $row['email'] . '</td>
                <td>' . ucfirst($row['role']) . '</td>
                <td>' . $row['registration_date'] . '</td>
                <td>
                    <form action="delete_user.php" method="post" style="display:inline;">
                        <input type="hidden" name="user_id" value="' . $row['user_id'] . '">
                        <input type="submit" value="Delete">
                    </form>
                </td>
              </tr>';
    }
    echo '</table>';
} else {
    echo '<p>No users found.</p>';
}

include('includes/footer.html');
?>
