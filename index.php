<?php
require 'db.php';
session_start();

$result = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

$selected_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$edit_mode = isEditMode();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доска объявлений</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $edit_mode ? 'edit-mode' : '' ?>">
    <header>
        <div class="container header-content">
            <div class="logo">
                <h1>📢 Доска объявлений</h1>
                <p>Покупай и продавай!</p>
            </div>
            <div>
                <a href="admin/edit_mode.php" class="edit-btn <?= $edit_mode ? 'active' : '' ?>">
                    <?= $edit_mode ? '✏️ Режим редактирования' : '🔧 Включить редактирование' ?>
                </a>
            </div>
        </div>
    </header>

    <div class="categories">
        <div class="container">
            <ul>
                <li><a href="index.php">Все объявления</a></li>
                <?php foreach ($categories as $cat): ?>
                    <li><a href="?cat=<?= $cat['id'] ?>"><?= h($cat['name']) ?></a></li>
                <?php endforeach; ?>
                <?php if ($edit_mode): ?>
                    <li><a href="admin/add_category.php" style="background:#4caf50; color:white;">+ Добавить категорию</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="container ads">
        <?php if ($selected_cat > 0): ?>
            <?php
            
            $result = $conn->query("SELECT * FROM categories WHERE id = $selected_cat");
            $current_cat = $result->fetch_assoc();
            
            $result = $conn->query("SELECT * FROM ads WHERE category_id = $selected_cat ORDER BY created_at DESC");
            $ads = [];
            while ($row = $result->fetch_assoc()) {
                $ads[] = $row;
            }
            ?>
            <div class="category-block">
                <div class="category-title">
                    <span><?= h($current_cat['name']) ?></span>
                    <?php if ($edit_mode): ?>
                        <div class="category-actions">
                            <a href="admin/edit_category.php?id=<?= $selected_cat ?>" class="btn-edit">✏️ Редактировать категорию</a>
                            <a href="admin/delete_category.php?id=<?= $selected_cat ?>" class="btn-delete" onclick="return confirm('Удалить категорию? Все объявления тоже удалятся!')">🗑️ Удалить категорию</a>
                            <a href="admin/add_ad.php?cat=<?= $selected_cat ?>" class="btn-add">+ Добавить объявление</a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="ads-grid">
                    <?php if (count($ads) == 0): ?>
                        <p>Нет объявлений в этой категории</p>
                    <?php else: ?>
                        <?php foreach ($ads as $ad): ?>
                            <div class="ad-item">
                                <?php if ($edit_mode): ?>
                                    <div class="ad-actions">
                                        <a href="admin/edit_ad.php?id=<?= $ad['id'] ?>" class="btn-edit">✏️</a>
                                        <a href="admin/delete_ad.php?id=<?= $ad['id'] ?>" class="btn-delete" onclick="return confirm('Удалить объявление?')">🗑️</a>
                                    </div>
                                <?php endif; ?>
                                <h3><?= h($ad['title']) ?></h3>
                                <div class="price"><?= $ad['price'] ? number_format($ad['price'], 0, '.', ' ') . ' руб.' : 'Цена не указана' ?></div>
                                <div class="description"><?= nl2br(h($ad['description'])) ?></div>
                                <div class="contact">📞 <?= h($ad['contact']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($categories as $cat): ?>
                <?php
                $result = $conn->query("SELECT * FROM ads WHERE category_id = {$cat['id']} ORDER BY created_at DESC LIMIT 5");
                $ads = [];
                while ($row = $result->fetch_assoc()) {
                    $ads[] = $row;
                }
                ?>
                <div class="category-block">
                    <div class="category-title">
                        <span><?= h($cat['name']) ?></span>
                        <?php if ($edit_mode): ?>
                            <div class="category-actions">
                                <a href="admin/edit_category.php?id=<?= $cat['id'] ?>" class="btn-edit">✏️ Редактировать</a>
                                <a href="admin/delete_category.php?id=<?= $cat['id'] ?>" class="btn-delete" onclick="return confirm('Удалить категорию? Все объявления тоже удалятся!')">🗑️ Удалить</a>
                                <a href="admin/add_ad.php?cat=<?= $cat['id'] ?>" class="btn-add">+ Добавить объявление</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="ads-grid">
                        <?php if (count($ads) == 0): ?>
                            <p>Нет объявлений в этой категории</p>
                        <?php else: ?>
                            <?php foreach ($ads as $ad): ?>
                                <div class="ad-item">
                                    <?php if ($edit_mode): ?>
                                        <div class="ad-actions">
                                            <a href="admin/edit_ad.php?id=<?= $ad['id'] ?>" class="btn-edit">✏️</a>
                                            <a href="admin/delete_ad.php?id=<?= $ad['id'] ?>" class="btn-delete" onclick="return confirm('Удалить объявление?')">🗑️</a>
                                        </div>
                                    <?php endif; ?>
                                    <h3><?= h($ad['title']) ?></h3>
                                    <div class="price"><?= $ad['price'] ? number_format($ad['price'], 0, '.', ' ') . ' руб.' : 'Цена не указана' ?></div>
                                    <div class="description"><?= nl2br(h($ad['description'])) ?></div>
                                    <div class="contact">📞 <?= h($ad['contact']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ($edit_mode): ?>
        <div class="add-ad-fixed">
            <button onclick="location.href='admin/add_ad.php'">+</button>
        </div>
    <?php endif; ?>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> Доска объявлений. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>