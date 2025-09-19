<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
// Проверка, что корзина не пуста
$cart = getCart();
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = getUserInfo($pdo, $user_id);
$cart_items = [];
$total = calculateCartTotal($pdo);

// Обработка оформления заказа
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $delivery_method = $_POST['delivery_method'];
    $payment_method = $_POST['payment_method'];
    $comments = trim($_POST['comments']);
    
    // Валидация
    if (empty($first_name)) $errors[] = 'Имя обязательно для заполнения';
    if (empty($last_name)) $errors[] = 'Фамилия обязательна для заполнения';
    if (empty($email)) $errors[] = 'Email обязателен для заполнения';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный формат email';
    if (empty($phone)) $errors[] = 'Телефон обязателен для заполнения';
    if (empty($address)) $errors[] = 'Адрес обязателен для заполнения';
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Создание заказа
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, delivery_address, delivery_method, payment_method, comments) VALUES (?, ?, 'new', ?, ?, ?, ?)");
            $stmt->execute([$user_id, $total, $address, $delivery_method, $payment_method, $comments]);
            $order_id = $pdo->lastInsertId();
            
            // Добавление товаров в заказ
            foreach ($cart as $product_id => $quantity) {
                $product = getProduct($pdo, $product_id);
                if ($product) {
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$order_id, $product_id, $quantity, $product['price']]);
                    
                    // Обновление количества товара на складе
                    $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                    $stmt->execute([$quantity, $product_id]);
                }
            }
            
            $pdo->commit();
            
            // Очистка корзины
            unset($_SESSION['cart']);
            
            // Перенаправление на страницу успеха
            $_SESSION['last_order_id'] = $order_id;
            header('Location: order_success.php?id=' . $order_id);
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Произошла ошибка при оформлении заказа: ' . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<h1>Оформление заказа</h1>

<?php displayErrors($errors); ?>

<div class="checkout-container">
    <div class="checkout-form">
        <h2>Данные покупателя</h2>
        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Имя *</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : htmlspecialchars($user['first_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Фамилия *</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : htmlspecialchars($user['last_name']); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон *</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : htmlspecialchars($user['phone']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="address">Адрес доставки *</label>
                <textarea id="address" name="address" rows="3" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : htmlspecialchars($user['address']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="delivery_method">Способ доставки *</label>
                <select id="delivery_method" name="delivery_method" required>
                    <option value="post" <?php echo (isset($_POST['delivery_method']) && $_POST['delivery_method'] == 'post') ? 'selected' : ''; ?>>Почта России</option>
                    <option value="courier" <?php echo (isset($_POST['delivery_method']) && $_POST['delivery_method'] == 'courier') ? 'selected' : ''; ?>>Курьерская служба</option>
                    <option value="pickup" <?php echo (isset($_POST['delivery_method']) && $_POST['delivery_method'] == 'pickup') ? 'selected' : ''; ?>>Самовывоз</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="payment_method">Способ оплаты *</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="cash" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'cash') ? 'selected' : ''; ?>>Наложенный платеж</option>
                    <option value="card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'card') ? 'selected' : ''; ?>>Банковская карта</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="comments">Комментарий к заказу</label>
                <textarea id="comments" name="comments" rows="3"><?php echo isset($_POST['comments']) ? htmlspecialchars($_POST['comments']) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Подтвердить заказ</button>
        </form>
    </div>
    
    <div class="order-summary">
        <h2>Ваш заказ</h2>
        <div class="summary-content">
            <?php foreach ($cart_items as $item): ?>
                <div class="summary-item">
                    <div class="item-name"><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></div>
                    <div class="item-price"><?php echo number_format($item['subtotal'], 0, ',', ' '); ?> руб.</div>
                </div>
            <?php endforeach; ?>
            
            <div class="summary-total">
                <strong>Итого: <?php echo number_format($total, 0, ',', ' '); ?> руб.</strong>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>