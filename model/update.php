<?php
require "../config.php";

try {
    $sql = "
        UPDATE students SET name = :name, 
        group_id = :group_id 
        WHERE students.id = :id
    ";
    $statement = $pdo->prepare($sql);
    $statement->execute([
        "name" => $_POST['name'],
        "group_id" => $_POST['group'],
        "id" => $_POST['id']
    ]);
    header("Location: ../index.php");
} catch (PDOException $e) {
    echo "Ошибка обновленияяяяееяеяеяеяе: " . $e->getMessage();
}