<?php
$servername="localhost";
$username="root";
$password="";
$database="sample";
$port=3306;
$conn = mysqli_connect($servername, $username, $password, $database, $port);
if ($conn) {
    echo("Database Connected");
}
else{
    echo("Database is not connected");
}
?>
