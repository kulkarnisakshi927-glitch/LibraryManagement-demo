<?php
    include("../Storage/navbarHomePage.php");
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Records</title>
    <style>
      .body {
    background: #f4f7f8;
       font-family: Arial, sans-serif;
      display: flex;
      height: 100vh;
      margin: 0;
      justify-content: center;
      align-items: center;
      }
form {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    width: 320px;
    transition: transform 0.3s ease;
}

form:hover {
    transform: translateY(-5px);
}

h2 {
    text-align: center;
    color: #222;
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
}

input[type="date"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: border-color 0.3s ease;
}

input[type="date"]:focus {
    border-color: #007BFF;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #007BFF;
    border: none;
    border-radius: 6px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

button:hover {
    background: #0056b3;
    transform: scale(1.05);
}

    </style>
</head>
<div class="body">
  
<form method="POST" action="display_entry.php">
    <h2>Show Records</h2>
    <label>Select Date:</label>
    <input type="date" name="date" required>
    <button type="submit">Show Records</button>
    
</form>

</div>
</html>

<?php
    include("../Storage/footer.php");
?>