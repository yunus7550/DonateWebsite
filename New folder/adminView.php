<?php

$page_title = 'VIEW AND SEARCH EVENTS';
include ('header_admin.html');

require_once ('database.php'); // Connect to the db.
global $dbc;

// Fetch distinct event names
$query_names = "SELECT DISTINCT name FROM events";
$result_names = mysqli_query($dbc, $query_names);

// Fetch distinct event locations
$query_locations = "SELECT DISTINCT location FROM events";
$result_locations = mysqli_query($dbc, $query_locations);

// Check if the form has been submitted for searching.
$search_query = "";
$bind_types = '';
$bind_values = [];

if (isset($_POST['search'])) {
    $search_name = $_POST['name'];
    $search_date = $_POST['date_time'];
    $search_location = $_POST['location'];

    $search_query = " WHERE 1=1";
    if (!empty($search_name)) {
        $search_query .= " AND name LIKE ?";
        $bind_types .= 's';
        $bind_values[] = '%' . $search_name . '%';
    }
    if (!empty($search_date)) {
        $search_query .= " AND date_time = ?";
        $bind_types .= 's';
        $bind_values[] = $search_date;
    }
    if (!empty($search_location)) {
        $search_query .= " AND location LIKE ?";
        $bind_types .= 's';
        $bind_values[] = '%' . $search_location . '%';
    }
}

$query = "SELECT name, date_time, location FROM events" . $search_query;
$stmt = mysqli_prepare($dbc, $query);

if (!empty($bind_types)) {
    mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_values);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

echo "<h2>Events List</h2>\n";
echo '<form action="adminView.php" method="post">
    <p>Name: <select name="name">
        <option value="">Select Event Name</option>';
        while ($row = mysqli_fetch_array($result_names, MYSQLI_ASSOC)) {
            echo '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
        }
echo '</select></p>
    <p>Date: <input type="date" name="date_time" /></p>
    <p>Location: <select name="location">
        <option value="">Select Event Location</option>';
        while ($row = mysqli_fetch_array($result_locations, MYSQLI_ASSOC)) {
            echo '<option value="' . htmlspecialchars($row['location']) . '">' . htmlspecialchars($row['location']) . '</option>';
        }
echo '</select></p>
    <p><input type="submit" name="search" value="SEARCH" /></p>
</form>';

if ($result) {
    $num = mysqli_num_rows($result);

    if ($num > 0) {
        echo "<p>There are currently $num events.</p>\n";

        // Table header.
        echo '<table align="center" cellspacing="0" cellpadding="5">
        <tr><td align="left"><b>Event Name</b></td><td align="left"><b>Event Date</b></td><td align="left"><b>Event Location</b></td></tr>';

        // Fetch and print all the records.
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            echo '<tr><td align="left">' . htmlspecialchars($row['name']) . '</td><td align="left">' . htmlspecialchars($row['date_time']) . '</td><td align="left">' . htmlspecialchars($row['location']) . '</td></tr>';
        }

        echo '</table>';

        mysqli_free_result($result); // Free up the resources.

    } else {
        echo '<p class="error">There are currently no events matching your search criteria.</p>';
    }
} else {
    echo '<p class="error">Error retrieving events: ' . mysqli_error($dbc) . '</p>';
}

mysqli_close($dbc); // Close the database connection.

include ('./includes/footer.html'); // Include the HTML footer.
?>