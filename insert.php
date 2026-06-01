<?php
    try{
        $pdo = new PDO("mysql:host=localhost;dbname=testdb","root","");

        $username = "Erela";

        $password = password_hash("mypassword",PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username,password) VALUES('$username','$password')";

        $pdo->exec($sql);

        echo "New record created successfully";


         $last_id=$pdo->lastInsertId();
      echo "New record created successfully.Last inserted id is" .$last_id;

    }      
    
    
    
         catch(Expetion $e){
        echo "error creating table".$e-getMessage();

    }


?>