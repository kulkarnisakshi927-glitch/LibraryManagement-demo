<?php
    include("../Storage/navbarHomePage.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Issue Book</title>
  <style>
    .body {
      font-family: Arial, sans-serif;
      background: #f4f7f8;;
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
      transition: 0.3s ease all;
    }

    button:hover {
      background: #0056b3;
      transform: scale(1.05);
    }
  </style>
</head>
<div class="body">
  <form method="POST" action="issue.php">
    <label>Book ID:</label>
    <input type="number" name="book_id" required><br><br>

    <label>Issue To:</label>
    <select name="role" id="role" onchange="toggleFields()" required>
        <option value="">--Select--</option>
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
    </select><br><br>

    <div id="studentField" style="display:none;">
        <label>Student ID:</label>
        <input type="number" name="stud_id"><br><br>
    </div>

    <div id="teacherField" style="display:none;">
        <label>Teacher ID:</label>
        <input type="number" name="teach_id"><br><br>
    </div>

    <button type="submit">Issue Book</button>
</form>

<script>
function toggleFields() {
    const role = document.getElementById("role").value;
    document.getElementById("studentField").style.display = (role === "student") ? "block" : "none";
    document.getElementById("teacherField").style.display = (role === "teacher") ? "block" : "none";
}
</script>

</div>
</html>
<?php
    include("../Storage/footer.php");
?>
