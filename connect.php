<?php 

    $host = "localhost";
    $user = "root";
    $pswrd = "";
    $db = "userauth";
    
    $conn = mysqli_connect(
        $host,
        $user,
        $pswrd,
        $db,
    );

    if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    }

?>