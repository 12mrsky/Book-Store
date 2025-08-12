<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    :root {
      --primary: #4a90e2;
      --background: linear-gradient(75deg, rgb(65, 47, 93), rgb(23, 110, 173));
      --text: #333;
      --card-bg: black;
      --border: #ddd;
      color: white;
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
      padding-top: 80px;
      color: black;
      flex-direction: column;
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

    .form-text,
    .form-label {
      color: white;
    }

    .register-card {
      background: var(--card-bg);
      padding: 30px;
      border-radius: 10px;
      max-width: 450px;
      width: 100%;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      color: var(--text);
    }

    h1 {
      text-align: center;
      margin-bottom: 25px;
      color: var(--primary);
    }
    .lab {
      color: white;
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
      <a href="#">Register</a>
    </div>
  </nav>

  <!-- Register Form -->
  <div class="register-card">
    <form method="POST" action="adminregphp.php">
      <h1>Admin Register</h1>
      
      <div class="mb-3">
        <label for="fullname" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="fullname" name="fullname" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required>
        <div class="form-text">We'll never share your email with anyone else.</div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Create Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register</button><br>
    </form>
      <label class="lab">ALREADYs Have An Account<a href="AdminLogin.php">Login</a></label>
  </div>
<!-- Footer -->
<footer class="mt-5 w-100 text-center py-4" style="background-color: #1a2a39; color: white;">
  <div class="container">
    <p class="mb-1">© 2025 Book Store. All rights reserved.</p>
    <small>Designed by Suraj Yadu</small>
  </div>
</footer>

</body>
</html>
