<?php
$page_title = 'View Donations';
include('includes/header.html');
require('includes/mysqli_connect.php');

echo '<div id="content1">'; // Start content container

$q = "SELECT u.first_name, u.last_name, d.item_type, d.description, d.donation_date 
      FROM donations d JOIN users u ON d.user_id = u.user_id 
      ORDER BY d.donation_date DESC";
$r = mysqli_query($dbc, $q);

if ($r && mysqli_num_rows($r) > 0) {
    echo '<h1>View Donations</h1>';
    echo '<table border="1" cellpadding="10">
            <tr>
                <th>Item Type</th>
                <th>Description</th>
                <th>Donation Date</th>
            </tr>';
    while ($row = mysqli_fetch_assoc($r)) {
        echo '<tr>
                <td>' . ucfirst($row['item_type']) . '</td>
                <td>' . $row['description'] . '</td>
                <td>' . $row['donation_date'] . '</td>
              </tr>';
    }
    echo '</table>';
} else {
    // Display the message without borders
    echo '<p class="message">No donations found.</p>';
}

echo '</div>'; // Close content container

mysqli_close($dbc);
include('includes/footer.html');
?>
