<?php
    $servername = "localhost";
    $username = "vegefoods";
    $password = "vegefoods1234";
    $dbname = "vegefoods";

    $conn = mysqli_connect($servername, $username, $password, $dbname); 
    if (!$conn)
    {
    die ("Could not connect to MySQL
    Database".mysqli_error());
    }
     
?>