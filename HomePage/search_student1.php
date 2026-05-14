<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>search student information</title>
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
      padding: 25px;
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

    input, button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
    }

    input:focus {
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
      transition: 0.3s ease all;
    }

    button:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>
<div class="body">
    
    <form method="GET" action="search_student.php">
      <h2>search student </h2>
  <label for="keyword">Search Student:</label>
  <input type="text" id="keyword" name="keyword" placeholder="Enter name " required>
  <button type="submit">Search</button>
</form>

</div>
</html>
<?php
    include("../Storage/footer.php");
?>