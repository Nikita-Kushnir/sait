<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$category = isset($_GET['category']) ? intval($_GET['category']) : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : null;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Получение товаров
$products = getProducts($pdo, null, $category, $search);

// Пагинация
$total_products = count($products);
$total_pages = ceil($total_products / $limit);
$products = array_slice($products, $offset, $limit);

// Получение категорий
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<div class="catalog-container">
    <aside class="filters">
        <h2>Категории</h2>
        <ul>
            <li><a href="catalog.php">Все товары</a></li>
            <?php foreach ($categories as $cat): ?>
                <li><a href="catalog.php?category=<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
            <?php endforeach; ?>
        </ul>
        
        <h2>Фильтры</h2>
        <form method="get" action="catalog.php">
            <div class="filter-group">
                <label>Цена:</label>
                <input type="number" name="min_price" placeholder="От" value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">
                <input type="number" name="max_price" placeholder="До" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
            </div>
            
            <div class="filter-group">
                <label>Возраст:</label>
                <select name="age">
                    <option value="">Любой</option>
                    <option value="0-3">0-3 года</option>
                    <option value="3-6">3-6 лет</option>
                    <option value="6-12">6-12 лет</option>
                    <option value="12+">12+ лет</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Пол:</label>
                <select name="gender">
                    <option value="">Любой</option>
                    <option value="male">Мальчик</option>
                    <option value="female">Девочка</option>
                    <option value="unisex">Унисекс</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Применить фильтры</button>
        </form>
    </aside>
    
    <main class="catalog-content">
        <div class="catalog-header">
            <h1>Каталог товаров</h1>
            <div class="sorting">
                <span>Сортировать:</span>
                <select id="sort-select">
                    <option value="newest">Сначала новинки</option>
                    <option value="price_asc">По возрастанию цены</option>
                    <option value="price_desc">По убыванию цены</option>
                    <option value="popular">По популярности</option>
                </select>
            </div>
        </div>
        
        <div class="products-grid">
    <?php if (empty($products)): ?>
        <p class="no-products">Товары не найдены</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> руб.</p>
                <div class="product-actions">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-details">Подробнее</a>
                    <button class="btn-add-cart" data-product-id="<?php echo $product['id']; ?>">В корзину</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
        
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="catalog.php?page=<?php echo $page - 1; ?><?php echo $category ? '&category=' . $category : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Назад</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="catalog.php?page=<?php echo $i; ?><?php echo $category ? '&category=' . $category : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="catalog.php?page=<?php echo $page + 1; ?><?php echo $category ? '&category=' . $category : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Вперед</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require_once 'includes/footer.php'; ?>