<?php
    session_start();
?>

<?php
// Handle Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Connect to the database
    $con = mysqli_connect("localhost", "root", "suraj1", "bookstore");
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Sanitize input
    $email = mysqli_real_escape_string($con, $email);
    $password = mysqli_real_escape_string($con, $password);

    // Query to check if the user exists
    $query = "SELECT * FROM signup WHERE Email='$email' AND Create_Password='$password'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        // Get user information and store in session variables
        $row = mysqli_fetch_assoc($result);
        $_SESSION['Id'] = $row['Id'];
        $_SESSION['Full_Name'] = $row['Full_Name'];
        $_SESSION['Email'] = $row['Email'];

        // Redirect to dashboard.php after login
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password.');</script>";
    }

    // Close the database connection
    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Online Book Store</title>
  <style>
    :root {
      --primary: #4a90e2;
      --background: linear-gradient(75deg, rgb(65, 47, 93), rgb(23, 110, 173));
      --text: #333;
      --card-bg: #fff;
      --border: #ddd;
    }
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
      background: var(--background);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding-top: 60px;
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
    #menu-toggle {
      display: none;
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
    .wrapper {
      display: flex;
      max-width: 900px;
      width: 100%;
      background: var(--card-bg);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(62, 59, 59, 0.08);
      flex-wrap: wrap;
      margin-top: 30px;
    }
    .image-side {
      flex: 1 1 40%;
      min-height: 400px;
      background: url('7151.jpg') no-repeat center center;
      background-size: cover;
    }
    .form-side {
      flex: 1 1 60%;
      padding: 40px 30px;
      position: relative;
      background-color: black;
    }
    input[type="radio"] {
      display: none;
    }
    .toggle {
      display: flex;
      justify-content: space-between;
      background: rgb(231, 226, 226);
      border-radius: 30px;
      overflow: hidden;
      margin-bottom: 30px;
      position: relative;
    }
    .toggle label {
      flex: 1;
      padding: 10px 0;
      text-align: center;
      font-weight: 600;
      color: #555;
      cursor: pointer;
      z-index: 2;
      position: relative;
      transition: color 0.3s;
    }
    .toggle::before {
      content: '';
      position: absolute;
      width: 50%;
      height: 100%;
      background: var(--primary);
      top: 0;
      left: 0;
      border-radius: 30px;
      transition: transform 0.3s ease;
      z-index: 1;
    }
    #signup:checked ~ .form-side .toggle::before {
      transform: translateX(100%);
    }
    #login:checked ~ .form-side .toggle label[for="login"],
    #signup:checked ~ .form-side .toggle label[for="signup"] {
      color: #fff;
    }
    .form-wrapper {
      display: none;
      animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    #login:checked ~ .form-side .login-form {
      display: block;
    }
    #signup:checked ~ .form-side .signup-form {
      display: block;
    }
    .form-title {
      text-align: center;
      font-size: 22px;
      color: #fff;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    input {
        width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid var(--border);
      border-radius: 6px;
      font-size: 15px;
    }
    button {
        width: 100%;
      padding: 12px;
      background: var(--primary);
      color: #fff;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #357ABD;
    }
    @media (max-width: 768px) {
      .wrapper {
        flex-direction: column;
      }
      .image-side {
        height: 200px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">Book Store</div>
    <input type="checkbox" id="menu-toggle">
    <label for="menu-toggle" class="menu-icon">
    
    </label>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="Books.php">Books</a>
      <a href="Catagory.php">Categories</a>
      <a href="Contact.php">Contact</a>
      <a href="Login.php">Login</a>
    </div>
  </nav>

  <!-- Login & Signup Form -->
  <div class="wrapper">
    <!-- Toggle Buttons -->
    <input type="radio" id="login" name="toggle" checked>
    <input type="radio" id="signup" name="toggle">

    <!-- Image Section -->
    <div class="image-side"></div>

    <!-- Form Section -->
    <div class="form-side">
      <div class="toggle">
        <label for="login">Login</label>
        <label for="signup">Sign Up</label>
      </div>

      <div class="forms">
        <!-- Login Form -->
        <div class="form-wrapper login-form">
          <div class="form-title">Welcome Back</div>
          <form method="post" action="">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login_submit">Login</button>
          </form>
        </div>

        <!-- Signup Form -->
         <form action="signup.php" method="post">
        <div class="form-wrapper signup-form">
          <div class="form-title">Create an Account</div>
          <form action="signup.php" method="post">
            <input type="text" name="Id" placeholder="User Id" required>
            <input type="text" name="Full_Name" placeholder="Full_Name" required>
            <input type="email" name="Email" placeholder="Email" required>
            <input type="password" name="Create_Password" placeholder="Create_Password" required>
            <input type="password" name="Confirm_Password" placeholder="Confirm_Password" required>
            <button type="submit" name="submit">Sign Up</button>
          </form>
        </div>
      </div>
      </form>
    </div>
  </div>

</body>
</html>
