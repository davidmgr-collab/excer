<?php
$conn=mysqli_connect('localhost','root','','system');
if(!$conn){
    die("connection failed:" .mysqli_connect_err());
}
?>