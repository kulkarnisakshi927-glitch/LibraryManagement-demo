
<?php
      include("../Storage/navbar.php");
  ?>
      
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Registration Form</title>
  <style>
    /* body {
      font-family: Arial, sans-serif;
      background: #f4f7f8;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    } */


    .Rst_container {
       background: #f4f7f8;
      font-family: Arial, sans-serif;
      display: flex;
      /* height: 150vh; */
      /* margin: 0; */
      /* padding: 0; */
      justify-content: center;
      align-items: center;
       /* min-height: 100vh; */
    }

    .RSt_form {
      background: #fff;
      width: 100%;
      max-width: 500px !important;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      box-sizing: border-box;
      margin-top: 30px !important;
      margin-bottom: 30px !important;

    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #444;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 5px;
      transition: border-color 0.3s;
      box-sizing: border-box;
    }

    input:focus, select:focus {
      border-color: #007bff;
      outline: none;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: #fff;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s;
      padding: 12px;
      border-radius: 5px;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>
  <div class="Rst_container "> 
  <form action="staff_registration.php" method="post" class="RSt_form">
    <h2>Staff Registration</h2>

    <!-- <label for="teach_id">Staff ID:</label>
    <input type="text" id="teach_id" name="teach_id" placeholder=" " required> -->

    <label for="teach_name">Name:</label>
    <input type="text" id="teach_name" name="teach_name" required>

    <label for="teach_category">Category:</label>
    <select id="teach_category" name="teach_category" required>
      <option value="Teaching">Teaching</option>
      <option value="Non-Teaching">Non-Teaching</option>
    </select>

    <label for="teach_email">Email:</label>
    <input type="email" id="teach_email" name="teach_email" required>

    <label for="teach_contact">Contact Number:</label>
    <input type="tel" id="teach_contact" name="teach_contact" pattern="[0-9]{10}" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <input type="submit" value="Register">
  </form>
</div>
</body>
</html>
