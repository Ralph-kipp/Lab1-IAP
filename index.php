<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Task List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Task List</h1>

    <form action="add_task.php" method="POST">
        <input type="text" name="task" placeholder="Enter a task..." required>
        <button type="submit">Add Task</button>
    </form>

    <ul>
        <?php
        $result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
        while($row = $result->fetch_assoc()) {
            echo "<li>" . $row['task'] . " (" . $row['created_at'] . ")</li>";
        }
        ?>
    </ul>
</body>
</html>
