<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library Management System</title>
  <style>
    
.navbar {
  background-color: #333;       
  overflow: hidden;           
  display: flex;           
  flex-wrap: wrap;             
}


.navbar a {
  color: white;                
  text-align: center;
  padding: 14px 20px;          
  text-decoration: none;        
  transition: background 0.3s;  
}


.navbar a:hover {
  background-color: #575757; 
}


@media screen and (max-width: 600px) {
  .navbar {
    flex-direction: column;
  }
  .navbar a {
    text-align: left;
    padding: 4px;
  }
}

  </style>
</head>
<body>
<nav class="navbar">
  
  <a href="main.html">Home</a>
  <a href="book.php">Books</a>
  <a href="student.php">Student</a> 
  <a href="staff.php">Staff</a>
  <a href="transaction.php">Issue/Return</a> 
  <a href="D1.php">FYBCA </a>
  <a href="D2.php">SYBCA </a>
  <a href="D3.php">TYBCA </a>
  <a href="hs.php">FYBSC  </a>
  <a href="hs1.php">SYBSC  </a>
  <a href="hs2.php">TYBSC   </a>
</nav>

  


</body>
</html>
 <!-- <a href="javascript:history.back()">⬅ Back</a> -->
