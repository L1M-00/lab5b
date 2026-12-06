<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET matric='$matric', name='$name', role='$role' WHERE matric='$old_matric'";
    if ($conn->query($sql) === TRUE) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$matric = $_GET['matric'];
$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form method="post" action="">
        <input type="hidden" name="old_matric" value="<?php echo $user['matric']; ?>">
        Matric <input type="text" name="matric" value="<?php echo $user['matric']; ?>" required><br><br>
        Name <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
        Access Level <input type="text" name="role" value="<?php echo $user['role']; ?>" required><br><br>
        <input type="submit" value="Update">
        <a href="display.php">Cancel</a>
    </form>
</body>
</html>