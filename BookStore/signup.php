<?php
        
        $a= $_POST['Full_Name'];
        $b= $_POST['Email'];
        $c= $_POST['Create_Password'];
        $d= $_POST['Confirm_Password'];
        $e= $_POST['Id'];

        $conn = mysqli_connect("localhost", "root", "suraj1", "bookstore");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        if (isset($_POST['submit'])) {
            if ($c == $d) {
               echo $sql = "INSERT INTO signup (Full_Name, Email, Create_Password, Confirm_Password,Id) VALUES ('$a', '$b', '$c', '$d',$e)";
                if (mysqli_query($conn, $sql)) {
                    echo "New record created successfully";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                }
            } else {
                echo "Passwords do not match.";
            }
        }
        $conn->close();
        ?>