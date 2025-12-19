<?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
            
    try{
        $connexion = new PDO("mysql:host=$servername;dbname=gcontacts", $username, $password);
        echo("success connexion");
    }
            
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }