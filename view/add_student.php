<?php
    require "../config.php";
    $statement = $pdo->prepare("SELECT * FROM groups");
    $statement->execute();
    $groups = $statement->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../model/add.php" method="post">
        <select name="group" id="">
            <?php foreach($groups as $group): ?>
                <option value="<?= $group['id'] ?>"><?= $group['name']?></option>
            <?php endforeach; ?>
        </select>
        <label>Имя</label>
        <input type="text" name="name">
        <button type="submit">Отправить лол</button>
    </form>
</body>
</html>