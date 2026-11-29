<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <style>
        .welcome {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .project {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
        }
        .project h2 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="welcome">
        <h1>Welcome to Our Projects Page!</h1>
        <p>Explore the projects created by our users.</p>
        <p>If you are a member, please <a href="login.php">login</a>.</p>
    </div>

    <div class="projects">
        <?php
        include 'db_connection.php';

        // Fetch all projects from the database
        $query = "SELECT projects.*, users.username, users.email FROM projects INNER JOIN users ON projects.uid = users.uid";
        $result = mysqli_query($conn, $query);

        // Check if there are projects to display
        if (mysqli_num_rows($result) > 0) {
            // Display each project
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='project'>";
                echo "<h2>{$row['title']}</h2>";
                echo "<p><strong>Start Date:</strong> {$row['start_date']}</p>";
                echo "<p><strong>End Date:</strong> {$row['end_date']}</p>";
                echo "<p><strong>Phase:</strong> {$row['phase']}</p>";
                echo "<p><strong>Username:</strong> {$row['username']}</p>";
                echo "<p><strong>Email:</strong> {$row['email']}</p>";
                echo "<p><strong>Description:</strong> {$row['description']}</p>";
                echo "<a href='project_details.php?pid={$row['pid']}'>View Project Details</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No projects found.</p>";
        }
        ?>
    </div>
</body>
</html>
