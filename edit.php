<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "user_management";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username  = $_POST['username'];
    $email     = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET username='$username', email='$email' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>
<h2>Edit User</h2>
<form method="post">
    Username: <input type="text" name="username" value="<?= $user['username'] ?>"><br><br>
    Email: <input type="text" name="email" value="<?= $user['email'] ?>"><br><br>
    <button type="submit">Update</button>
</form>

