<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $date = $_POST['date'] ?? date('Y-m-d');

    
    $sql = "SELECT  
    s.stud_id,  
    s.stud_name,  
    s.stud_Department,  
    t.book_id,  
    t.Issue_Date,  
    t.status  
FROM transaction t  
INNER JOIN student s ON t.stud_id = s.stud_id
WHERE DATE(t.Issue_Date) = ?  
  AND t.status LIKE '%Issued%'";



    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h3>Issued Records for $date</h3>";
    echo "<table border='1' cellpadding='8'>
            <tr>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Department</th>
                <th>Book ID</th>
                <th>Issue Date</th>
                <th>Status</th>
            </tr>";

    if ($result->num_rows > 0) {
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['stud_id']}</td>
            <td>{$row['stud_name']}</td>
            <td>{$row['stud_Department']}</td>
            <td>{$row['book_id']}</td>
            <td>{$row['Issue_Date']}</td>
            <td>{$row['status']}</td>
          </tr>";
}

    } else {
        echo "<tr><td colspan='6'>No issued records found for $date</td></tr>";
    }

    echo "</table>";
}
$conn->close();
?>
