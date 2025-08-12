<?php
session_start();    
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Online Book Store</title>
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

    .search-bar {
      margin: 20px auto 0;
      max-width: 600px;
      padding: 10px;
      display: flex;
      gap: 10px;
    }

    .search-bar input {
      flex: 1;
      padding: 10px;
      font-size: 16px;
      border: 2px solid #ccc;
      border-radius: 8px;
    }

    .search-bar button {
      padding: 10px 15px;
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    header {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      margin: 25px 0 10px;
      color: #2c3e50;
    }

    .book-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      padding: 30px 40px;
      flex: 1;
    }

    .book-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .book-card:hover {
      transform: scale(1.03);
    }

    .book-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
    }

    .book-title {
      font-size: 16px;
      font-weight: bold;
      margin: 10px 15px 3px;
      color: var(--text);
    }

    .book-author {
      margin: 0 15px 10px;
      font-size: 14px;
      color: #555;
    }

    .btn {
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 8px 12px;
      margin: 0 15px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }

    .btn:hover {
      background-color: #357ABD;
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

    @media (max-width: 768px) {
      .nav-links {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }
      .search-bar {
        flex-direction: column;
        padding: 15px;
      }
    }
    i{
      font-size: 20px;
      color: white;
      margin-left: 10px;
      
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">📚 My E-BookStore</div>
  <?php
    if(isset($_SESSION['Full_Name']) ) {
    // User is logged in
  } else {
    // Redirect to login page or show an error message
    header("Location: Login.php");
    exit();
  }
        $a = $_SESSION['Full_Name'];
    echo "<h3>Welcome  $a</h3>";
  ?>
  <div class="nav-links">
    <a href="Dashboard.php">Home</a>
    <a href="Catagory.php">Categories</a>
    <a href="profile.php">Profile</a>
    <a href="viewcart.php">ViewCart</a>
    <a href="Login.php">Logout</a>
  </div>
</nav>

<div class="search-bar">
  <input type="text" placeholder="Search books...">
  <button>Search</button>
</div>

<header>Discover Your Next Favorite Book</header>

<section class="book-grid">
  <?php
    $connect = mysqli_connect("localhost", "root", "suraj1", "bookstore");
    if (!$connect) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $query = "SELECT * FROM books";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <div class='book-card'>
              <img class='book-img' src='{$row['Book_cover']}' alt='Book Cover'>
              <div class='book-title'>{$row['bookTitle']}</div>
              <div class='book-author'>{$row['genre']}</div>
              <div class='book-price'> Price: $row[price]$</div>
           <a href='card.php?id={$row['bookTitle']}' > <button class='btn'>Add To Cart</button></a>
            </div>
            ";
        }
    } else {
        echo "<p>No books found.</p>";
    }

    mysqli_close($connect);
  ?>
</section>

<footer>
  &copy; 2025 MyBookStore | Contact us at <a href="mailto:support@bookstore.com">support@bookstore.com</a><br>
  Follow us on <a href="#">Instagram</a>, <a href="#">Twitter</a>, <a href="#">Facebook</a>
  <small>Designed by Suraj Yadu</small>

</footer>

</body>
</html>
