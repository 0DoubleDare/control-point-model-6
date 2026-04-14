<?php
require "../config.php";
    $statement = $pdo->prepare("SELECT * FROM groups");
    $statement->execute();
    $groups = $statement->fetchAll();
    $statement = $pdo->prepare('SELECT * FROM students WHERE students.id = :id');
    $statement->execute($_GET);
    $student = $statement->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Апдейтээээээ</title>
</head>
<body>
    <form action="../model/update.php" method="post">
        <select name="group" id="">
            <?php foreach($groups as $group): ?>
                <option value="<?= $group['id'] ?>"><?= $group['name']?></option>
            <?php endforeach; ?>
        </select>
        <label>Имя</label>
        <input type="text" name="name" value="<?= $student['name'] ?>">
        <input type="hidden" value="<?= $_GET['id'] ?>" name="id">
        <button type="submit">Отправить обнову лоллололололололол</button>
    </form>
</body>
</html>