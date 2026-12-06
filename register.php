<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role = $_POST['role'];

    if (!empty($role)) {
        $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please select a role!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
</head>
<body>
    <form method="post" action="">
        Matric: <input type="text" name="matric" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Role: 
        <select name="role" required>
            <option value="">Please select</option>
            <option value="lecturer">lecturer</option>
            <option value="student">student</option>
        </select><br><br>
        <input type="submit" value="Submit">
    </form>
    <p><?php echo $message; ?></p>
    <p><a href="login.php">Back to Login</a></p>
</body>
</html>