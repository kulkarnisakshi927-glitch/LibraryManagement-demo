<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Add book</title>
    <style>
        
.body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 20px;
}


form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    max-width: 500px;
    margin: auto;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}


label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #333;
}

input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: border-color 0.3s;
}

input:focus {
    border-color: #007bff;
    outline: none;
}

/* Submit button */
button {
    background-color: #007bff;
    color: #fff;
    padding: 12px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #0056b3;
}

/* Error and success messages */
.error {
    color: #d9534f;
    background: #f2dede;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
}

.success {
    color: #3c763d;
    background: #dff0d8;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
}

    </style>
</head>
<div class="body">
    <form method="POST" action="add_book.php">
    <label>Book Name:</label>
    <input type="text" name="book_name" required>
    
    <label>Author:</label>
    <input type="text" name="book_author">
    
    <label>Price:</label>
    <input type="number" step="0.01" name="book_price" required>
    
    <label>Publisher :</label>
    <input type="text" name="book_publisher" required>
    
    <label>Category:</label>
    <input type="text" name="book_category" required>
    
    <button type="submit">Add Book</button>
</form>

</div>
</html>
<?php
    include("../Storage/footer.php");
?>