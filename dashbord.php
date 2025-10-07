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

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users");
?>
<h2>Admin Dashboard - Manage Users</h2>
<a href="logout.php">Logout</a>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['username'] ?></td>
  <td><?= $row['email'] ?></td>
  <td>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
    <a href="dashboard.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete user?')">Delete</a>
  </td>
</tr>
<?php } ?>
</table>