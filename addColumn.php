<?php
 
try{
    
    $pdo = new PDO("mysql:host=localhost;dbname=testdb","root","");
    $sql = "ALTER TABLE products ADD email VARCHAR(255)";

    $pdo->exec($sql);

    echo "New record created successfully";


}

         catch(Expetion $e){
        echo "error creating table".$e-getMessage();
    
         }
?>
