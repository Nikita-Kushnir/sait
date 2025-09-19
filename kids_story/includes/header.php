<?php
// Проверяем активную страницу для выделения в меню
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kid's Story - Интернет-магазин игрушек</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>Kid's Story</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Главная</a></li>
                    <li><a href="catalog.php" class="<?php echo $current_page == 'catalog.php' ? 'active' : ''; ?>">Каталог</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">Личный кабинет</a></li>
                        <li><a href="logout.php">Выход</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="<?php echo $current_page == 'login.php' ? 'active' : ''; ?>">Вход</a></li>
                        <li><a href="register.php" class="<?php echo $current_page == 'register.php' ? 'active' : ''; ?>">Регистрация</a></li>
                    <?php endif; ?>
                    <li>
    <a href="cart.php" class="<?php echo $current_page == 'cart.php' ? 'active' : ''; ?>">
        Корзина
        <?php if (countCartItems() > 0): ?>
            <span class="cart-counter"><?php echo countCartItems(); ?></span>
        <?php endif; ?>
    </a>
</li>
            </nav>
            <div class="search-bar">
                <form action="catalog.php" method="get">
                    <input type="text" name="search" placeholder="Поиск товаров...">
                    <button type="submit">Найти</button>
                </form>
            </div>
        </div>
    </header>
    <div class="container">