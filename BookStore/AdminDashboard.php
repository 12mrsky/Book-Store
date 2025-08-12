<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Bookstore</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 110vh;
      background-color: #343a40;
      color: white;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
    }
    .sidebar a:hover {
      color:rgb(222, 102, 11);
      border-radius: 5px;
    }
    .card {
      border: none;
      border-radius: 1rem;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav class="col-md-2 d-none d-md-block sidebar p-3">

      <?php    
$a=$_SESSION['fullname'];
echo "<h3>Welcome, $a</h3>";
?>

        <h4 class="text-white">Admin Panel</h4>
        <ul class="nav flex-column">
          <li class="nav-item"><a href="#" class="nav-link">Dashboard</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Manage Books</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Orders</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Users</a></li>
          <li class="nav-item"><a href="AdminLogin.php" class="nav-link">Logout</a></li>

        </ul>
      </nav>

      <!-- Main content -->
      <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Dashboard</h1>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
          <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
              <div class="card-body">
                <h5 class="card-title">Total Books</h5>
                <p class="card-text"><?php
            $con = mysqli_connect('localhost','root','suraj1','bookstore');   
          if (!$con) {
              die("Connection failed: ".mysqli_connect_error());
          }
          $sql = "SELECT COUNT(*) as count FROM books ";
          $result = mysqli_query($con, $sql);
          $row = mysqli_fetch_array($result);
          $total= $row['count'];
          echo $total;
          mysqli_close($con);
          ?></p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
              <div class="card-body">
                <h5 class="card-title">Orders</h5>
                <p class="card-text"></p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
              <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text"></p>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
              <div class="card-body">
                <h5 class="card-title">Revenue</h5>
                <p class="card-text"></p>
              </div>
            </div>
          </div>
        </div>
<form enctype= "multipart/form-data" action="ADashboardphp.php" method="post">
        <!-- Add Book Form -->
        <div class="card mb-4">
          <div class="card-header bg-dark text-white">Add New Book</div>
          <div class="card-body">
              <div class="mb-3">
                <label for="bookTitle" class="form-label">Book Title</label>
                <input type="text" class="form-control" id="bookTitle" required  name="bookTitle"/>
              </div>
              <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" required name="author"/>
              </div>
              <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" required name="price"/>
              </div>
              <div class="mb-3">
                <label for="genre" class="form-label">Genre</label>
                <input type="text" class="form-control" id="genre" name="genre" required />
              </div>
              <div class="mb-3">
                <label for="cover" class="form-label">Book Cover (URL)</label>
                <input type="file" class="form-control" id="cover" name="url"/>
              </div>
              <button type="submit" class="btn btn-primary">Add Book</button>
          </div>
        </div>
        </form>


      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Footer -->
<footer class="mt-5 w-100 text-center py-4" style="background-color: #1a2a39; color: white;">
  <div class="container">
    <p class="mb-1">© 2025 Book Store. All rights reserved.</p>
    <small>Designed by Suraj Yadu</small>
  </div>
</footer>

</body>
</html>
