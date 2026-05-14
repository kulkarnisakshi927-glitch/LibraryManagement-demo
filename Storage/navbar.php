<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Library Management System</title>
  <style>
    nav {
      background-color: #2c3e50;
      padding: 10px 20px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .h2{
      color: White;
    }

    nav h2 {
      margin: 0;
      
    }

    .nav-links {
      display: flex;
      gap: 20px;
    }

    .dropdown {
      position: relative;
    }

    .dropdown > a {
      color: white;
      text-decoration: none;
      padding: 8px 12px;
      margin-right: 48px;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #34495e;
      min-width: 200px;
      top: 100%;
      left: 0;
      z-index: 1;
    }

    .dropdown-content a {
      display: block;
      padding: 10px;
      color: white;
      text-decoration: none;
    }

    .dropdown-content a:hover {
      background-color: #1abc9c;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }
      .nav-links {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>

  <nav>
    <h2 class="h2">📚 Online Library Management System</h2>
    <div class="nav-links">
      <div class="dropdown">
        <a href="#">Register</a>
        <div class="dropdown-content">
          <a href="../MainPage/register_student1.php">Students Registration</a>
          <a href="../MainPage/staff_registration1.php">Staff Registration</a>
          <a href="../MainPage/librarian_registration1.php">Librarian Registration</a>
        </div>
      </div>

      <div class="dropdown">
        <a href="#">Login</a>
        <div class="dropdown-content">
          <a href="../MainPage/librarian_login1.php">Librarian Login</a>
          <a href="../MainPage/staff_login.php">Staff Login</a>
          <a href="../MainPage/student_login.php">Student Login</a>
        </div>
      </div>
    </div>
  </nav>
</body>
</html>
