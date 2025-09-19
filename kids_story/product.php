<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: catalog.php');
    exit;
}

$product_id = intval($_GET['id']);
$product = getProduct($pdo, $product_id);

if (!$product) {
    header('Location: catalog.php');
    exit;
}

// Обработка добавления в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    addToCart($product_id, $quantity);
    header('Location: cart.php');
    exit;
}

require_once 'includes/header.php';
?>

<div class="product-detail">
    <div class="product-images">
        <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    
    <div class="product-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> руб.</p>
        
        <div class="product-meta">
            <div class="meta-item">
                <span class="meta-label">Бренд:</span>
                <span class="meta-value"><?php echo htmlspecialchars($product['brand']); ?></span>
            </div>
            
            <div class="meta-item">
                <span class="meta-label">Возраст:</span>
                <span class="meta-value"><?php echo htmlspecialchars($product['age_range']); ?></span>
            </div>
            
            <div class="meta-item">
                <span class="meta-label">Пол:</span>
                <span class="meta-value">
                    <?php 
                    if ($product['gender'] == 'male') echo 'Мальчик';
                    elseif ($product['gender'] == 'female') echo 'Девочка';
                    else echo 'Унисекс';
                    ?>
                </span>
            </div>
            
            <div class="meta-item">
                <span class="meta-label">Наличие:</span>
                <span class="meta-value"><?php echo $product['stock'] > 0 ? 'В наличии (' . $product['stock'] . ' шт.)' : 'Нет в наличии'; ?></span>
            </div>
        </div>
        
        <div class="product-description">
            <h3>Описание</h3>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
        
        <?php if ($product['stock'] > 0): ?>
            <form method="post" class="add-to-cart-form">
                <div class="quantity-selector">
                    <label for="quantity">Количество:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                
                <button type="submit" name="add_to_cart" class="btn btn-primary">Добавить в корзину</button>
            </form>
        <?php else: ?>
            <p class="out-of-stock">Товар временно отсутствует</p>
        <?php endif; ?>
    </div>
</div>

<div class="product-reviews">
    <h2>Отзывы</h2>
    
    <div class="reviews-list">
        <div class="review">
            <div class="review-header">
                <span class="review-author">Иван Петров</span>
                <span class="review-date">12.05.2023</span>
                <div class="review-rating">★★★★★</div>
            </div>
            <div class="review-content">
                <p>Отличная игрушка! Ребенок в восторге, качество на высоте.</p>
            </div>
        </div>
        
        <div class="review">
            <div class="review-header">
                <span class="review-author">Мария Сидорова</span>
                <span class="review-date">28.04.2023</span>
                <div class="review-rating">★★★★☆</div>
            </div>
            <div class="review-content">
                <p>Хорошая игрушка, но немного дороговата для такого качества.</p>
            </div>
        </div>
    </div>
    
    <div class="add-review">
        <h3>Оставить отзыв</h3>
        <form method="post">
            <div class="form-group">
                <label for="review-name">Ваше имя</label>
                <input type="text" id="review-name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="review-rating">Оценка</label>
                <select id="review-rating" name="rating" required>
                    <option value="5">Отлично</option>
                    <option value="4">Хорошо</option>
                    <option value="3">Удовлетворительно</option>
                    <option value="2">Плохо</option>
                    <option value="1">Ужасно</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="review-text">Ваш отзыв</label>
                <textarea id="review-text" name="text" rows="4" required></textarea>
            </div>
            
            <button type="submit" class="btn">Отправить отзыв</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>