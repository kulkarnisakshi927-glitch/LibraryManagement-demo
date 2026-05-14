<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $searchTerm = "%$keyword%";

    $stmt = $conn->prepare("SELECT book_id, book_name, book_author FROM book WHERE book_name LIKE ? OR book_author LIKE ?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<h2>Search Results:</h2><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>" . $row['book_name'] . " by " . $row['book_author'] . "</li>  ";
             echo '  <a href="javascript:history.back()">⬅ Back</a>';

        }
        echo "</ul>";
    } else {
        echo "No books found.  ";
          echo '  <a href="javascript:history.back()">⬅ Back</a>';
        
        
    }

    $stmt->close();
}
$conn->close();            
?>
