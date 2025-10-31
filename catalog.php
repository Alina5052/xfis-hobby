<?php
include 'includes/auth.php';
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Получение параметров
$category_id = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$page = $_GET['page'] ?? 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Построение запроса
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";
$count_query = "SELECT COUNT(*) FROM products p WHERE 1=1";
$params = [];

if (!empty($category_id)) {
    $query .= " AND p.category_id = :category_id";
    $count_query .= " AND p.category_id = :category_id";
    $params[':category_id'] = $category_id;
}

if (!empty($search)) {
    $query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
    $count_query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
    $params[':search'] = "%$search%";
}

$query .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

// Получение товаров
$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение общего количества
$count_stmt = $db->prepare($count_query);
foreach ($params as $key => $value) {
    $count_stmt->bindValue($key, $value);
}
$count_stmt->execute();
$total_products = $count_stmt->fetchColumn();
$total_pages = ceil($total_products / $limit);

// Получение категорий
$categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Каталог товаров - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <h1 class="section-title">Каталог товаров</h1>
        
        <!-- Фильтры -->
        <div class="modern-card mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <form method="GET" class="row g-2">
                        <div class="col-md-8">
                            <select name="category" class="form-select form-modern">
                                <option value="">Все категории</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo $category['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-modern w-100">Применить</button>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-modern me-2" 
                               placeholder="Поиск товаров..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-modern">Найти</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Товары -->
        <div class="row g-4">
            <?php if(empty($products)): ?>
                <div class="col-12">
                    <div class="modern-card text-center py-5">
                        <i class="fas fa-search display-1 text-gradient mb-3"></i>
                        <h4 class="text-white mb-3">Товары не найдены</h4>
                        <p class="text-light opacity-75">Попробуйте изменить параметры поиска</p>
                        <a href="catalog.php" class="btn btn-modern">Сбросить фильтры</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach($products as $product): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 250px; object-fit: cover;">
                            <?php if($product['is_on_sale']): ?>
                                <span class="badge-modern position-absolute top-0 end-0 m-3">Акция</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-white mb-2"><?php echo $product['name']; ?></h5>
                            <p class="text-light opacity-75 flex-grow-1"><?php echo substr($product['description'], 0, 100); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <?php if($product['old_price']): ?>
                                        <small class="text-light opacity-75 text-decoration-line-through"><?php echo $product['old_price']; ?> руб.</small>
                                    <?php endif; ?>
                                    <span class="h5 text-gradient"><?php echo $product['price']; ?> руб.</span>
                                </div>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-modern btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Пагинация -->
        <?php if($total_pages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link bg-dark text-white border-purple" 
                           href="?page=<?php echo $i; ?>&category=<?php echo $category_id; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>