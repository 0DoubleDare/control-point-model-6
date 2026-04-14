<?php 
try {
    $pdo = new PDO("mysql:host=localhost;dbname=students", "root", "");
} catch(PDOException $error) {
    echo $error->getMessage();
}
