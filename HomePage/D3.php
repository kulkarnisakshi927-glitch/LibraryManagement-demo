<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Books</title>
    <style>
      
.body {
    font-family: Arial, sans-serif;
     background: #f4f7f8;
    margin: 20px;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

table {
    width: 80%;
    margin: 0 auto;
    border-collapse: collapse;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    background-color: #fff;
}


th {
    background-color: #2b3658;
    color: white;
    padding: 12px;
    text-align: center;
    font-size: 16px;
}


td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}


tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
}

    </style>
</head>
<div class="body">
   
<?php
$servername = "localhost";
$username   = "root";       
$password   = "";           
$dbname     = "library_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT stud_id, stud_name 
        FROM student 
        WHERE stud_Department = 'bca' AND stud_Year = '3'";
$result = $conn->query($sql);

echo "<h2>BCA Third-Year Students</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row['stud_id'])."</td>
                <td>".htmlspecialchars($row['stud_name'])."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='2'>No student found</td></tr>";
}

echo "</table>";

$conn->close();
?>



</div>
</html>

<?php
    include("../Storage/footer.php");
?>