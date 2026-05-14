<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $stud_name  = trim($_POST['stud_name']);
    $email      = trim($_POST['stud_Email']); 
    $phone      = trim($_POST['stud_Phone']);
    $year       = $_POST['stud_Year'];
    $address    = $_POST['stud_Address'];
    $department = $_POST['stud_Department'];
    $password   = trim($_POST['password']); 

    // Validation rules
    $errors = [];

    // Name must not contain numbers
    if (preg_match('/[0-9]/', $stud_name)) {
        $errors[] = "Name must not contain numbers.";
    }

    // Email must be Gmail
    if (!preg_match('/^[A-Za-z0-9._%+-]+@gmail\.com$/', $email)) {
        $errors[] = "Email must be a valid Gmail address.";
    }

    // Phone must be exactly 10 digits
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

    if ($stud_name && $email && $password && empty($errors)) {
        $check = $conn->prepare("SELECT stud_Email FROM student WHERE stud_Email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "This email is already registered!";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO student 
                (stud_name, stud_Email, stud_Phone, stud_Year, stud_Address, stud_Department, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->bind_param("sssssss", $stud_name, $email, $phone, $year, $address, $department, $passwordHash);

            if ($stmt->execute()) {
                echo "Student registered successfully! <a href='student_login.php'>Login here</a>";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    } else {
        foreach ($errors as $err) {
            echo $err . "<br>";
        }
        if (!$stud_name || !$email || !$password) {
            echo "Required fields are missing.";
        }
    }
}
$conn->close();
?>
