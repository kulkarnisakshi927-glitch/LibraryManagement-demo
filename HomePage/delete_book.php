<!-- <?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$book_id = $_POST['book_id'] ;

if (!empty($book_id)) {
    
    $sql_select = "SELECT * FROM book WHERE book_id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $book_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();

       
        $sql_delete = "DELETE FROM book WHERE book_id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $book_id);

        if ($stmt_delete->execute()) {
            echo "<h3>Book record deleted successfully!</h3>";
            echo "ID: " . htmlspecialchars($book['book_id']) . "<br>";
            echo "Book Name: " . htmlspecialchars($book['book_name']) . "<br>";
            echo "Author: " . htmlspecialchars($book['book_author']) . "<br>";
            echo "Price: " . htmlspecialchars($book['book_price']) . "<br>";
            echo "Publisher name: " . htmlspecialchars($book['book_publisher']) . "<br>";
            echo "Category name: " . htmlspecialchars($book['book_category']) . "<br>";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    } else {
        echo "No book found with ID: " . htmlspecialchars($book_id);
    }
} else {
    echo "Error: Book_ID missing!";
}

$conn->close();
?> -->




<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$book_id = $_POST['book_id'] ?? null;

$errors = [];

// Validation
if (empty($book_id)) {
    $errors[] = "Book ID is required.";
} elseif (!ctype_digit($book_id)) {
    $errors[] = "Book ID must be numeric only.";
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
} else {
    // Proceed only if validation passes
    $sql_select = "SELECT * FROM book WHERE book_id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $book_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();

        $sql_delete = "DELETE FROM book WHERE book_id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $book_id);

        if ($stmt_delete->execute()) {
            echo "<h3 style='color:green;'>Book record deleted successfully!</h3>";
            echo "<strong>Deleted Book Details:</strong><br>";
            echo "ID: " . htmlspecialchars($book['book_id']) . "<br>";
            echo "Book Name: " . htmlspecialchars($book['book_name']) . "<br>";
            echo "Author: " . htmlspecialchars($book['book_author']) . "<br>";
            echo "Price: " . htmlspecialchars($book['book_price']) . "<br>";
            echo "Publisher: " . htmlspecialchars($book['book_publisher']) . "<br>";
            echo "Category: " . htmlspecialchars($book['book_category']) . "<br>";
        } else {
            echo "Error deleting record: " . $conn->error;
        }

        $stmt_delete->close();
    } else {
        echo "<p>delete book with ID: " . htmlspecialchars($book_id) . "</p>";
    }

    $stmt_select->close();
}

$conn->close();
?>
