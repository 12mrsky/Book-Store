<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Online Book Store - Cart</title>
  <style>
    :root {
      --primary: #3c5d75;
      --dark: #1a1a1a;
      --light: #f4f4f4;
      --text: #333;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f0f4f8;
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
      font-size: 20px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      transition: opacity 0.2s;
    }

    .nav-links a:hover {
      opacity: 0.8;
    }

    .cart-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 30px 40px;
      justify-content: center;
    }

    .book-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 220px;
      padding: 15px;
      text-align: center;
    }

    .book-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 5px;
    }

    .book-title {
      font-size: 18px;
      font-weight: bold;
      margin: 10px 0 5px;
      color: var(--text);
    }

    .book-author {
      font-size: 14px;
      color: #555;
      margin-bottom: 10px;
    }

    .btn {
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .btn:hover {
      background-color: #2c4e68;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">📚 My E-BookStore</div>
  <?php
    $a = $_SESSION['Full_Name'];
    echo "<h3>Welcome $a</h3>";
  ?>
  <div class="nav-links">
    <a href="Dashboard.php">Home</a>
    <a href="Catagory.php">Categories</a>
    <a href="profile.php">Profile</a>
    <a href="viewcart.php">Cart</a>
    <a href="Login.php">Logout</a>
  </div>
</nav>

<div class="cart-container">
  <?php
    $connect = mysqli_connect("localhost", "root", "suraj1", "bookstore");
    if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $query = "SELECT * FROM cart WHERE User_Name='$a'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $bookId = $row['Book_id'];
            $query1 = "SELECT * FROM books WHERE bookTitle='$bookId'";
            $result1 = mysqli_query($connect, $query1);
            while ($row1 = mysqli_fetch_assoc($result1)) {
                echo "
                <div class='book-card'>
                  <img class='book-img' src='{$row1['Book_cover']}' alt='Book Cover'>
                  <div class='book-title'>{$row1['bookTitle']}</div>
                  <div class='book-author'>{$row1['author']}</div>
                  <div class='book-Price'>Price : {$row1['price']}$</div>
                  <a href='remove_from_cart.php?id={$row1['bookTitle']}'><button class='btn'>Remove from Cart</button></a><br><br>
                  <a href='buy.php?id={$row1['bookTitle']}'><button class='btn'>Buy Now</button></a>  
                  </div>
                ";
            }
        }
    } else {
        echo "<p>Your cart is empty.</p>";
    }

    mysqli_close($connect);
  ?>
</div>

</body>
</html>
