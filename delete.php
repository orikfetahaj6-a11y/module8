<?php
 
try{
    
    $pdo = new PDO("mysql:host=localhost;dbname=testdb","root","");
    $sql = "ALTER TABLE users DROP COLUMN username";

    $pdo->exec($sql);

    echo "New record created successfully";


}

         catch(Expetion $e){
        echo "error creating table".$e-getMessage();
    
         }
?>
