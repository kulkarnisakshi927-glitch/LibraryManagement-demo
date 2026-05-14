
<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['book_id']) && isset($_POST['stud_id']) && isset($_POST['teach_id'])) {
    $book_id   = intval($_POST['book_id']);
    $stud_id   = intval($_POST['stud_id']);
    $teach_id  = intval($_POST['teach_id']);
    $issue_date = date("Y-m-d"); 

    $sql = "INSERT INTO transaction (book_id, stud_id, teach_id, issue_date, status) 
            VALUES (?, ?, ?, ?, 'Issued')";
          
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Insert query failed: " . $conn->error);
    }

    
    $stmt->bind_param("iiis", $book_id, $stud_id, $teach_id, $issue_date);

    if ($stmt->execute()) {
        echo "Book issued successfully!";
    } else {
        echo "Error issuing book: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Please provide Book ID, Student ID, and Teacher ID.";
}

$conn->close();
?>



