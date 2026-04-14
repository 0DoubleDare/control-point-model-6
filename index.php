<?php
require "./config.php";
$students = $pdo->query("
    SELECT
        students.id,
        students.name,
        groups.name AS group_name
    FROM students JOIN groups
    ON students.group_id = groups.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анрдюха Старший</title>
</head>
<body>
    <a href="./view/add_student.php">Добавить студента</a>
    <table border="2">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Группа</th>
                <th>Действия</th> 
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $student): ?>
                <tr>
                    <td><?= $student['id'] ?></td>
                    <td><?= $student['name'] ?></td>
                    <td><?=  $student['group_name'] ?></td>
                    <td>
                        <a href="./view/update_student.php?id=<?=$student['id']?>">Редактировать</a>
                        <a href="./model/delete.php?id=<?=$student['id']?>" onclick="confirm('LOLOLOL')">Удалить епта</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <table></table>
</body>
</html>