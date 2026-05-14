<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['transaction_id'])) {
    $transaction_id = intval($_POST['transaction_id']);
    $return_date = date("Y-m-d");

  
    $sql = "UPDATE transaction 
            SET Return_Date = ?,
            Status = 'Returned' 
            WHERE transaction_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Update query failed: " . $conn->error);
    }

    $stmt->bind_param("si", $return_date, $transaction_id);

   if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Book returned successfully!";
    } else {
        echo "No book updated. Please check Transaction ID or book may already be returned.";
    }
} else {
    echo "Error returning book: " . $stmt->error;
}


    $stmt->close();
} else {
    echo "Please provide Transaction ID.";
}

$conn->close();
?>
