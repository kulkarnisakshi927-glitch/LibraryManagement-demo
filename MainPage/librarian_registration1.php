<?php
      include("../Storage/navbar.php");
  ?>
<!DOCTYPE html>
<html>
<head>
    <title>Librarian Registration</title>
    <style>
        .body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            width: 350px;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
           background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>

    <div class="body">
    <div class="form-container">
        <h2>Librarian Registration</h2>
        <form action="librarian_registration.php" method="POST">
            <label for="l_name">Name:</label>
            <input type="text" id="l_name" name="l_name" placeholder="Enter Fullname" required>

            <label for="l_Role">Role:</label>
            <select id="l_Role" name="l_Role" required>
                <option value="">--Select Role--</option>
                <option value="Librarian">Librarian</option>
            </select>

            <label for="l_email">Email:</label>
            <input type="email" id="l_email" name="l_email" placeholder="Enter Email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Register</button>
        </form>
    </div>
    </div>

</html>
