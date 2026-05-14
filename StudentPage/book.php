<?php
    include("../Storage/navbarStudentPage.php");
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
        #searchInput {
            display: block;
            margin: 0 auto 20px auto;
            padding: 10px;
            width: 300px;
            font-size: 16px;
        }
    </style>
</head>
<div class="body">
    <h2>Library Books</h2>
    <input type="text" id="searchInput" placeholder="Search books...">

    <?php
    $servername = "localhost";
    $username   = "root";       
    $password   = "";           
    $dbname     = "library_db"; 

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT book_id, book_name, book_author, book_price, book_publisher, book_category FROM book";
    $result = $conn->query($sql);

    echo "<table id='bookTable'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Author</th>
                <th>Price</th>
                <th>Publisher</th>
                <th>Category</th>
            </tr>";

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['book_id']."</td>
                    <td>".$row['book_name']."</td>
                    <td>".$row['book_author']."</td>
                    <td>".$row['book_price']."</td>
                    <td>".$row['book_publisher']."</td>
                    <td>".$row['book_category']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No books found</td></tr>";
    }

    echo "</table>";
    $conn->close();
    ?>

    <script>
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('bookTable');
        const rows = table.getElementsByTagName('tr');

        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();

            
            for (let i = 1; i < rows.length; i++) {
                let rowText = rows[i].textContent.toLowerCase();
                if (rowText.includes(query)) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        });
    </script>
</div>
</html>
<?php
    include("../Storage/footer.php");
?>
