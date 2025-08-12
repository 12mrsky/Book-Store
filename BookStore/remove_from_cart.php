<?php
session_start();

// Make sure the book ID is set in the session
$a = $_GET['id'] ?? null;
if (!$a) {
    echo "No book selected.";
    exit;
}
if (isset($_GET['id'])) {
    $book_id = $_GET['id']; // Fixed typo from 'Bood_id' to 'Book_id'
    echo "<h3>Book ID: $book_id</h3>";

    // Connect to database
    $connect = mysqli_connect("localhost", "root", "suraj1", "bookstore");

    if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Prepare and execute the DELETE query
    $query1 = "DELETE FROM cart WHERE Book_id = '$book_id'";
    $result1 = mysqli_query($connect, $query1);

    if ($result1) {
        echo "Removed from cart";
    } else {
        echo "Error removing: " . mysqli_error($connect);
    }

    mysqli_close($connect);
} else {
    echo "Book ID not set in session.";
}
?>