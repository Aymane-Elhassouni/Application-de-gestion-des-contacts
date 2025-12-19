<?php

include('../config/config.php');

if($connexion){
    $sql = $connexion;
    $query = "SELECT username,password FROM users";
    $stmt = $sql->prepare($query);
    $stmt->execute([]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    session_start();
    $_SESSION['users'] = $users;
    header('location:../pages/accueil.php');
}