<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Returned Book Details</title>
<style>
    .body {
        font-family: Arial, sans-serif;
        background: #f4f7f8;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th {
       background-color: #2b3658;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    td {
        color: #555;
    }

    h1 {
        font-family: Arial, sans-serif;
        padding: 5px;
        text-align: center;
        letter-spacing: 0px;
    }
</style>
</head>
<div class="body">
<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$sql = "SELECT transaction_id, book_id, stud_id, Issue_Date, Return_Date, Status 
        FROM transaction 
        WHERE Status = 'Returned'";

$result = $conn->query($sql);

echo "<h2>Returned Book Details</h2>";
if ($result && $result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>Transaction ID</th>
              <th>Book ID</th>
              <th>Student ID</th>
              <th>Issue Date</th>
              <th>Return Date</th>
              <th>Status</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['transaction_id']}</td>
                <td>{$row['book_id']}</td>
                <td>{$row['stud_id']}</td>
                <td>{$row['Issue_Date']}</td>
                <td>{$row['Return_Date']}</td>
                <td>{$row['Status']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<h1>No returned books found.</h1>";
}

$conn->close();
?>
</div>
</html>
<?php
    include("../Storage/footer.php");
?>
