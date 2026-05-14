<?php
      include("../Storage/navbar.php");
  ?>


<?php
session_start();

$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   $email = $_POST['teach_email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT teach_id, password FROM staff WHERE teach_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result  = $stmt->get_result();
    $teacher = $result->fetch_assoc();

    $tPsw = $teacher['password'];
    if ($teacher) {
        if (password_verify($pass,$tPsw)) {
            $_SESSION['teach_id'] = $teacher['teach_id'];
            header("Location:../StudentPage/Student_mainpage1.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>teacher Login</title>
    <style>
        .body {
            background: #f4f7f8;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 350px;
        }
        h2 {
            text-align: center;
            color: #0c0c0c;
            margin-bottom: 20px;
            font-size: 24px;
            text-transform: uppercase;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #444;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        input:focus {
            border-color: #007BFF;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s ease all;
        }
        button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        p.error {
            text-align: center;
            color: red;
            margin-top: 10px;
        }
        .links {
            text-align: center;
            margin-top: 15px;
        }
        .links a {
            color: #007BFF;
            text-decoration: none;
            font-weight: bold;
            margin: 0 5px;
        }
        .links a:hover {
            text-decoration: underline;
            color: #0056b3;
        }
    </style>
</head>
<div class="body">
    <form method="POST">
        <h2 >LOGIN FORM</h2>
        <label>Email ID:</label>
        <input type="email" name="teach_email" required>
        
        <label>Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit">LOGIN</button>
        
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        
        <div class="links">
            <a href="forgot_password.php">Forgot password</a> |
            <a href="staff_registration.html">Register</a>
        </div>
    </form>
</div>
</html>

