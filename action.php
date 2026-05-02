<?php
include 'conn.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    header("location:index.php");
    $query=mysqli_query($conn , " insert into student(id,name,email,password) values('','$name','$email','$password')");
    exit;
}

if(isset($_POST['submit'])){
    $name=$_GET['id'];
    $email=$_POST['email'];
    $passwordl=$_POST['password'];
    $query=mysqli_query($conn , "UPDATE * FROM student WHERE name='$name',email='$email','password='$password''");
    header("location:index.php");
    exit;
}

if(isset($_POST['submit'])){
    $name=$_GET['id'];
    $query=mysqli_query($conn , "DELETE FROM student WHERE id=$id");
    header("location:index.php");
    exit;
}



?>