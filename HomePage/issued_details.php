<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Issued Book Details</title>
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
        width: 90%;
        margin: auto;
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

    .empty-message {
        text-align: center;
        font-size: 18px;
        color: #666;
        margin-top: 30px;
    }
</style>
</head>
<div class="body">
<?php
$conn = new mysqli("localhost", "root", "", "library_db");
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$sql = "SELECT transaction_id, book_id, stud_id, Issue_Date, Status 
        FROM transaction 
        WHERE Status = 'Issued'";

$result = $conn->query($sql);

echo "<h2>Issued Book Details</h2>";
if ($result && $result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>Transaction ID</th>
              <th>Book ID</th>
              <th>Student ID</th>
              <th>Issue Date</th>
              <th>Status</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        $issueDate = date("d-M-Y", strtotime($row['Issue_Date']));
        echo "<tr>
                <td>{$row['transaction_id']}</td>
                <td>{$row['book_id']}</td>
                <td>{$row['stud_id']}</td>
                <td>{$issueDate}</td>
                <td>{$row['Status']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<div class='empty-message'>No issued books found.</div>";
}

$conn->close();
?>
</div>
</html>
 <?php include("../Storage/footer.php"); ?> 
