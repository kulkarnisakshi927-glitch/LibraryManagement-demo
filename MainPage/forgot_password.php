<?php
      include("../Storage/navbar.php");
  ?>
<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "library_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email   = $_POST['stud_Email'];
    $newpass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE student SET password=? WHERE stud_Email=?");
    $stmt->bind_param("ss", $newpass, $email);

    if ($stmt->execute()) {
        $message = "Password updated successfully!<br> <a href='student_login.php'>Login student</a>  <br> <a href='staff_login.php'>login staff</a>";
    } else {
        $message = "Error updating password.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset Password</h2>
    <form method="POST">
        <label>Email:</label><input type="email" name="stud_Email" required><br>
        <label>New Password:</label><input type="password" name="password" required><br>
        <button type="submit">Reset Password</button>
    </form>
    <?php if($message) echo "<p>$message</p>"; ?>
</body>
</html>
