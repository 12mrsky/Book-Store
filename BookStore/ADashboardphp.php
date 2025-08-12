<?php
    $a = $_POST['bookTitle'];
    $b = $_POST['author'];
    $c = $_POST['price'];
    $d = $_POST['genre'];
    $e = $_FILES['url'] ['tmp_name'];
    $f = $_FILES['url'] ['name'];
$conn = mysqli_connect("localhost", "root", "suraj1", "bookstore");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "INSERT INTO books (bookTitle, author, price, genre, Book_cover) VALUES ('$a', '$b', '$c', '$d', '$f')";
if (mysqli_query($conn, $sql)) {
    echo "New book added successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
// Close the connection
mysqli_close($conn);
?>