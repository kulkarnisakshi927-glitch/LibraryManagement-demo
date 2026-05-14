      <!-- transition: 0.2s ease all; -->
 <?php
      include("../Storage/navbar.php");
  ?>
      
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Student</title>
  <style>


    .RS_container {
  font-family: Arial, sans-serif;
  background: #f4f7f8;
  /* margin: 0; */
  /* padding: 0; */
  display: flex;
  justify-content: center;
  /* align-items: center; */
  min-height: 100vh;
  /* margin-top:20px; */
}


.RS_form{
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 450px;
  margin-top: 50px;

}


.RS_h2 {
  text-align: center;
  margin-bottom: 20px;
  margin-top: 0px;
  color: #333;

  margin-top:20px !important;
}


label {
  display: block;
  margin-bottom: 6px;
  font-weight: bold;
  color: #555;
}

input, select, textarea {
  width: 100%;
  padding: 5px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  transition: border-color 0.3s;
}

input:focus, select:focus, textarea:focus {
  border-color: #007BFF;
  outline: none;
}


button {
  width: 100%;
  padding: 12px;
  background: #007BFF;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background: #0056b3;
}
  </style>
</head>
<body>
  <div class="RS_container ">  
  <form method="POST" action="register_student.php" class="RS_form">
    
  <div class="RS_h2">
    <h2 >Register Student</h2>
  </div>
  

    <label for="stud_name">Name:</label>
    <input type="text" id="stud_name" name="stud_name" placeholder="Enter FullName" required>

    <label for="stud_Email">Email:</label>
    <input type="email" id="stud_Email" name="stud_Email" placeholder="Enter Eamil" required>

    <label for="stud_Phone">Phone:</label>
    <input type="text" id="stud_Phone" name="stud_Phone" required>

    <label for="stud_Year">Year:</label>
    <select id="stud_Year" name="stud_Year" required>
      <option value="1">1</option>
      <option value="2">2</option>
      <option value="3">3</option>
    </select>

    <label for="stud_Address">Address:</label>
    <textarea id="stud_Address" name="stud_Address" rows="3" required></textarea>

    <label for="stud_Department">Department:</label>
    <select id="stud_Department" name="stud_Department" required>
      <option value="bca">Bachelor of Computer Application</option>
      <option value="hs">Home Science</option>
    </select>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Register Student</button>
  </form>

    </div>
</body>
</html>
