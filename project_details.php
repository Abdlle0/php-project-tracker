<?php
include 'db_connection.php';

// Check if project ID is provided in the URL
if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    
    // Fetch project details from the database
    $query = "SELECT projects.*, users.username, users.email FROM projects INNER JOIN users ON projects.uid = users.uid WHERE pid = $pid";
    $result = mysqli_query($conn, $query);

    // Check if project exists
    if (mysqli_num_rows($result) == 1) {
        $project = mysqli_fetch_assoc($result);

        // Display project details
        echo "<h1>{$project['title']}</h1>";
        echo "<p><strong>Start Date:</strong> {$project['start_date']}</p>";
        echo "<p><strong>End Date:</strong> {$project['end_date']}</p>";
        echo "<p><strong>Phase:</strong> {$project['phase']}</p>";
        echo "<p><strong>Username:</strong> {$project['username']}</p>";
        echo "<p><strong>Email:</strong> {$project['email']}</p>";
        echo "<p><strong>Description:</strong> {$project['description']}</p>";
        echo "<p>Go back to <a href='homepage.php'>homepage</a></p>";
    } else {
        echo "<p>Project not found.</p>";
    }
} else {
    echo "<p>Project ID not provided.</p>";
}
?>
