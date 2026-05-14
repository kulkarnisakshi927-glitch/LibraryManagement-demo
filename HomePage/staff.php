<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teacher Details</title>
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
    <h2>Teacher Details</h2>
    <?php
    $conn = new mysqli("localhost", "root", "", "library_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT teach_id, teach_name, teach_category, teach_email, teach_contact FROM staff";
    $result = $conn->query($sql);

    echo "<table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Email</th>
                <th>Contact</th>
            </tr>";

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['teach_id']."</td>
                    <td>".$row['teach_name']."</td>
                    <td>".$row['teach_category']."</td>
                    <td>".$row['teach_email']."</td>
                    <td>".$row['teach_contact']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No teacher found</td></tr>";
    }

    echo "</table>";
    $conn->close();
    ?>
</div>
</html>
<?php
    include("../Storage/footer.php");
?>