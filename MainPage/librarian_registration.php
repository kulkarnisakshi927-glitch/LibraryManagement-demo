<?php
include ('../Storage/navbar.php'); 
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $l_name   = trim($_POST['l_name']);
    $role     = trim($_POST['l_Role']);
    $email    = trim($_POST['l_email']);   
    $password = trim($_POST['password']);

    if (empty($l_name) || empty($role) || empty($email) || empty($password)) {
        echo "Error: Mandatory fields missing!";
        exit;
    }

    //  Check how many librarians are already registered
    $result = $conn->query("SELECT COUNT(*) AS total FROM librarian");
    $row = $result->fetch_assoc();

    if ($row['total'] >= 2) {
        echo "Error: Only two librarians can be registered!";
        exit;
    }

   
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new librarian
    $stmt = $conn->prepare("INSERT INTO librarian (l_name, l_Role, l_email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $l_name, $role, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "Librarian registered successfully!";
        header("Location: librarian_login1.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
