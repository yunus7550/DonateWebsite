<?php
session_start();
$page_title = 'Receive Donations';
include('includes/header.html');
require('includes/mysqli_connect.php');

// Fetch distinct item types and their total quantities
$q = "SELECT item_type, SUM(CAST(SUBSTRING_INDEX(description, ': ', -1) AS UNSIGNED)) AS total_quantity 
      FROM donations 
      GROUP BY item_type";
$r = mysqli_query($dbc, $q);

$items = [];
if ($r && mysqli_num_rows($r) > 0) {
    while ($row = mysqli_fetch_assoc($r)) {
        $items[$row['item_type']] = $row['total_quantity'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_item = $_POST['item'];
    $requested_quantity = (int)$_POST['quantity'];

    if (isset($items[$selected_item]) && $requested_quantity <= $items[$selected_item]) {
        // Deduct the requested quantity from the total
        $items[$selected_item] -= $requested_quantity;

        // Fetch the donations details for the selected item
        $q = "SELECT donation_id, description FROM donations WHERE item_type = ? ORDER BY donation_date DESC";
        $stmt = mysqli_prepare($dbc, $q);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $selected_item);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $donation_id, $description);

            // Store all fetched rows into an array
            $donation_data = [];
            while (mysqli_stmt_fetch($stmt)) {
                $donation_data[] = ['donation_id' => $donation_id, 'description' => $description];
            }
            mysqli_stmt_close($stmt);

            // Process each donation and update quantities
            foreach ($donation_data as $data) {
                if ($requested_quantity <= 0) break;

                preg_match('/Quantity: (\d+)/', $data['description'], $matches);
                $available_quantity = isset($matches[1]) ? (int)$matches[1] : 0;

                if ($available_quantity > 0) {
                    $deduct_quantity = min($requested_quantity, $available_quantity);
                    $new_quantity = $available_quantity - $deduct_quantity;

                    if ($new_quantity > 0) {
                        // Update the description if quantity remains
                        $new_description = "Quantity: $new_quantity";
                        $update_q = "UPDATE donations SET description = ? WHERE donation_id = ?";
                        $update_stmt = mysqli_prepare($dbc, $update_q);
                        if ($update_stmt) {
                            mysqli_stmt_bind_param($update_stmt, 'si', $new_description, $data['donation_id']);
                            mysqli_stmt_execute($update_stmt);
                            mysqli_stmt_close($update_stmt);
                        } else {
                            echo '<div class="error-container"><p class="error">Error preparing update statement: ' . mysqli_error($dbc) . '</p></div>';
                        }
                    } else {
                        // Delete the record if quantity becomes 0
                        $delete_q = "DELETE FROM donations WHERE donation_id = ?";
                        $delete_stmt = mysqli_prepare($dbc, $delete_q);
                        if ($delete_stmt) {
                            mysqli_stmt_bind_param($delete_stmt, 'i', $data['donation_id']);
                            mysqli_stmt_execute($delete_stmt);
                            mysqli_stmt_close($delete_stmt);
                        } else {
                            echo '<div class="error-container"><p class="error">Error preparing delete statement: ' . mysqli_error($dbc) . '</p></div>';
                        }
                    }

                    $requested_quantity -= $deduct_quantity;
                }
            }

            echo '<div class="success-container"><p>Item has been successfully taken and updated in the database.</p></div>';
        } else {
            echo '<div class="error-container"><p class="error">Error preparing select statement: ' . mysqli_error($dbc) . '</p></div>';
        }
    } else {
        echo '<div class="error-container"><p class="error">Requested quantity is not available.</p></div>';
    }
}

mysqli_close($dbc);
?>

<h1>Receive Donations</h1>
<div id="receive-container">
    <form action="receive.php" method="post">
        <p>Item: 
            <select name="item">
                <option value="">--Select--</option>
                <?php
                foreach ($items as $item_type => $total_quantity) {
                    echo '<option value="' . htmlspecialchars($item_type) . '">' . ucfirst($item_type) . ' (Available: ' . $total_quantity . ')</option>';
                }
                ?>
            </select>
        </p>
        <p>Quantity: <input type="number" name="quantity" min="1"></p>
        <p><input type="submit" value="Receive"></p>
    </form>
</div>

<?php include('includes/footer.html'); ?>
