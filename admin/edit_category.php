<?php
require '../db.php';
requireEditMode();

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    
    $sql = "UPDATE categories SET name='$name' WHERE id=$id";
    $conn->query($sql);
    header("Location: ../index.php");
    exit;
}

$result = $conn->query("SELECT * FROM categories WHERE id=$id");
$category = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать категорию</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>✏️ Редактировать категорию</h2>
            <form method="post">
                <div class="form-group">
                    <label>Название категории</label>
                    <input type="text" name="name" value="<?= h($category['name']) ?>" required>
                </div>
                <div class="form-actions">
                    <a href="../index.php" class="btn-cancel">Отмена</a>
                    <button type="submit" class="btn-submit">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>