<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container">
            <h1>Добро пожаловать в Kid's Story!</h1>
            <p>Лучшие игрушки для ваших детей</p>
            <a href="catalog.php" class="btn">Перейти к покупкам</a>
        </div>
    </section>

    <section class="featured-products">
        <div class="container">
            <h2>Популярные товары</h2>
            <div class="products-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo '<div class="product-card">';
                    echo '<img src="images/' . $product['image'] . '" alt="' . $product['name'] . '">';
                    echo '<h3>' . $product['name'] . '</h3>';
                    echo '<p class="price">' . $product['price'] . ' руб.</p>';
                    echo '<a href="product.php?id=' . $product['id'] . '" class="btn">Подробнее</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <section class="brands">
        <div class="container">
            <h2>Популярные бренды</h2>
            <div class="brands-list">
                <div class="brand">LEGO</div>
                <div class="brand">Barbie</div>
                <div class="brand">Hot Wheels</div>
                <div class="brand">Hasbro</div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>