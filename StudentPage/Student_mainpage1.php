
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>student mainPage</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f7f8;
    }
    .navbar {
      background: #333;
      overflow: hidden;
    }
    .navbar a {
      float: left;
      display: block;
      color: #f2f2f2;
      text-align: center;
      padding: 14px 20px;
      text-decoration: none;
    }
    .navbar a:hover {
      background: #ddd;
      color: black;
    }
    .search-bar {
      text-align: center;
      margin: 20px;
    }
  
    .search-bar input[type="submit"] {
      padding: 10px 20px;
      font-size: 16px;
      background: #333;
      color: #fff;
      border: none;
      cursor: pointer;

    }
    .search-bar input[type="submit"]:hover {
      background: #ddd;
    }
    .content {
      padding: 20px;
      text-align: center;
    }
    footer {
      background: #333;
      color: #fff;
      text-align: center;
      padding: 5px;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <a href="../StudentPage/book.php">Books</a>
    <!-- <a href="student.php">Student</a>
    <a href="staff.php">Teacher/Nonteacher</a> -->
   
  </div>
  
  <div class="content">
    <h1>Welcome </h1>
    <h1>women's college of homescience and BCA</h1>
  </div>

  <div class="search-bar">
    <form action="../StudentPage/search_book1.php" method="post">
      <input type="submit" value="Search book">
    </form>
    <script></script>
  </div>


  <footer>
    <p>2026</p>
  </footer>
</body>
</html>



