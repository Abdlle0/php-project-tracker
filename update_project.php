<?php
session_start();
include 'db_connection.php';

// Redirect to login page if user is not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Function to escape user input for security
function escape($value) {
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}

// Function to update an existing project
function updateProject($pid, $title, $start_date, $end_date, $phase, $description) {
    global $conn;
    $pid = escape($pid);
    $title = escape($title);
    $start_date = escape($start_date);
    $end_date = escape($end_date);
    $phase = escape($phase);
    $description = escape($description);
    
    $sql = "UPDATE projects SET title='$title', start_date='$start_date', end_date='$end_date', phase='$phase', description='$description' WHERE pid='$pid'";
    return mysqli_query($conn, $sql);
}

// Check if update project form is submitted
if (isset($_POST['update_project'])) {
    $pid = $_POST['pid'];
    $title = $_POST['title'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $phase = $_POST['phase'];
    $description = $_POST['description'];
    
    if (updateProject($pid, $title, $start_date, $end_date, $phase, $description)) {
        echo "Project updated successfully!";
    } else {
        echo "Error updating project: " . mysqli_error($conn);
    }
}

// Fetch project details based on pid from the database
if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    $query = "SELECT * FROM projects WHERE pid = '$pid' AND uid = ".$_SESSION['uid'];
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $project = mysqli_fetch_assoc($result);
    } else {
        echo "Project not found or you do not have permission to update this project.";
        exit;
    }
} else {
    echo "Project ID not provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Project</title>
</head>
<body>
    <h1>Update Project</h1>
    <form action="" method="POST">
        <input type="hidden" name="pid" value="<?php echo $project['pid']; ?>">
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" value="<?php echo $project['title']; ?>" required><br><br>
        <label for="start_date">Start Date:</label><br>
        <input type="date" id="start_date" name="start_date" value="<?php echo $project['start_date']; ?>" required><br><br>
        <label for="end_date">End Date:</label><br>
        <input type="date" id="end_date" name="end_date" value="<?php echo $project['end_date']; ?>"><br><br>
        <label for="phase">Phase:</label><br>
        <select id="phase" name="phase">
            <option value="design" <?php if ($project['phase'] == 'design') echo 'selected'; ?>>Design</option>
            <option value="development" <?php if ($project['phase'] == 'development') echo 'selected'; ?>>Development</option>
            <option value="testing" <?php if ($project['phase'] == 'testing') echo 'selected'; ?>>Testing</option>
            <option value="deployment" <?php if ($project['phase'] == 'deployment') echo 'selected'; ?>>Deployment</option>
            <option value="complete" <?php if ($project['phase'] == 'complete') echo 'selected'; ?>>Complete</option>
        </select><br><br>
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="4" cols="50"><?php echo $project['description']; ?></textarea><br><br>
        <button type="submit" name="update_project">Update Project</button>
    </form>
    <p><a href="dashboard.php">Go back to Dashboard</a></p>
    <p>Go back to <a href="homepage.php">homepage</a></p>
</body>
</html>
