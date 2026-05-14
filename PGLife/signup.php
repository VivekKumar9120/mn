<?php
include "includes/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
    mysqli_query($conn, $query);

    echo "Signup Successful!";
}
?>

<form method="POST">
    <input name="name" placeholder="Name">
    <input name="email" placeholder="Email">
    <input name="password" type="password" placeholder="Password">
    <button type="submit">Signup</button>
</form>