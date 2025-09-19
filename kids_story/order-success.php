<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Проверяем, что заказ был успешно оформлен
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$order_id = (int)$_GET['id'];

// Получаем информацию о заказе
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Если заказ не найден, перенаправляем на главную
if (!$order) {
    header('Location: index.php');
    exit;
}

// Проверяем, что заказ принадлежит текущему пользователю
if (!isLoggedIn() || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: index.php');
    exit;
}

// Получаем товары в заказе
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image, p.price 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Вычисляем общую сумму
$total_amount = 0;
foreach ($order_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

require_once 'includes/header.php';
?>

<div class="order-success-container">
    <div class="success-icon">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" fill="#4CAF50"/>
        </svg>
    </div>
    
    <h1>Заказ успешно оформлен!</h1>
    
    <div class="success-message">
        <p>Спасибо за ваш заказ! Номер вашего заказа: <strong>#<?php echo $order_id; ?></strong></p>
        <p>Мы отправили подтверждение на вашу электронную почту.</p>
    </div>
    
    <div class="order-details">
        <h2>Детали заказа</h2>
        
        <div class="order-info">
            <div class="info-row">
                <span class="info-label">Номер заказа:</span>
                <span class="info-value">#<?php echo $order_id; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Дата заказа:</span>
                <span class="info-value"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Статус:</span>
                <span class="info-value status-<?php echo $order['status']; ?>">
                    <?php 
                    $statuses = [
                        'new' => 'Новый',
                        'processing' => 'В обработке',
                        'shipped' => 'Отправлен',
                        'delivered' => 'Доставлен',
                        'cancelled' => 'Отменен'
                    ];
                    echo $statuses[$order['status']] ?? $order['status'];
                    ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Способ доставки:</span>
                <span class="info-value">
                    <?php 
                    if ($order['delivery_method'] == 'post') echo 'Почта России';
                    elseif ($order['delivery_method'] == 'courier') echo 'Курьерская служба';
                    else echo 'Самовывоз';
                    ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Способ оплаты:</span>
                <span class="info-value">
                    <?php 
                    if ($order['payment_method'] == 'cash') echo 'Наложенный платеж';
                    else echo 'Банковская карта';
                    ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Адрес доставки:</span>
                <span class="info-value"><?php echo htmlspecialchars($order['delivery_address']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Общая сумма:</span>
                <span class="info-value total-amount"><?php echo number_format($total_amount, 0, ',', ' '); ?> руб.</span>
            </div>
        </div>
        
        <div class="order-products">
            <h3>Товары в заказе:</h3>
            <div class="products-list">
                <?php foreach ($order_items as $item): ?>
                    <div class="order-product-item">
                        <img src="images/products/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="product-details">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Количество: <?php echo $item['quantity']; ?> шт.</p>
                            <p class="product-price"><?php echo number_format($item['price'], 0, ',', ' '); ?> руб. × <?php echo $item['quantity']; ?> = <?php echo number_format($item['price'] * $item['quantity'], 0, ',', ' '); ?> руб.</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <div class="success-actions">
        <a href="index.php" class="btn btn-primary">Вернуться на главную</a>
        <a href="profile.php" class="btn">Перейти в личный кабинет</a>
        <a href="catalog.php" class="btn">Продолжить покупки</a>
    </div>
    
    <div class="auto-redirect">
        <p>Автоматическое перенаправление на главную страницу через <span id="countdown">10</span> секунд...</p>
    </div>
</div>

<script>
// Таймер перенаправления
let seconds = 10;
const countdownElement = document.getElementById('countdown');

function updateCountdown() {
    countdownElement.textContent = seconds;
    seconds--;
    
    if (seconds < 0) {
        window.location.href = 'index.php';
    } else {
        setTimeout(updateCountdown, 1000);
    }
}

// Запускаем таймер
setTimeout(updateCountdown, 1000);
</script>

<?php require_once 'includes/footer.php'; ?>