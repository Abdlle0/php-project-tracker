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

// Function to add a new project
function addProject($title, $start_date, $end_date, $phase, $description, $uid) {
    global $conn;
    $title = escape($title);
    $start_date = escape($start_date);
    $end_date = escape($end_date);
    $phase = escape($phase);
    $description = escape($description);
    $uid = escape($uid);
    
    $sql = "INSERT INTO projects (title, start_date, end_date, phase, description, uid) VALUES ('$title', '$start_date', '$end_date', '$phase', '$description', '$uid')";
    return mysqli_query($conn, $sql);
}

// Function to update an existing project
function updateProject($pid, $title, $start_date, $end_date, $phase, $description) {
    global $conn;
    $title = escape($title);
    $start_date = escape($start_date);
    $end_date = escape($end_date);
    $phase = escape($phase);
    $description = escape($description);
    
    $sql = "UPDATE projects SET title='$title', start_date='$start_date', end_date='$end_date', phase='$phase', description='$description' WHERE pid='$pid'";
    return mysqli_query($conn, $sql);
}

// Logout user
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Check if add project form is submitted
if (isset($_POST['add_project'])) {
    $title = $_POST['title'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $phase = $_POST['phase'];
    $description = $_POST['description'];
    $uid = $_SESSION['uid'];
    
    if (addProject($title, $start_date, $end_date, $phase, $description, $uid)) {
        echo "Project added successfully!";
    } else {
        echo "Error adding project: " . mysqli_error($conn);
    }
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p><a href="?logout=true">Logout</a></p>

    <h2>Add New Project</h2>
    <form action="" method="POST">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required><br><br>
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date" name="start_date" required><br><br>
        <label for="end_date">End Date:</label>
        <input type="date" id="end_date" name="end_date"><br><br>
        <label for="phase">Phase:</label>
        <select id="phase" name="phase">
            <option value="design">Design</option>
            <option value="development">Development</option>
            <option value="testing">Testing</option>
            <option value="deployment">Deployment</option>
            <option value="complete">Complete</option>
        </select><br><br>
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="4" cols="50"></textarea><br><br>
        <button type="submit" name="add_project">Add Project</button>
    </form>

    <h2>Update Project</h2>
    <table border="1">
    <thead>
        <tr>
            <th>Title</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Phase</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch projects from the database
        $query = "SELECT * FROM projects WHERE uid = ".$_SESSION['uid'];
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['title'] . "</td>";
                echo "<td>" . $row['start_date'] . "</td>";
                echo "<td>" . $row['end_date'] . "</td>";
                echo "<td>" . $row['phase'] . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td><a href='update_project.php?pid=" . $row['pid'] . "'>Update</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No projects found</td></tr>";
        }
        ?>
    </tbody>
</table>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</body>
</html>
