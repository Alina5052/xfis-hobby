<?php
include 'includes/auth.php';
include 'config/database.php';

if (!isset($_GET['q']) || empty(trim($_GET['q']))) {
    header("Location: catalog.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$search_query = trim($_GET['q']);
$page = $_GET['page'] ?? 1;
$limit = 9;
$offset = ($page - 1) * $limit;

// Поиск товаров
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.name LIKE :search OR p.description LIKE :search 
          ORDER BY p.created_at DESC 
          LIMIT :limit OFFSET :offset";

$count_query = "SELECT COUNT(*) FROM products p 
                WHERE p.name LIKE :search OR p.description LIKE :search";

$stmt = $db->prepare($query);
$stmt->bindValue(':search', "%$search_query%");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$count_stmt = $db->prepare($count_query);
$count_stmt->bindValue(':search', "%$search_query%");
$count_stmt->execute();
$total_products = $count_stmt->fetchColumn();
$total_pages = ceil($total_products / $limit);

$page_title = "Результаты поиска - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <h1 class="section-title">Результаты поиска</h1>
        
        <div class="modern-card mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="text-light mb-0">
                        По запросу "<strong class="text-gradient"><?php echo htmlspecialchars($search_query); ?></strong>" 
                        найдено <?php echo $total_products; ?> товаров
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="catalog.php" class="btn btn-modern btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Вернуться в каталог
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php if(empty($products)): ?>
                <div class="col-12">
                    <div class="modern-card text-center py-5">
                        <i class="fas fa-search display-1 text-gradient mb-3"></i>
                        <h4 class="text-white mb-3">Товары не найдены</h4>
                        <p class="text-light opacity-75 mb-4">Попробуйте изменить поисковый запрос</p>
                        <a href="catalog.php" class="btn btn-modern">Перейти в каталог</a>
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
                           href="search.php?q=<?php echo urlencode($search_query); ?>&page=<?php echo $i; ?>">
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