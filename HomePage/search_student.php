<?php
$conn = new mysqli("localhost", "root", "", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    // If keyword is numeric, not search student name
    if (is_numeric($keyword)) {
        echo "No student found.";
    } else {
        $sql = "SELECT * FROM student 
                WHERE stud_name LIKE '%$keyword%' 
                   OR Stud_Email LIKE '%$keyword%'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            echo "<h2>Student Information:</h2><table border='1'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Year</th><th>Address</th><th>Department</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['stud_id']}</td>
                        <td>{$row['stud_name']}</td>
                        <td>{$row['stud_Email']}</td>
                        <td>{$row['stud_Phone']}</td>
                        <td>{$row['stud_Year']}</td>
                        <td>{$row['stud_Address']}</td>
                        <td>{$row['stud_Department']}</td>
                      </tr>";
            }
            echo "</table>";
              echo '  <a href="javascript:history.back()">⬅ Back</a>';
        } else {
            echo "No student found. ";
            echo '  <a href="javascript:history.back()">⬅ Back</a>';
        }
    }
}

$conn->close();
?>










