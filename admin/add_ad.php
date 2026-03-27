<?php
require '../db.php';
requireEditMode();

$selected_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$result = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = (int)$_POST['category_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : 'NULL';
    $contact = $conn->real_escape_string($_POST['contact']);
    
    $sql = "INSERT INTO ads (category_id, title, description, price, contact) 
            VALUES ($category_id, '$title', '$description', $price, '$contact')";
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
    <title>Добавить объявление</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>➕ Добавить новое объявление</h2>
            <form method="post">
                <div class="form-group">
                    <label>Категория *</label>
                    <select name="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $selected_cat == $cat['id'] ? 'selected' : '' ?>>
                                <?= h($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Заголовок *</label>
                    <input type="text" name="title" required placeholder="Например: Продам iPhone 13">
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" placeholder="Подробное описание товара или услуги..."></textarea>
                </div>
                <div class="form-group">
                    <label>Цена (руб)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00">
                </div>
                <div class="form-group">
                    <label>Контакт *</label>
                    <input type="text" name="contact" required placeholder="Телефон, email или другой способ связи">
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