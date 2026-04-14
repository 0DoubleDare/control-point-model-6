<?php 
require "../config.php";

try {
    $sql = "INSERT INTO students(name, group_id) 
        VALUES (:name, :group_id)";
    $statement = $pdo->prepare($sql);
    $statement->execute([
        "name" => $_POST['name'],
        "group_id" => $_POST["group"]
    ]);
    header("Location: ../index.php");
} catch (PDOException $e) {
    echo "Ошибка добавления: " . $e->getMessage();
}
