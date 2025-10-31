<?php
// promotion.php
include 'includes/auth.php';
include 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: sales.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$promotion_id = intval($_GET['id']);
$current_date = date('Y-m-d H:i:s');

// Получение информации об акции
$promotion_query = "SELECT * FROM promotions 
                   WHERE id = :id 
                   AND start_date <= :current_date 
                   AND (end_date IS NULL OR end_date >= :current_date)
                   AND is_active = TRUE";
$promotion_stmt = $db->prepare($promotion_query);
$promotion_stmt->bindParam(':id', $promotion_id);
$promotion_stmt->bindParam(':current_date', $current_date);
$promotion_stmt->execute();
$promotion = $promotion_stmt->fetch(PDO::FETCH_ASSOC);

if (!$promotion) {
    header("Location: sales.php");
    exit();
}

// Получение товаров участвующих в акции
$products_query = "SELECT p.* FROM products p 
                  JOIN promotion_products pp ON p.id = pp.product_id 
                  WHERE pp.promotion_id = :promotion_id";
$products_stmt = $db->prepare($products_query);
$products_stmt->bindParam(':promotion_id', $promotion_id);
$products_stmt->execute();
$products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $promotion['title'] . " - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-gradient">Главная</a></li>
                <li class="breadcrumb-item"><a href="sales.php" class="text-gradient">Акции</a></li>
                <li class="breadcrumb-item active text-light"><?php echo $promotion['title']; ?></li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="modern-card glass-effect p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <h1 class="text-white"><?php echo $promotion['title']; ?></h1>
                        <div class="promotion-badges">
                            <span class="badge-modern" style="background: var(--gradient-accent);">
                                <?php echo $promotion['type'] == 'discount' ? 'Скидка' : ($promotion['type'] == 'gift' ? 'Подарок' : 'Акция'); ?>
                            </span>
                            <?php if($promotion['discount_percent'] > 0): ?>
                                <span class="badge-modern bg-danger ms-2">-<?php echo $promotion['discount_percent']; ?>%</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="promotion-content text-light opacity-75 mb-4">
                        <?php echo nl2br($promotion['description']); ?>
                    </div>

                    <div class="promotion-details modern-card p-3">
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-calendar-alt text-gradient mb-2"></i>
                                <div class="text-white small">Начало</div>
                                <div class="text-light opacity-75"><?php echo date('d.m.Y', strtotime($promotion['start_date'])); ?></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-clock text-gradient mb-2"></i>
                                <div class="text-white small">Окончание</div>
                                <div class="text-light opacity-75">
                                    <?php echo $promotion['end_date'] ? date('d.m.Y', strtotime($promotion['end_date'])) : 'Бессрочно'; ?>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-box text-gradient mb-2"></i>
                                <div class="text-white small">Товаров</div>
                                <div class="text-light opacity-75"><?php echo count($products); ?> шт.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="modern-card glass-effect p-4 sticky-top" style="top: 20px;">
                    <h4 class="text-white mb-3">Условия акции</h4>
                    
                    <?php if($promotion['min_order_amount'] > 0): ?>
                        <div class="condition-item mb-3">
                            <i class="fas fa-shopping-cart text-accent me-2"></i>
                            <span class="text-light">Мин. заказ: </span>
                            <strong class="text-gradient"><?php echo number_format($promotion['min_order_amount'], 0, ',', ' '); ?> руб.</strong>
                        </div>
                    <?php endif; ?>

                    <?php if($promotion['discount_percent'] > 0): ?>
                        <div class="condition-item mb-3">
                            <i class="fas fa-percentage text-accent me-2"></i>
                            <span class="text-light">Скидка: </span>
                            <strong class="text-gradient">до <?php echo $promotion['discount_percent']; ?>%</strong>
                        </div>
                    <?php endif; ?>

                    <?php if($promotion['max_usage'] > 0): ?>
                        <div class="condition-item mb-3">
                            <i class="fas fa-redo text-accent me-2"></i>
                            <span class="text-light">Использований: </span>
                            <strong class="text-gradient">до <?php echo $promotion['max_usage']; ?> раз</strong>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-4">
                        <a href="catalog.php" class="btn btn-modern btn-accent w-100">
                            <i class="fas fa-shopping-bag me-2"></i>Перейти к покупкам
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Товары участвующие в акции -->
        <?php if(!empty($products)): ?>
        <div class="row mt-4">
            <div class="col-12">
                <h3 class="text-white mb-4">Товары участвующие в акции</h3>
                <div class="row g-4">
                    <?php foreach($products as $product): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="product-card h-100">
                            <div class="position-relative">
                                <img src="images/<?php echo $product['image']; ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo $product['name']; ?>" 
                                     style="height: 200px; object-fit: cover;">
                                <span class="badge-modern position-absolute top-0 end-0 m-2">Акция</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-white mb-2"><?php echo $product['name']; ?></h6>
                                <div class="price-section mb-2">
                                    <?php if($product['old_price']): ?>
                                        <small class="text-light opacity-75 text-decoration-line-through d-block">
                                            <?php echo number_format($product['old_price'], 0, ',', ' '); ?> руб.
                                        </small>
                                    <?php endif; ?>
                                    <div class="h5 text-gradient mb-0">
                                        <?php echo number_format($product['price'], 0, ',', ' '); ?> руб.
                                    </div>
                                </div>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-modern btn-sm mt-auto">
                                    <i class="fas fa-eye me-1"></i>Подробнее
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>