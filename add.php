<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add user</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>add user</h1>
    <form action="action.php" method="POST">
<input type="text" name="name" placeholder="enter names"><br><br>
<input  type="email" name="email"  placeholder="enter email" ><br><br>
<input type="text" name="password"  placeholder="enter password"><br><br>
<input type="submit" name="submit" class="submit">
<a href="index.php" class="cancel">Cancel</a>
</form>
</body>
</html>