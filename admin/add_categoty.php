<?php
require '../db.php';
requireEditMode();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    
    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    $conn->query($sql);
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить категорию</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>➕ Добавить новую категорию</h2>
            <form method="post">
                <div class="form-group">
                    <label>Название категории *</label>
                    <input type="text" name="name" required placeholder="Например: Мебель, Одежда, Спорт...">
                </div>
                <div class="form-actions">
                    <a href="../index.php" class="btn-cancel">Отмена</a>
                    <button type="submit" class="btn-submit">Добавить</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>