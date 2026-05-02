<?php
include 'conn.php';
$id=$_GET['id'];
$query=mysqli_query($conn ,"select * from student where id=$id");
$user=mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit user</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit user</h1>
    <form action="action.php" method="POST">
<input type="text" name="name" value="<?= $user['name']?>"><br><br>
<input type="email" name="email" value="<?= $user['email']?>"><br><br>
<input type="password" name="password" value="<?= $user['password']?>"><br><br>
<input type="submit" name="submit" class="submit">
<a href="index.php" class="cancel">Cancel</a>
    </form>
</body>
</html>