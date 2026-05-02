<?php
include 'conn.php';
    $id=$_GET['id'];
    $query=mysqli_query($conn,"DELETE FROM student WHERE id=$id");
    header("location:index.php");
    exit;

?>