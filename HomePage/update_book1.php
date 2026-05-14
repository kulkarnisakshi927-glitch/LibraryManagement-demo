<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Books</title>
  <style>
    .body {
      font-family: Arial, sans-serif;
      background: #f4f7f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    form {
      background: #fff;
      padding: 24px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      color: #444;
    }
    input, select, button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
    }
    input:focus, select:focus {
      border-color: #007BFF;
      outline: none;
    }
    button {
      background: #007BFF;
      color: white;
      border: none;
      margin-top: 15px;
      cursor: pointer;
      font-size: 16px;
      border-radius: 6px;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }
    button:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>
<div class="body">
  <form method="POST" action="update_book.php">
    <label>Book ID:</label>
    <input type="number" name="book_id" required>

    <label>Book Name:</label>
    <input type="text" name="book_name" required>

    <label>Author:</label>
    <input type="text" name="book_author">

    <label>Price:</label>
    <input type="number" step="0.01" name="book_price" required>

    <label>Publisher:</label>
    <input type="text" name="book_publisher" required>

    <label>Category:</label>
    <input type="text" name="book_category" required>

    <button type="submit">update book</button>
</form>


</div>
</html>
<?php
    include("../Storage/footer.php");
?>
