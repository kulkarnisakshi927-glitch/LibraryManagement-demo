<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Library Management System</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            margin:0; 
            padding:0;
            height: 80vh; 
        }
        header {
            background:#2c3e50;
            color:#fff; 
            padding:10px; 
        }
        header h2 {
            margin:0; 
            display:inline-block;
        }
        nav {
            float:right;
            position:relative;
        }
        nav a {
            color:#fff;
            text-decoration:none;
            margin:0 10px; 
            font-weight:bold;
        }
        nav a:hover {
            text-decoration:underline;
        }
       
        .dropdown {
            display:inline-block;
            position:relative;
        }
        .dropdown-content {
            display:none;
            position:absolute;
            right:0;
            background:#f9f9f9;
            min-width:200px;
            padding:10px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.2);
            z-index:1000;
        }
        .dropdown-content a {
            display:block;
            color:#2c3e50;
            padding:8px;
            text-decoration:none;
        }
        .dropdown-content a:hover {
            background:#ddd;
        }
        .dropdown:hover .dropdown-content {
            display:block;
        }
        main {
            text-align:center;
            padding:20px;
        }
        .banner {
            margin-top:20px;
        }
        .banner img { 
            width:80%;
            max-width:800px; 
            border-radius:8px;
        }
        footer {
            background:#2c3e50; 
            color:#fff;
            text-align:center;
            padding:5px; 
            margin-top:20px; 
        }
    </style>
</head>
<body>
    <header>
        <h2>📚Online Library Management System</h2>
        <nav>

            <div class="dropdown">
                <a href="#">Registration ▼</a>
                <div class="dropdown-content">
                    <a href="MainPage/register_student1.php">Students Registration</a>
                    <a href="MainPage/staff_registration1.php">Staff Registration</a>
                    <a href="MainPage/librarian_registration1.php">Librarian Registration</a>
                </div>
            </div>

         
            <div class="dropdown">
                <a href="#">Login ▼</a>
                <div class="dropdown-content">
                    <a href="MainPage/student_login.php">Students Login</a>
                    <a href="MainPage/staff_login.php">Staff Login</a>
                    <a href="MainPage/librarian_login1.php">Librarian Login</a>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- <h3>Welcome to the Library</h3> -->
        <div class="banner">
            <img src="photo.jpg" alt="Library Books">
        </div>
    </main>

    <footer>
        <p><?php echo date("Y-d-m"); ?> Women's college of Home science and BCA</p>
    </footer>
</body>
</html>
