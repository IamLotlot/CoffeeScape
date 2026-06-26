<?php
    //Database
    $email = $_POST['email'];
    $password = $_POST['password'];

    $deletesql = "DELETE FROM `online`";
    $sql = "INSERT INTO `online`(email, password) VALUES ('$email', '$password')";
    mysqli_query($conn, $deletesql, $sql);
?>