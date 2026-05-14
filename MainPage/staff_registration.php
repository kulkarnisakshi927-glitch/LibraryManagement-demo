<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teach_name   = ($_POST['teach_name']);
    $email        = ($_POST['teach_email']);
    $contact      = ($_POST['teach_contact']);
    $category     = $_POST['teach_category'];
    $password     = $_POST['password'];

  
    if (!preg_match("/^[a-zA-Z\s]+$/", $teach_name)) {
        die("Name must only contain letters and spaces (no numbers).");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, '@gmail.com') === false || preg_match("/\s/", $email)) {
        die("Email must be a valid Gmail address without spaces.");
    }

    if (!preg_match("/^[0-9]{10}$/", $contact)) {
        die("Contact number must be exactly 10 digits.");
    }

    if (strlen($password) < 8) {
        die("Password must be at least 8 characters long.");
    }

    
    $check = $conn->prepare("SELECT teach_id FROM staff WHERE teach_email = ?");
       
 
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("This staff member is already registered.");
    }
    $check->close();

   
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);

   
    $stmt = $conn->prepare("INSERT INTO staff 
        (teach_name, teach_email, teach_contact, teach_category, password) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $teach_name, $email, $contact, $category, $hashed_password);

    if ($stmt->execute()) {
        echo "Staff registered successfully!           <a href='staff_login.php'>Login here</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
