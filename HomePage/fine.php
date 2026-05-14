<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$book_id = ?;       // example
$student_id = ?;  // example

$sql = "SELECT issue_date, status FROM transaction 
        WHERE book_id = ? AND stud_id = ? ORDER BY issue_date DESC LIMIT 1";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL error: " . $conn->error); 
}

$stmt->bind_param("ii", $book_id, $student_id);
$stmt->execute();
$stmt->bind_result($issue_date, $status);
$stmt->fetch();
$stmt->close();

if ($status === "Issued") {
    $today = new DateTime();
    $issued = new DateTime($issue_date);
    $interval = $issued->diff($today)->days;

    if ($interval > 10) {
        $fine = ($interval - 10) * 5;
        echo "Book is overdue by " . ($interval - 10) . " days. Fine = ₹" . $fine;
    } else {
        echo "Book is within the 10-day limit. No fine.";
    }
} else {
    echo "Book has already been returned. No fine.";
}

$conn->close();
?>
