
<?php
        session_start();
        $a = $_SESSION['Full_Name'];
        $bookId = $_GET['id'] ?? null;
        $connect = mysqli_connect("localhost", "root", "suraj1", "bookstore");
        
        $query = "INSERT INTO cart values ('$a','$bookId')";
            $result = mysqli_query($connect, $query);
          if($result){
            echo "<script>alert('Book added to cart successfully!');</script>";
          }else{
            echo "<script>alert('Failed to add book to cart.');</script>";
          }
           
        
?>