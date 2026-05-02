<?php
include 'conn.php';
$query=mysqli_query($conn,"SELECT * FROM student");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add user</h1>
    <a href="add.php" class="add">Add user</a>
   <table>
    <tr>
         <th>no</th>
    <th>name</th>
    <th>email</th>
    <th>password</th>
    <th>action</th>
    </tr>
    <?php
    $no=1;
    while($user=mysqli_fetch_assoc($query)):
    ?>
    <tr>
        <td><?= $no++?></td>
        <td><?= $user['name']?></td>
        <td><?= $user['email']?></td>
        <td><?= $user['password']?></td>
        <td>
            <a href="edit.php?id=<?= $user['id']?>" class="btn-edit">edit</a>
            <a href="delete.php?id=<?= $user['id']?>" class="btn-delete">delete</a>
        </td>
    </tr>
    <?php endwhile;?>
   </table>
</body>
</html>