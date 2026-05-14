
 <?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "library_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$stud_id = $_POST['stud_id'] ?? '';

if (!empty($stud_id)) {
    
    $sql = "SELECT * FROM student WHERE stud_id= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $stud_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();

        $sql_del = "DELETE FROM student WHERE stud_id = ?";
        $stmt_del = $conn->prepare($sql_del);
        $stmt_del->bind_param("i", $stud_id);
        $stmt_del->execute();

        
        echo "<h3>Deleted Student Details:</h3>";
        echo "ID: " . htmlspecialchars($student['stud_id']) . "<br>";
        echo "Name: " . htmlspecialchars($student['stud_name']) . "<br>";
        echo "Email: " . htmlspecialchars($student['Email']) . "<br>";
        echo "Phone: " . htmlspecialchars($student['Phone']) . "<br>";
        echo "Year: " . htmlspecialchars($student['Year']) . "<br>";
        echo "Address: " . htmlspecialchars($student['Address']) . "<br>";
        echo "Department: " . htmlspecialchars($student['Department']) . "<br>";
    } else {
        echo "No student found with ID: " . htmlspecialchars($stud_id);
    }
} else {
    echo "Error: Student ID missing!";
}

$conn->close();
?> 


