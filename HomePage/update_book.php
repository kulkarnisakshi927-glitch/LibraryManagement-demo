<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $book_id        = $_POST['book_id'] ?? null;
    $book_name      = $_POST['book_name'] ?? null;
    $book_author    = $_POST['book_author'] ?? null;
    $book_price     = $_POST['book_price'] ?? null;
    $book_publisher = $_POST['book_publisher'] ?? null;
    $book_category  = $_POST['book_category'] ?? null;

    if (empty($book_id) || empty($book_name) || empty($book_price) || empty($book_publisher) || empty($book_category)) {
        echo "Error: All fields are required.";
    } elseif (!is_numeric($book_price)) {
        echo "Error: Book price must be a number.";
    } else {
        $stmt = $conn->prepare("UPDATE book 
            SET book_name=?, book_author=?, book_price=?, book_publisher=?, book_category=? 
            WHERE book_ID=?");
        
        $stmt->bind_param("ssdssi", $book_name, $book_author, $book_price, $book_publisher, $book_category, $book_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "Book updated successfully! ";
            } else {
                echo "No book found with ID $book_id, nothing updated. ";
            }
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>
