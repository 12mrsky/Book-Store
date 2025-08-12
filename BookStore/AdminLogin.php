<?php
session_start();  
?>
<!-- Save this as AdminLogin.php -->
<?php
if (isset($_POST['email']) && isset($_POST['password'])) {
    if (!isset($_POST['remember'])) {
        echo "<script>alert('Please check Remember Me before logging in.');</script>";
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Connect to database
        $connect = mysqli_connect('localhost', 'root', 'suraj1', 'bookstore');
        if (!$connect) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql = "SELECT * FROM Adminlogin WHERE email='$email' AND password='$password'";
        $result = mysqli_query($connect, $sql);

        if (mysqli_fetch_array($result) > 0) {

            $_SESSION['fullname'] = $row['fullname'];
            
            header("Location: AdminDashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid email or password');</script>";
        }

        mysqli_close($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <style>
    :root {
      --primary: #4a90e2;
      --background: linear-gradient(75deg, rgb(65, 47, 93), rgb(23, 110, 173));
      --text: #fff;
      --card-bg: black;
    }

    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    body {
      background: var(--background);
      color: white;
    }

    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding-top: 100px;
    }

    .navbar {
      background-color: rgb(26, 42, 57);
      color: white;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
    }

    .menu-icon {
      display: none;
      flex-direction: column;
      cursor: pointer;
    }

    .menu-icon span {
      height: 3px;
      width: 25px;
      background: white;
      margin: 4px 0;
    }

    .nav-links {
      display: flex;
      gap: 20px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 18px;
    }

    .nav-links a:hover {
      color: #e67e22;
    }

    @media (max-width: 768px) {
      .menu-icon {
        display: flex;
      }

      .nav-links {
        display: none;
        width: 100%;
        flex-direction: column;
        background-color: #2c3e50;
        margin-top: 10px;
      }

      #menu-toggle:checked + .menu-icon + .nav-links {
        display: flex;
      }

      .nav-links a {
        padding: 12px;
        border-top: 1px solid #3c5d75;
        text-align: center;
      }
    }

    .login-card {
      background: var(--card-bg);
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      color: var(--text);
    }

    h1 {
      text-align: center;
      margin-bottom: 25px;
      color: var(--primary);
    }

    footer {
      background-color: #1a2a39;
      color: white;
    }
    .form-text{
      color: white;
    }
    button{
      background-color:rgb(12, 114, 231);
      color: white;
      border: none;
      padding: 1px 10px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">Book Store</div>
  <input type="checkbox" id="menu-toggle">
  <label for="menu-toggle" class="menu-icon">
    <span></span>
    <span></span>
    <span></span>
  </label>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="Books.php">Books</a>
    <a href="Catagory.php">Categories</a>
    <a href="Contact.php">Contact</a>
    <a href="Login.php">Login</a>
  </div>
</nav>

<!-- Main Content -->
<main>
  <div class="login-card">
    <form method="POST" action="">
      <h1>Admin Login</h1>
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required>
        <div class="form-text">We'll never share your email with anyone else.</div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
        <label class="form-check-label" for="rememberMe">Remember me</label>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button><br>
    </form>
    <label>Forgot Password<a href="Adminforgotpassword.php">Reset</a></label>
      <label>Don't Have An Account<a href="Adminregister.php">Register</a></label>
  </div>
</main>

<!-- Footer -->
<footer class="text-center py-4">   

  <div class="container">
    <p class="mb-1">© 2025 Book Store. All rights reserved.</p>
    <small>Designed by Suraj Yadu</small>
  </div>
</footer>

</body>
</html>