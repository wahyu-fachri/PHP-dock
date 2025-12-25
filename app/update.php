<?php
include "db.php";
$id = $_GET['id'];

if ($_POST) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}

$data = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
    <input type="text" name="name" value="<?= $data['name'] ?>" required>
    <input type="email" name="email" value="<?= $data['email'] ?>" required>
    <button type="submit">Update</button>
</form>
