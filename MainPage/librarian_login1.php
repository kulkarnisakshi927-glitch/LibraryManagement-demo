<?php
      include("../Storage/navbar.php");
  ?>
<!DOCTYPE html>
<html>
<head>
    <title>Librarian Login</title>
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
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 350px;
        }

        h2 {
            text-align: center;
            color: #0b0b0b;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #000000;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #007BFF;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s ease all;
        }

        button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        p {
            text-align: center;
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<div class="body">

    <form action="librarian_login.php" method="POST">
        <h2>Librarian Login</h2>
        <label>Email ID:</label>
        <input type="email" name="l_email" required>
        
        <label>Password:</label>
        <input type="password" name="password" required>
        
        <button type="submit">LOGIN</button>
      
    </form>
</div>
</html>
