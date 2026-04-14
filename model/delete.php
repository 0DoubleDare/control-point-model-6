<?php
require "../config.php";

try {
    $sql = "DELETE FROM students WHERE students.id = :id";
    $statement = $pdo->prepare($sql);
    $statement->execute($_GET);
    header("Location: ../index.php");
} catch (PDOException $e) {
    echo "Ошибка удаления болван: " . $e->getMessage();
}

