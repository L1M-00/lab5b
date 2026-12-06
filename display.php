<?php
session_start();
// 讲义要求：未登录禁止访问此页面
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users List</title>
</head>
<body>
    <table border="1" cellpadding="6">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['matric']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><a href="update.php?matric=<?php echo $row['matric']; ?>">Update</a></td>
                    <td><a href="delete.php?matric=<?php echo $row['matric']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
    <br>
    <a href="logout.php">Logout</a>
</body>
</html>