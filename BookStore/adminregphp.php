<?php
    $a=$_POST['fullname'];
    $b=$_POST['email'];
    $c=$_POST['password'];
    $d=$_POST['confirm_password'];
    $connect = mysqli_connect("localhost",'root', 'suraj1', 'bookstore');
    if (!$connect) {
        die("Connection failed: " . mysqli_connect_error());
    }
    if (isset($_POST['fullname']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm_password'])) {
        $sql = "INSERT INTO Adminlogin (fullname, email, password, confirm_password) VALUES ('$a', '$b', '$c', '$d')";
        if (mysqli_query($connect, $sql)) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($connect);
        }
    }
?>