<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Обработка обновления корзины через AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'update_cart') {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity <= 0) {
            removeFromCart($product_id);
        } else {
            updateCart($product_id, $quantity);
        }
        
        // Получаем обновленные данные
        $cart = getCart();
        $cart_items = [];
        $total = 0;
        
        if (!empty($cart)) {
            foreach ($cart as $product_id => $qty) {
                $product = getProduct($pdo, $product_id);
                if ($product) {
                    $product['quantity'] = $qty;
                    $product['subtotal'] = $product['price'] * $qty;
                    $cart_items[] = $product;
                    $total += $product['subtotal'];
                }
            }
        }
        
        echo json_encode([
            'success' => true,
            'cart_count' => countCartItems(),
            'total' => $total,
            'items' => $cart_items
        ]);
        exit;
    }
}

// Обычная обработка формы (для не-JS пользователей)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            updateCart($product_id, $quantity);
        }
    } elseif (isset($_POST['remove_item'])) {
        $product_id = intval($_POST['product_id']);
        removeFromCart($product_id);
    }
    
    // Перенаправляем чтобы избежать повторной отправки формы
    header('Location: cart.php');
    exit;
}

$cart = getCart();
$cart_items = [];
$total = 0;

if (!empty($cart)) {
    foreach ($cart as $product_id => $quantity) {
        $product = getProduct($pdo, $product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;
            $cart_items[] = $product;
            $total += $product['subtotal'];
        }
    }
}

require_once 'includes/header.php';
?>

<h1>Корзина</h1>

<?php if (empty($cart_items)): ?>
    <div class="empty-cart">
        <p>Ваша корзина пуста</p>
        <a href="catalog.php" class="btn">Перейти к покупкам</a>
    </div>
<?php else: ?>
    <form method="post" class="cart-form" id="cartForm">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Итого</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr id="cart-item-<?php echo $item['id']; ?>">
                        <td class="product-info">
                            <img src="images/products/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div>
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p>Бренд: <?php echo htmlspecialchars($item['brand']); ?></p>
                            </div>
                        </td>
                        <td class="product-price"><?php echo number_format($item['price'], 0, ',', ' '); ?> руб.</td>
                        <td class="product-quantity">
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn minus-btn" data-product-id="<?php echo $item['id']; ?>">-</button>
                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" class="quantity-input" data-product-id="<?php echo $item['id']; ?>">
                                <button type="button" class="quantity-btn plus-btn" data-product-id="<?php echo $item['id']; ?>">+</button>
                            </div>
                        </td>
                        <td class="product-subtotal" id="subtotal-<?php echo $item['id']; ?>">
                            <?php echo number_format($item['subtotal'], 0, ',', ' '); ?> руб.
                        </td>
                        <td class="product-actions">
                            <button type="button" class="btn-remove" onclick="removeItem(<?php echo $item['id']; ?>)">
                                Удалить
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total-label">Итого:</td>
                    <td colspan="2" class="total-amount" id="cart-total">
                        <?php echo number_format($total, 0, ',', ' '); ?> руб.
                    </td>
                </tr>
            </tfoot>
        </table>
        
        <div class="cart-actions">
            <button type="submit" name="update_cart" class="btn">Обновить корзину</button>
            <a href="checkout.php" class="btn btn-primary">Оформить заказ</a>
        </div>
    </form>
<?php endif; ?>

<script>
// Функция для обновления количества товара
function updateQuantity(productId, change) {
    const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
    let newQuantity = parseInt(input.value) + change;
    
    // Проверяем минимальное и максимальное количество
    const maxStock = parseInt(input.getAttribute('max'));
    if (newQuantity < 1) newQuantity = 1;
    if (newQuantity > maxStock) newQuantity = maxStock;
    
    input.value = newQuantity;
    
    // Отправляем AJAX запрос на обновление
    updateCartItem(productId, newQuantity);
}

// Функция для отправки AJAX запроса
function updateCartItem(productId, quantity) {
    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=update_cart&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Обновляем общую сумму
            document.getElementById('cart-total').textContent = numberFormat(data.total) + ' руб.';
            
            // Обновляем счетчик в шапке
            updateCartCounter(data.cart_count);
            
            // Обновляем подытог для конкретного товара
            const item = data.items.find(item => item.id == productId);
            if (item) {
                document.getElementById('subtotal-' + productId).textContent = numberFormat(item.subtotal) + ' руб.';
            }
            
            // Если количество стало 0, удаляем строку
            if (quantity <= 0) {
                const row = document.getElementById('cart-item-' + productId);
                if (row) row.remove();
                
                // Если корзина пуста, показываем сообщение
                if (data.cart_count === 0) {
                    location.reload(); // Перезагружаем страницу для показа пустой корзины
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Функция для удаления товара
function removeItem(productId) {
    if (confirm('Удалить товар из корзины?')) {
        updateCartItem(productId, 0);
    }
}

// Функция для форматирования чисел
function numberFormat(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

// Функция для обновления счетчика в шапке
function updateCartCounter(count) {
    let counterElement = document.querySelector('.cart-counter');
    if (counterElement) {
        counterElement.textContent = count > 0 ? count : '';
        counterElement.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

// Добавляем обработчики событий после загрузки DOM
document.addEventListener('DOMContentLoaded', function() {
    
    // Обработчик для изменения input
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            let quantity = parseInt(this.value);
            
            // Валидация
            const maxStock = parseInt(this.getAttribute('max'));
            if (quantity < 1) quantity = 1;
            if (quantity > maxStock) quantity = maxStock;
            
            this.value = quantity;
            updateCartItem(productId, quantity);
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>