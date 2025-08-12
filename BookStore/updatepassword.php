<?php
session_start();
$con = mysqli_connect('localhost','root','suraj1','bookstore');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['Full_Name'];
    $current = $_POST['pass'];
    $new = $_POST['pass1'];
    $confirm = $_POST['pass2'];

    // Check if user exists and password matches
 $check = "SELECT * FROM signup WHERE Id='$id' AND Confirm_Password='$current'";
    $result = mysqli_query($con, $check);

    if (mysqli_num_rows($result) === 1) {
        if ($new === $confirm) {
            $update = "UPDATE signup SET Create_Password = '$new',Confirm_Password='$new' WHERE Id='$id'";
            if (mysqli_query($con, $update)) {
                $message = "<p class='success'>✅ Password updated successfully!</p>";
            } else {
                $message = "<p class='error'>❌ Error updating password.</p>";
            }
        } else {
            $message = "<p class='error'>⚠️ New passwords do not match.</p>";
        }
    } else {
        $message = "<p class='error'>❌ Invalid current password or ID.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Change Password</title>
  <style>
    :root {
      --primary: #3c5d75;
      --accent: #3c5d75;
      --light: #f4f4f4;
      --error: #e74c3c;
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
      align-items: center;
    }

    nav {
      background-color: var(--primary);
      padding: 15px 40px;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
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

    .container {
      background-color: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      margin-top: 50px;
      width: 320px;
      text-align: center;
    }

    .container h2 {
      color: var(--accent);
      margin-bottom: 20px;
    }

    .input-field {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .btn {
      width: 100%;
      padding: 10px;
      background: linear-gradient(135deg, var(--accent), #3c5d75);
      border: none;
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s ease-in-out;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .success {
      color: green;
      margin-top: 15px;
    }

    .error {
      color: var(--error);
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <nav>
    <div class="nav-logo">📚 MyBookStore</div>
    <div>
      <?php if (isset($_SESSION['Full_Name'])) echo "<strong>" . htmlspecialchars($_SESSION['Full_Name']) . "</strong>"; ?>
    </div>
    <div class="nav-links">
      <a href="Dashboard.php">Home</a>
      <a href="Catagory.php">Categories</a>
      <a href="#">Cart</a>
      <a href="profile.php">Profile</a>
      <a href="Login.php">Logout</a>
    </div>
  </nav>

  <div class="container">
    <h2>Change Password</h2>
    <form method="POST">
      <input type="text" name="Full_Name" class="input-field" placeholder="Full_Name" required>
      <input type="password" name="pass" class="input-field" placeholder="Current Password" required>
      <input type="password" name="pass1" class="input-field" placeholder="New Password" required>
      <input type="password" name="pass2" class="input-field" placeholder="Confirm Password" required>
      <button type="submit" class="btn">Update Password</button>
    </form>
    <?php echo $message; ?>

  </div>
</body>
</html>
