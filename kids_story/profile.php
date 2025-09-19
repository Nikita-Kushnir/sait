<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$user_id = $_SESSION['user_id'];
$user = getUserInfo($pdo, $user_id);

$errors = [];
$success = '';

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Валидация
    if (empty($first_name)) $errors[] = 'Имя обязательно для заполнения';
    if (empty($last_name)) $errors[] = 'Фамилия обязательна для заполнения';
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$first_name, $last_name, $phone, $address, $user_id]);
        
        // Обновляем данные в сессии
        $_SESSION['user_name'] = $first_name . ' ' . $last_name;
        
        $success = 'Профиль успешно обновлен';
        $user = getUserInfo($pdo, $user_id); // Обновляем данные пользователя
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password)) {
        $errors[] = 'Текущий пароль обязателен для заполнения';
    }
    
    if (empty($new_password)) {
        $errors[] = 'Новый пароль обязателен для заполнения';
    } elseif (strlen($new_password) < 6) {
        $errors[] = 'Новый пароль должен содержать не менее 6 символов';
    } elseif ($new_password !== $confirm_password) {
        $errors[] = 'Новый пароль и подтверждение не совпадают';
    }
    
    if (empty($errors)) {
        // Проверяем текущий пароль
        if (password_verify($current_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $user_id]);
            
            $success = 'Пароль успешно изменен';
        } else {
            $errors[] = 'Текущий пароль неверен';
        }
    }
}

// Получение истории заказов
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<h1>Личный кабинет</h1>

<?php displayErrors($errors); ?>
<?php displaySuccess($success); ?>

<div class="profile-tabs">
    <div class="tabs">
        <button class="tab-link active" data-tab="profile">Профиль</button>
        <button class="tab-link" data-tab="orders">Мои заказы</button>
        <button class="tab-link" data-tab="password">Смена пароля</button>
    </div>
    
    <div class="tab-content active" id="profile">
        <h2>Личные данные</h2>
        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Имя</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Фамилия</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                <small>Email нельзя изменить</small>
            </div>
            
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>
            
            <div class="form-group">
                <label for="address">Адрес</label>
                <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            
            <button type="submit" name="update_profile" class="btn">Сохранить изменения</button>
        </form>
    </div>
    
    <div class="tab-content" id="orders">
        <h2>История заказов</h2>
        
        <?php if (empty($orders)): ?>
            <p>У вас пока нет заказов</p>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-header">
                            <span class="order-number">Заказ #<?php echo $order['id']; ?></span>
                            <span class="order-date"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>
                            <span class="order-status"><?php echo $order['status']; ?></span>
                            <span class="order-total"><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> руб.</span>
                        </div>
                        
                        <div class="order-details">
                            <p><strong>Способ доставки:</strong> 
                                <?php 
                                if ($order['delivery_method'] == 'post') echo 'Почта России';
                                elseif ($order['delivery_method'] == 'courier') echo 'Курьерская служба';
                                else echo 'Самовывоз';
                                ?>
                            </p>
                            
                            <p><strong>Способ оплаты:</strong> 
                                <?php 
                                if ($order['payment_method'] == 'cash') echo 'Наложенный платеж';
                                else echo 'Банковская карта';
                                ?>
                            </p>
                            
                            <p><strong>Адрес доставки:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                            
                            <?php if (!empty($order['comments'])): ?>
                                <p><strong>Комментарий:</strong> <?php echo htmlspecialchars($order['comments']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="order-products">
                            <h4>Товары в заказе:</h4>
                            <?php
                            $stmt = $pdo->prepare("
                                SELECT oi.quantity, oi.price, p.name, p.image 
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                WHERE oi.order_id = ?
                            ");
                            $stmt->execute([$order['id']]);
                            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($items as $item):
                            ?>
                                <div class="order-product">
                                    <img src="images/products/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?> </span>
                                    <span><?php echo number_format($item['price'] * $item['quantity'], 0, ',', ' '); ?> руб.</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="tab-content" id="password">
        <h2>Смена пароля</h2>
        <form method="post">
            <div class="form-group">
                <label for="current_password">Текущий пароль</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            
            <div class="form-group">
                <label for="new_password">Новый пароль</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Подтверждение нового пароля</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" name="change_password" class="btn">Изменить пароль</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>