<?php

    try{
        $pdo = new PDO("mysql:host=localhost;dbname=fetajj","root","");

        $sql = "DROP TABLE users";

        $pdo ->exec($sql);

        echo" record deleted succesfully";
        
    }catch(Exception $e){
        echo "Error deleting record".$e->getMessage();
    }
?>