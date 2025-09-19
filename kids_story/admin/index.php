<?php
require_once '../includes/config.php';
requireAdmin();

// Статистика для админ-панели
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$users_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$products_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$orders_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$stmt = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'");
$revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Последние заказы
$stmt = $pdo->query("SELECT o.*, u.first_name, u.last_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-dashboard">
    <h1>Панель администратора</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Пользователи</h3>
            <p class="stat-number"><?php echo $users_count; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Товары</h3>
            <p class="stat-number"><?php echo $products_count; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Заказы</h3>
            <p class="stat-number"><?php echo $orders_count; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Доход</h3>
            <p class="stat-number"><?php echo number_format($revenue, 0, ',', ' '); ?> руб.</p>
        </div>
    </div>
    
    <div class="recent-orders">
        <h2>Последние заказы</h2>
        
        <?php if (empty($recent_orders)): ?>
            <p>Заказов пока нет</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> руб.</td>
                            <td>
                                <span class="status-<?php echo $order['status']; ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="orders.php?action=view&id=<?php echo $order['id']; ?>" class="btn btn-small">Просмотр</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>