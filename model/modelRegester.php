<?php
    include('../config/config.php');
    $username =  $_POST['username'];
    echo $username;
    $email = $_POST['email'];
    echo $email;
    $password = $_POST['password'];
    echo $password;
    /* $confermepassword = $_POST['confermepassword'];
    echo $confermepassword; */
    if($connexion){
        $sql = $connexion;
        $query = "INSERT INTO users (username, email,password) VALUES (?,?,?)";
        $stmt = $sql->prepare($query);
        $stmt->execute([$username,$email,$password]);
        header('location:../model/users.php');
    }
