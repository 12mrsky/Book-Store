
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Select Category</title>
  <style>
    
    :root {
      --primary: #3c5d75;
      --dark: #1a1a1a;
      --light: #f4f4f4;
      --text: #333;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(90deg, #f0f0f0, #e0f7fa);
      display: flex;
      flex-direction: column;
      font-family: Arial, sans-serif;
      background: #e0f7fa;
      display: flex;
      align-items: center;
      height: 100vh;
    
    }

    /* Navbar */
    nav {
      background-color: var(--primary);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      flex-wrap: wrap;
      width: 100%;
    }

    .nav-logo {
      font-size: 22px;
      font-weight: bold;
    }

    .nav-links {
      display: flex;
      gap: 25px;
      font-size: 16px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      transition: opacity 0.2s;
    }

    .nav-links a:hover {
      opacity: 0.8;
    }

    .form-box {
      background-color: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 350p;
      margin-top: 10%;
    }
    h2 {
      text-align: center;
      color: #3c5d75;
    }
    select {
      width: 100%;
      padding: 10px;
      margin-top: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      padding: 10px;
      background-color: #3c5d75;
      color: white;
      border: none;
      border-radius: 6px;
      margin-top: 15px;
      cursor: pointer;
    }
    button:hover {
      background-color: #2c4560;
    }
  </style>
</head>
<body>
<nav>
  <div class="nav-logo">📚 My E-BookStore</div>
  
  <?php
session_start();    
if(isset($_SESSION['Full_Name']) ) {
    // User is logged in
  } else {
    // Redirect to login page or show an error message
    header("Location: Login.php");
    exit();
  }
  // Display the welcome message
  
$a=$_SESSION['Full_Name'];
echo "<h3>Welcome, $a</h3>";
?>
  <div class="nav-links">
    <a href="Dashboard.php">Home</a>
    <a href="Catagory.php">Categories</a>
    <a href="profile.php">Profile</a>
    <a href="card.php">Cart</a>
    <a href="Login.php">Logout</a>

  </div>
</nav>

  <div class="form-box">
    <h2>Select Book Category</h2>
    <form method="POST">
      <select name="category" required>
        <option value="">-- Select Category --</option>
             </select>
      <button type="submit">Go to Category</button>
    </form>
  </div>
</body>
</html>
