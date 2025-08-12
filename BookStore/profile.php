<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Profile | Online Book Store</title>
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
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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

    /* Profile Section */
    .profile-section {
      margin: 40px;
      background-color: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
      font-size: 24px;
      font-weight: bold;
      color: var(--text);
      text-align: center;
      margin-bottom: 30px;
    }

    .profile-info {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .info-item {
      font-size: 18px;
      color: #555;
    }

    .info-item span {
      font-weight: bold;
      color: var(--primary);
    }

    .edit-button {
      background-color: var(--primary);
      color: white;
      padding: 10px 20px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      align-self: center;
    }

    .edit-button:hover {
      background-color: #357abd;
    }

    /* Purchased Books Section */
    .purchased-books {
      margin-top: 40px;
      padding: 20px;
      background-color: #f9f9f9;
      border-radius: 12px;
    }

    .purchased-books h3 {
      text-align: center;
      font-size: 20px;
      color: var(--text);
      margin-bottom: 15px;
    }

    .book-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .book-card {
      background-color: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .book-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .book-card h4 {
      font-size: 16px;
      font-weight: bold;
      color: #333;
    }

    .book-card p {
      font-size: 14px;
      color: #777;
    }

    footer {
      background-color: #222;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      margin-top: 40px;
    }

    footer a {
      color: #4a90e2;
      text-decoration: none;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">📚 MyBookStore</div>
  <?php
            session_start();

            $a=$_SESSION['Full_Name'];
            echo "<h3>Welcome - $a</h3>";?>
  <div class="nav-links">
    <a href="Dashboard.php">Home</a>
    <a href="catagory.php">Categories</a>
    <a href="Catagory.php">Categories</a>
    <a href="card.php">Cart</a>
    <a href="profile.php">Profile</a>
    <a href="Login.php">Logout</a>

  </div>
</nav>

<div class="profile-section">
  <div class="profile-header">Your Profile</div>
  <div class="info-item"><span>ID:</span> <?php
            $a=$_SESSION['Id'];
            echo "<h3> $a</h3>";?>
  </div>
  <div class="profile-info">
    <div class="info-item"><span>Name:</span> <?php

            $a=$_SESSION['Full_Name'];
            echo "<h3> $a</h3>";?>
    </div>
    <div class="info-item"><span>Email:</span> <?php
            $a=$_SESSION['Email'];
            echo "<h3> $a</h3>";?></div>
    <div class="info-item"><span>Password:</span> ********</div>
    <span><a href="editprofile.php"><button class="edit-button" nam="edit">Edit Profile</button></a>
    <a href="updatepassword.php"><button class="edit-button" nam="editpass">Update Password</button></a></span>

  </div>
</div>

<footer>
  &copy; 2025 MyBookStore | Contact us at <a href="mailto:support@bookstore.com">support@bookstore.com</a><br>
  Follow us on <a href="#">Instagram</a>, <a href="#">Twitter</a>, <a href="#">Facebook</a>
  <small>Designed by Suraj Yadu</small>
</footer>

</body>
</html>
