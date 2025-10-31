<?php
include 'includes/auth.php';
include 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$product_id = $_GET['id'];
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $product_id);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: index.php");
    exit();
}

// Добавление в корзину
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
    
    $quantity = $_POST['quantity'] ?? 1;
    $user_id = $_SESSION['user_id'];
    
    // Проверяем, есть ли товар уже в корзине
    $check_query = "SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':user_id', $user_id);
    $check_stmt->bindParam(':product_id', $product_id);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        // Обновляем количество
        $update_query = "UPDATE cart SET quantity = quantity + :quantity WHERE user_id = :user_id AND product_id = :product_id";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bindParam(':quantity', $quantity);
        $update_stmt->bindParam(':user_id', $user_id);
        $update_stmt->bindParam(':product_id', $product_id);
        $update_stmt->execute();
    } else {
        // Добавляем новый товар
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)";
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->bindParam(':user_id', $user_id);
        $insert_stmt->bindParam(':product_id', $product_id);
        $insert_stmt->bindParam(':quantity', $quantity);
        $insert_stmt->execute();
    }
    
    header("Location: cart.php");
    exit();
}

$page_title = $product['name'] . " - Иксфис Хобби";
include 'includes/header.php';
?>

<!-- Product Detail Section -->
<section class="section-modern" style="background: rgba(45, 45, 68, 0.3);">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-gradient">Главная</a></li>
                <li class="breadcrumb-item"><a href="catalog.php" class="text-gradient">Каталог</a></li>
                <li class="breadcrumb-item active text-light"><?php echo $product['name']; ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="modern-card glass-effect p-4 text-center">
                    <img src="images/<?php echo $product['image']; ?>" class="img-fluid rounded" alt="<?php echo $product['name']; ?>" style="max-height: 500px; object-fit: contain;">
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="modern-card glass-effect p-4 h-100">
                    <h1 class="display-5 text-white mb-3"><?php echo $product['name']; ?></h1>
                    <p class="text-muted mb-3">Категория: <span class="text-gradient"><?php echo $product['category_name']; ?></span></p>
                    
                    <div class="mb-4">
                        <?php if($product['is_on_sale'] && $product['old_price']): ?>
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-light opacity-75 text-decoration-line-through h4 me-3"><?php echo $product['old_price']; ?> руб.</span>
                                <span class="badge-modern">Скидка</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="h2 text-gradient me-3"><?php echo $product['price']; ?> руб.</span>
                                <span class="text-accent">Экономия <?php echo ($product['old_price'] - $product['price']); ?> руб.</span>
                            </div>
                        <?php else: ?>
                            <span class="h2 text-gradient"><?php echo $product['price']; ?> руб.</span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="text-light mb-4 lead"><?php echo $product['description']; ?></p>
                    
                    <div class="mb-4">
                        <strong class="text-white">В наличии:</strong> 
                        <span class="<?php echo $product['stock_quantity'] > 0 ? 'text-accent' : 'text-danger'; ?>">
                            <?php echo $product['stock_quantity']; ?> шт.
                        </span>
                    </div>
                    
                    <?php if($product['stock_quantity'] > 0): ?>
                    <form method="POST">
                        <div class="row mb-4">
                            <div class="col-auto">
                                <label class="form-label text-white">Количество:</label>
                                <div class="d-flex align-items-center">
                                    <input type="number" class="form-control form-modern me-3" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" style="width: 100px;">
                                    <button type="submit" name="add_to_cart" class="btn btn-modern btn-lg">
                                        <i class="fas fa-shopping-cart me-2"></i>Добавить в корзину
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            <i class="fas fa-times-circle me-2"></i>Нет в наличии
                        </button>
                    <?php endif; ?>
                    
                    <?php if($product['is_featured']): ?>
                        <div class="mt-3">
                            <span class="badge-modern">
                                <i class="fas fa-star me-1"></i>Популярный товар
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Product Details Tabs -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="modern-card glass-effect p-4">
                    <ul class="nav nav-tabs modern-tabs mb-4" id="productTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                                <i class="fas fa-info-circle me-2"></i>Детали товара
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
                                <i class="fas fa-truck me-2"></i>Доставка
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="productTabsContent">
                        <div class="tab-pane fade show active" id="details" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Характеристики</h5>
                                    <ul class="list-unstyled text-light">
                                        <li class="mb-2"><i class="fas fa-check text-accent me-2"></i>Категория: <?php echo $product['category_name']; ?></li>
                                        <li class="mb-2"><i class="fas fa-check text-accent me-2"></i>Артикул: #<?php echo $product['id']; ?></li>
                                        <li class="mb-2"><i class="fas fa-check text-accent me-2"></i>Статус: 
                                            <?php if($product['is_featured']): ?>
                                                <span class="text-gradient">Популярный</span>
                                            <?php else: ?>
                                                <span class="text-light">Стандартный</span>
                                            <?php endif; ?>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Дополнительная информация</h5>
                                    <p class="text-light opacity-75">
                                        Все наши товары проходят тщательную проверку качества перед отправкой. 
                                        Если у вас возникнут вопросы о товаре, свяжитесь с нашей службой поддержки.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="shipping" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Варианты доставки</h5>
                                    <ul class="list-unstyled text-light">
                                        <li class="mb-2"><i class="fas fa-shipping-fast text-accent me-2"></i>Курьерская доставка - 1-2 дня</li>
                                        <li class="mb-2"><i class="fas fa-store text-accent me-2"></i>Самовывоз - бесплатно</li>
                                        <li class="mb-2"><i class="fas fa-truck text-accent me-2"></i>Почта России - 5-10 дней</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-white mb-3">Гарантии</h5>
                                    <p class="text-light opacity-75">
                                        Мы гарантируем качество всех наших товаров. 
                                        Возврат в течение 14 дней при сохранении оригинальной упаковки.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<section class="section-modern">
    <div class="container">
        <h2 class="section-title">Смотрите также</h2>
        <div class="row g-4">
            <?php
            // Получение товаров из той же категории
            $related_query = "SELECT p.*, c.name as category_name FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.id 
                            WHERE p.category_id = :category_id AND p.id != :product_id 
                            LIMIT 4";
            $related_stmt = $db->prepare($related_query);
            $related_stmt->bindParam(':category_id', $product['category_id']);
            $related_stmt->bindParam(':product_id', $product_id);
            $related_stmt->execute();
            
            while ($related_product = $related_stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="product-card text-center h-100">
                    <div class="position-relative">
                        <img src="images/<?php echo $related_product['image']; ?>" class="card-img-top" alt="<?php echo $related_product['name']; ?>" style="height: 220px; object-fit: cover; width: 100%;">
                        <?php if($related_product['is_on_sale']): ?>
                            <span class="badge-modern position-absolute top-0 end-0 m-2">Скидка</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title text-white mb-2"><?php echo $related_product['name']; ?></h6>
                        <div class="mb-2">
                            <?php if($related_product['is_on_sale'] && $related_product['old_price']): ?>
                                <small class="text-light opacity-75 text-decoration-line-through d-block"><?php echo $related_product['old_price']; ?> руб.</small>
                            <?php endif; ?>
                            <div class="h5 text-gradient mb-0"><?php echo $related_product['price']; ?> руб.</div>
                        </div>
                        <a href="product.php?id=<?php echo $related_product['id']; ?>" class="btn btn-modern btn-sm mt-auto">
                            <i class="fas fa-eye me-1"></i>Подробнее
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>