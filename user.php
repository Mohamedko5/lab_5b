<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET['delete'])) {
    $matric = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM users WHERE matric='$matric'");

    header("Location: users.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['name']; ?></h2>
<p>Role: <?php echo $_SESSION['role']; ?></p>

<a href="logout.php">Logout</a>

<h3>All Users</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['matric']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['role']; ?></td>
        <td>
            <a href="update.php?matric=<?php echo $row['matric']; ?>">Update</a>
            |
            <a href="users.php?delete=<?php echo $row['matric']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>