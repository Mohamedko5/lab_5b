<?php
include 'db.php';

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE matric='$matric'");

    if (mysqli_num_rows($check) > 0) {
        $error = "This matric already exists!";
    } else {
        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES ('$matric', '$name', '$password', '$role')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Create Account</h2>

        <?php if ($message != "") echo "<p class='message'>$message <a href='login.php'>Login here</a></p>"; ?>
        <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <label>Matric</label>
            <input type="text" name="matric" required>

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Role</label>
            <select name="role">
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <p class="link">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

</body>
</html>