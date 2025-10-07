<?php
$host = "localhost";
$user = "root";   
$pass = "";      
$db   = "stu_database_11"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

if (isset($_POST['add'])) {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✔ Student Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php?msg=deleted");
    exit;
}

$where = "";
if (isset($_POST['search'])) {
    $keyword = $_POST['keyword'];
    $where = "WHERE name LIKE '%$keyword%'";
}

$result = $conn->query("SELECT * FROM students $where ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>
    <h2>Student Management System</h2>

    <h3>Add Student</h3>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Email: <input type="email" name="email" required>
        Course: <input type="text" name="course">
        <button type="submit" name="add">Add</button>
    </form>
    <hr>

    <h3>Search Student</h3>
    <form method="POST">
        <input type="text" name="keyword" placeholder="Enter name">
        <button type="submit" name="search">Search</button>
    </form>
    <hr>

    <h3>All Students</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Created</th><th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['course'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
</body>
</html>
