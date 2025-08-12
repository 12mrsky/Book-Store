<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Online Book Store</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f4f4f4;
    }

    /* Navbar */
    .navbar {
      background-color: #2c3e50;
      color: white;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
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
      font-size: 13px;
      border: 2px solid #ccc;
      border-radius: 8px;
    }

    .search-bar button {
      padding: 10px 15px;
      background-color: #3c5d75;
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
    }
    /* Hero Section */
    .hero {
      background: url('bookseller-retail.jpg') no-repeat center center/cover;
      height: 400px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
    }

    .hero h1 {
      font-size: 48px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    /* Featured Books */
    .section {
      padding: 40px 20px;
      text-align: center;
    }

    .section h2 {
      font-size: 32px;
      margin-bottom: 20px;
      color: #333;
    }

    .books {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      padding: 20px 0;
    }

    .book {
      background-color: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .book img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 5px;
    }

    .book h3 {
      margin-top: 10px;
      font-size: 18px;
      color: #333;
    }

    .book p {
      color: #666;
      font-size: 14px;
      margin-top: 5px;
    }

    /* Toggle Buttons */
    .view-more-toggle {
      display: none;
    }

    .view-more-button {
      display: block;
      width: 180px;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #3c5d75;
      color: white;
      text-align: center;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .view-more-button:hover {
      background-color: #2c4560;
    }

    .extra-books {
      display: none;
      animation: fadeIn 0.5s ease-in-out;
    }

    #viewMoreToggle:checked ~ .extra-books {
      display: grid;
    }

    #viewMoreToggle:checked ~ #viewMoreBtn {
      display: none;
    }

    #viewMoreToggle:not(:checked) ~ #viewLessBtn {
      display: none;
    }

    #viewMoreToggle:checked ~ #viewLessBtn {
      display: block;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Footer */
    .footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    @media (max-width: 500px) {
      .hero h1 {
        font-size: 32px;
      }

      .section h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">E-Book Store</div>
    <input type="checkbox" id="menu-toggle">
    <label for="menu-toggle" class="menu-icon">
      <span></span>
      <span></span>
      <span></span>
    </label>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="AdminLogin.php">Admin Login</a>
      <a href="Books.php">Books</a>
      <a href="#">Cart</a>
      <a href="Contact.php">Contact</a>
      <a href="Login.php">User Login</a>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Discover Your Next Favorite Book</h1>
  </section>

  <!-- Featured Books -->
  <section class="section">
    <h2>Featured Books</h2>

    <div class="search-bar">
      <input type="text" placeholder="Search books...">
      <button>Search</button>
    </div>

    <section class="books">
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
              <div class='book'>
                <img src='{$row['Book_cover']}' alt='Book Cover'>
                <h3>{$row['bookTitle']}</h3>
                <p>{$row['genre']}</p>
              </div>
            ";
          }
        } else {
          echo "<p>No books found.</p>";
        }

        mysqli_close($connect);
      ?>
    </section>

    <!-- View More / View Less Toggle -->
    <input type="checkbox" id="viewMoreToggle" class="view-more-toggle">
    <label for="viewMoreToggle" class="view-more-button" id="viewMoreBtn">View More</label>

    <div class="books extra-books">
      <!-- Extra books will be shown here -->
    </div>

    <label for="viewMoreToggle" class="view-more-button" id="viewLessBtn">View Less</label>
  </section>

  <!-- Footer -->
  <footer class="footer">
    &copy; 2025 Online Book Store. All rights reserved.
  </footer>

</body>
</html>
