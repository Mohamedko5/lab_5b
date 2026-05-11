<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (!isset($_GET['matric'])) {
    header("Location: users.php");
    exit();
}

$matric = $_GET['matric'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE matric='$matric'");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: users.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users 
            SET name='$name', role='$role' 
            WHERE matric='$matric'";

    mysqli_query($conn, $sql);

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Update User</h2>

        <form method="POST">
            <label>Matric</label>
            <input type="text" value="<?php echo $user['matric']; ?>" disabled>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

            <label>Role</label>
            <select name="role">
                <option value="lecturer" <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
                <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>Student</option>
            </select>

            <button type="submit">Update</button>
            <a class="btn btn-secondary" href="users.php">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>