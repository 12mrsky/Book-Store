<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us | Online Book Store</title>
  <style>
    :root {
      --primary: #4a90e2;
      --background: linear-gradient(75deg,rgb(65, 47, 93),rgb(23, 110, 173)); /* Gradient Background */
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
      flex-direction: column;
      padding-top: 60px;
    }

    /* Navbar */
    .navbar {
      background-color: #2c3e50;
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

    /* Contact Section */
    .contact-section {
      padding: 40px 20px;
      text-align: center;
      color: white;
    }

    .contact-section h2 {
      font-size: 32px;
      margin-bottom: 20px;
      color: #fff;
    }

    .contact-form {
      background-color: var(--card-bg);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      margin: 0 auto;
      color: #333;
    }

    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid var(--border);
      border-radius: 6px;
      font-size: 15px;
    }

    .contact-form button {
      padding: 12px;
      background: var(--primary);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .contact-form button:hover {
      background: #357ABD;
    }

    @media (max-width: 768px) {
      .contact-form {
        padding: 15px;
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
      <span></span>
      <span></span>
      <span></span>
    </label>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="#">Books</a>
      <a href="catagory.php">Categories</a>
      <a href="Contact.php">Contact</a>
      <a href="Login.php">Login</a>
    </div>
  </nav>

  <!-- Contact Us Section -->
  <section class="contact-section">
    <h2>Contact Us</h2>
    <div class="contact-form">
      <form>
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea placeholder="Your Message" rows="5" required></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>
  </section>

</body>
</html>
