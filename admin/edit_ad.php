<?php
require '../db.php';
requireEditMode();

$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = (int)$_POST['category_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : 'NULL';
    $contact = $conn->real_escape_string($_POST['contact']);
    
    $sql = "UPDATE ads SET 
            category_id=$category_id, 
            title='$title', 
            description='$description', 
            price=$price, 
            contact='$contact' 
            WHERE id=$id";
    $conn->query($sql);
    header("Location: ../index.php");
    exit;
}

$result = $conn->query("SELECT * FROM ads WHERE id=$id");
$ad = $result->fetch_assoc();

$result_cat = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = [];
while ($row = $result_cat->fetch_assoc()) {
    $categories[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать объявление</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>✏️ Редактировать объявление</h2>
            <form method="post">
                <div class="form-group">
                    <label>Категория *</label>
                    <select name="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $ad['category_id'] ? 'selected' : '' ?>>
                                <?= h($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Заголовок *</label>
                    <input type="text" name="title" value="<?= h($ad['title']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description"><?= h($ad['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Цена (руб)</label>
                    <input type="number" step="0.01" name="price" value="<?= h($ad['price']) ?>">
                </div>
                <div class="form-group">
                    <label>Контакт *</label>
                    <input type="text" name="contact" value="<?= h($ad['contact']) ?>" required>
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