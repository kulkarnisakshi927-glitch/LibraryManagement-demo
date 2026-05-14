<!-- <?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $stud_name  = $_POST['name'] ?? null;      
    $Email      = $_POST['email'] ?? null;
    $Phone      = $_POST['phone'] ?? null;
    $Year       = $_POST['year'] ?? null;
    $Address    = $_POST['address'] ?? null;
    $Department = $_POST['department'] ?? null;

    if (!empty($stud_name)) {

        if (strlen($Phone) !== 10 || !ctype_digit($Phone))
             { 
                echo "Phone number must be exactly 10 digits."; 
                 exit;
             }
      
        $stmt = $conn->prepare("INSERT INTO student 
            (stud_name, Email, Phone, Year, Address, Department) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
       
        $stmt->bind_param("sssiss", $stud_name, $Email, $Phone, $Year, $Address, $Department);

        if ($stmt->execute()) {
            echo "New student added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Student name is required.";
    }
}

$conn->close();
?> -->



<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $stud_name  = $_POST['name'] ;      
    $Email      = $_POST['email'] ;
    $Phone      = $_POST['phone'];
    $Year       = $_POST['year'];
    $Address    = $_POST['address'];
    $Department = $_POST['department'];

    $errors = []; 

   
    if (empty($stud_name)) {
        $errors[] = "Student name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $stud_name)) {
        $errors[] = "Name must contain only letters no numbers.";
    }

   
    if (strlen($Phone) !== 10 || !ctype_digit($Phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

  
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $Email)) {
        $errors[] = "Email must be a valid Gmail address (ending with @gmail.com).";
    }

   
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "$error";
        }
    } else {
       
        $stmt = $conn->prepare("INSERT INTO student 
            (stud_name, Email, Phone, Year, Address, Department) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssiss", $stud_name, $Email, $Phone, $Year, $Address, $Department);

        if ($stmt->execute()) {
            echo "New student added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>
