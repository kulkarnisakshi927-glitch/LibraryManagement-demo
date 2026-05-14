
<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $book_name      = $_POST['book_name'];
    $book_author    = $_POST['book_author'];
    $book_price     = $_POST['book_price'];
    $book_publisher = $_POST['book_publisher'];
    $book_category  = $_POST['book_category'];

    $errors = [];

   
    if (empty($book_name)) {
        $errors[] = "Book Name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $book_name)) {
        $errors[] = "Book Name must contain only letters (no numbers).";
    }

    if (!empty($book_author) && !preg_match("/^[a-zA-Z&\s]+$/", $book_author)) {
        $errors[] = "Book Author must contain only letters and spaces.";
    }

    if (empty($book_price) || !is_numeric($book_price)) {
        $errors[] = "Book Price must be a valid number.";
    }

    if (empty($book_publisher)) {
        $errors[] = "Publisher  is required.";
    }

    if (empty($book_category)) {
        $errors[] = "Category is required.";
    }

    
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    } else {
        // Check if book already exists 
        $check = $conn->prepare("SELECT Book_ID FROM book WHERE Book_Name = ? AND Book_Author = ?");
        $check->bind_param("ss", $book_name, $book_author);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<p>This book is already added to the library.</p>";
        } else {
            // Insert only if not duplicate
            $stmt = $conn->prepare("INSERT INTO book 
                (Book_Name, Book_Author, Book_Price, Book_publisher, Book_category) 
                VALUES (?, ?, ?, ?, ?)");
            
            $stmt->bind_param("ssdss", $book_name, $book_author, $book_price, $book_publisher, $book_category);

            if ($stmt->execute()) {
                echo "<p1>New book added successfully!</p1>";
                  echo '  <a href="javascript:history.back()">⬅ Back</a>';
            } else {
                echo "Error: " . $stmt->error;
                  echo '  <a href="javascript:history.back()">⬅ Back</a>';
            }

            $stmt->close();
        }

        $check->close();
    }
}

$conn->close();
?>
