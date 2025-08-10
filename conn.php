<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "all-india";

$conn = mysqli_connect($servername,$username,$password,$dbname);
if($conn){
    // echo "connection successfully";
}
else{
 echo "mysqli_connect_error()";
}
?>