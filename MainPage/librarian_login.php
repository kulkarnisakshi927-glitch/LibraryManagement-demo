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
    $email = $_POST['l_email'] ?? '';
    $pass  = $_POST['password'] ?? '';

   
    $stmt = $conn->prepare("SELECT l_id, password FROM librarian WHERE l_email = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $librarian = $result->fetch_assoc();

        if (password_verify($pass, $librarian['password'])) {
            $_SESSION['l_id'] = $librarian['l_id'];
            header("Location: ../HomePage/main.html");
            exit();
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "Email not found!";
    }

    $stmt->close();
}
$conn->close();
?>

