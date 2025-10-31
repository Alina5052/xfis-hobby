<?php
include 'includes/auth.php';
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$page_title = "Акционные товары - Иксфис Хобби";
include 'includes/header.php';

// Получение акционных товаров
$query = "SELECT p.*, 
                 (p.old_price - p.price) as discount_amount,
                 ROUND(((p.old_price - p.price) / p.old_price) * 100) as discount_percent
          FROM products p 
          WHERE p.old_price > p.price 
          AND p.stock_quantity > 0
          ORDER BY discount_percent DESC, p.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$discount_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение товаров со скидкой до 50%
$query_50 = "SELECT p.*, 
                    (p.old_price - p.price) as discount_amount,
                    ROUND(((p.old_price - p.price) / p.old_price) * 100) as discount_percent
             FROM products p 
             WHERE p.old_price > p.price 
             AND ROUND(((p.old_price - p.price) / p.old_price) * 100) <= 50
             AND p.stock_quantity > 0
             ORDER BY discount_percent DESC
             LIMIT 8";

$stmt_50 = $db->prepare($query_50);
$stmt_50->execute();
$products_50 = $stmt_50->fetchAll(PDO::FETCH_ASSOC);

// Получение товаров со скидкой от 50%
$query_50_plus = "SELECT p.*, 
                         (p.old_price - p.price) as discount_amount,
                         ROUND(((p.old_price - p.price) / p.old_price) * 100) as discount_percent
                  FROM products p 
                  WHERE p.old_price > p.price 
                  AND ROUND(((p.old_price - p.price) / p.old_price) * 100) > 50
                  AND p.stock_quantity > 0
                  ORDER BY discount_percent DESC
                  LIMIT 8";

$stmt_50_plus = $db->prepare($query_50_plus);
$stmt_50_plus->execute();
$products_50_plus = $stmt_50_plus->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Хлебные крошки -->
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-gradient">Главная</a></li>
            <li class="breadcrumb-item active text-light">Акционные товары</li>
        </ol>
    </nav>
</div>

<div class="section-modern">
    <div class="container">
        <!-- Заголовок с таймером акции -->
        <div class="row align-items-center mb-5">
            <div class="col-md-8">
                <h1 class="section-title">🔥 Горящие предложения</h1>
                <p class="text-light opacity-75 mb-0">Специальные цены на популярные товары. Успейте купить выгодно!</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="sale-timer modern-card p-3 text-center">
                    <div class="text-warning mb-1">
                        <i class="fas fa-bolt me-2"></i>
                        <small>АКЦИЯ ЗАКОНЧИТСЯ ЧЕРЕЗ:</small>
                    </div>
                    <div id="countdown" class="countdown-timer">
                        <div class="countdown-item">
                            <span class="countdown-number" id="days">03</span>
                            <small class="countdown-label">дней</small>
                        </div>
                        <div class="countdown-item">
                            <span class="countdown-number" id="hours">12</span>
                            <small class="countdown-label">часов</small>
                        </div>
                        <div class="countdown-item">
                            <span class="countdown-number" id="minutes">45</span>
                            <small class="countdown-label">минут</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Статистика акций -->
        <div class="row mb-5">
            <div class="col-md-3 mb-3">
                <div class="modern-card text-center p-3">
                    <div class="h2 text-gradient mb-1"><?php echo count($discount_products); ?></div>
                    <small class="text-light opacity-75">Товаров со скидкой</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="modern-card text-center p-3">
                    <div class="h2 text-success mb-1">
                        <?php 
                        $max_discount = 0;
                        foreach($discount_products as $product) {
                            $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                            if($discount > $max_discount) $max_discount = $discount;
                        }
                        echo $max_discount;
                        ?>%
                    </div>
                    <small class="text-light opacity-75">Максимальная скидка</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="modern-card text-center p-3">
                    <div class="h2 text-accent mb-1">
                        <?php
                        $total_savings = 0;
                        foreach($discount_products as $product) {
                            $total_savings += ($product['old_price'] - $product['price']);
                        }
                        echo number_format($total_savings, 0, ',', ' ');
                        ?> ₽
                    </div>
                    <small class="text-light opacity-75">Общая экономия</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="modern-card text-center p-3">
                    <div class="h2 text-warning mb-1">
                        <?php
                        $limited_stock = 0;
                        foreach($discount_products as $product) {
                            if($product['stock_quantity'] < 10) $limited_stock++;
                        }
                        echo $limited_stock;
                        ?>
                    </div>
                    <small class="text-light opacity-75">Заканчиваются</small>
                </div>
            </div>
        </div>

        <!-- Мега-скидки (более 50%) -->
        <?php if(!empty($products_50_plus)): ?>
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">
                    <i class="fas fa-fire text-warning me-2"></i>
                    Мега-скидки <span class="text-warning">>50%</span>
                </h2>
                <a href="#all-discounts" class="btn btn-modern btn-sm">
                    Все предложения <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <div class="row">
                <?php foreach($products_50_plus as $product): 
                    $discount_percent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="product-card modern-card h-100 position-relative">
                        <!-- Бейдж скидки -->
                        <div class="discount-badge mega-discount">
                            -<?php echo $discount_percent; ?>%
                        </div>
                        
                        <!-- Изображение товара -->
                        <div class="product-image-container">
                            <img src="images/<?php echo $product['image']; ?>" 
                                 class="product-image" 
                                 alt="<?php echo $product['name']; ?>">
                            <div class="product-overlay">
                                <button class="btn btn-modern btn-sm quick-view-btn" 
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-eye me-1"></i>Быстрый просмотр
                                </button>
                            </div>
                        </div>
                        
                        <!-- Информация о товаре -->
                        <div class="product-info p-3">
                            <h6 class="product-title text-white mb-2"><?php echo $product['name']; ?></h6>
                            
                            <!-- Цены -->
                            <div class="price-section mb-2">
                                <div class="current-price text-gradient h5 mb-1">
                                    <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                                </div>
                                <div class="old-price text-light opacity-75 text-decoration-line-through">
                                    <?php echo number_format($product['old_price'], 0, ',', ' '); ?> ₽
                                </div>
                            </div>
                            
                            <!-- Экономия -->
                            <div class="savings-info text-success mb-3">
                                <i class="fas fa-piggy-bank me-1"></i>
                                Экономия <?php echo number_format($product['old_price'] - $product['price'], 0, ',', ' '); ?> ₽
                            </div>
                            
                            <!-- Остаток -->
                            <?php if($product['stock_quantity'] < 10): ?>
                            <div class="stock-warning text-warning small mb-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Осталось <?php echo $product['stock_quantity']; ?> шт.
                            </div>
                            <?php endif; ?>
                            
                            <!-- Кнопка добавления в корзину -->
                            <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-modern btn-accent w-100">
                                    <i class="fas fa-cart-plus me-2"></i>В корзину
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Популярные скидки (до 50%) -->
        <?php if(!empty($products_50)): ?>
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">
                    <i class="fas fa-star text-accent me-2"></i>
                    Популярные скидки <span class="text-accent">до 50%</span>
                </h2>
            </div>
            
            <div class="row">
                <?php foreach($products_50 as $product): 
                    $discount_percent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="product-card modern-card h-100 position-relative">
                        <!-- Бейдж скидки -->
                        <div class="discount-badge popular-discount">
                            -<?php echo $discount_percent; ?>%
                        </div>
                        
                        <!-- Изображение товара -->
                        <div class="product-image-container">
                            <img src="images/<?php echo $product['image']; ?>" 
                                 class="product-image" 
                                 alt="<?php echo $product['name']; ?>">
                        </div>
                        
                        <!-- Информация о товаре -->
                        <div class="product-info p-3">
                            <h6 class="product-title text-white mb-2"><?php echo $product['name']; ?></h6>
                            
                            <!-- Цены -->
                            <div class="price-section mb-2">
                                <div class="current-price text-gradient h5 mb-1">
                                    <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                                </div>
                                <div class="old-price text-light opacity-75 text-decoration-line-through">
                                    <?php echo number_format($product['old_price'], 0, ',', ' '); ?> ₽
                                </div>
                            </div>
                            
                            <!-- Прогресс бар популярности -->
                            <div class="popularity-progress mb-3">
                                <div class="d-flex justify-content-between small text-light opacity-75 mb-1">
                                    <span>Популярность</span>
                                    <span><?php echo rand(70, 95); ?>%</span>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-accent" style="width: <?php echo rand(70, 95); ?>%"></div>
                                </div>
                            </div>
                            
                            <!-- Кнопка добавления в корзину -->
                            <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-modern w-100">
                                    <i class="fas fa-cart-plus me-2"></i>В корзину
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Все акционные товары -->
        <section id="all-discounts">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">
                    <i class="fas fa-tags text-gradient me-2"></i>
                    Все акционные товары
                </h2>
                <div class="filter-buttons">
                    <button class="btn btn-modern btn-sm active" data-filter="all">Все</button>
                    <button class="btn btn-modern btn-sm" data-filter="high">Высокие скидки</button>
                    <button class="btn btn-modern btn-sm" data-filter="popular">Популярные</button>
                </div>
            </div>
            
            <div class="row" id="products-grid">
                <?php foreach($discount_products as $product): 
                    $discount_percent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
                ?>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4 product-item" 
                     data-discount="<?php echo $discount_percent; ?>"
                     data-popularity="<?php echo rand(50, 100); ?>">
                    <div class="product-card modern-card h-100 position-relative">
                        <!-- Бейдж скидки -->
                        <div class="discount-badge <?php echo $discount_percent > 50 ? 'mega-discount' : 'popular-discount'; ?>">
                            -<?php echo $discount_percent; ?>%
                        </div>
                        
                        <!-- Изображение товара -->
                        <div class="product-image-container">
                            <img src="images/<?php echo $product['image']; ?>" 
                                 class="product-image" 
                                 alt="<?php echo $product['name']; ?>">
                        </div>
                        
                        <!-- Информация о товаре -->
                        <div class="product-info p-3">
                            <h6 class="product-title text-white mb-2"><?php echo $product['name']; ?></h6>
                            
                            <!-- Цены -->
                            <div class="price-section mb-3">
                                <div class="current-price text-gradient h6 mb-1">
                                    <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                                </div>
                                <div class="old-price text-light opacity-75 text-decoration-line-through small">
                                    <?php echo number_format($product['old_price'], 0, ',', ' '); ?> ₽
                                </div>
                            </div>
                            
                            <!-- Кнопка добавления в корзину -->
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-modern btn-sm w-100">
                                    <i class="fas fa-cart-plus me-1"></i>В корзину
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Баннер дополнительной скидки -->
        <div class="modern-card bg-gradient-banner text-center p-5 mb-5">
            <div class="row align-items-center">
                <div class="col-md-8 text-md-start">
                    <h3 class="text-white mb-2">🎁 Дополнительная скидка 10%</h3>
                    <p class="text-light opacity-75 mb-0">При оформлении заказа сегодня - получите дополнительную скидку по промокоду <strong class="text-warning">SALE10</strong></p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-modern btn-lg btn-accent">
                        <i class="fas fa-gift me-2"></i>Получить скидку
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Стили для страницы акций */
.sale-timer {
    background: linear-gradient(135deg, rgba(139, 95, 191, 0.2), rgba(74, 107, 196, 0.2));
    border: 1px solid rgba(139, 95, 191, 0.3);
}

.countdown-timer {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.countdown-item {
    text-align: center;
}

.countdown-number {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--accent-color);
    background: rgba(255, 255, 255, 0.1);
    padding: 5px 10px;
    border-radius: 8px;
    min-width: 50px;
}

.countdown-label {
    display: block;
    font-size: 0.7rem;
    color: var(--text-light);
    margin-top: 5px;
}

/* Стили для карточек товаров */
.product-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(139, 95, 191, 0.2);
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-5px);
    border-color: rgba(139, 95, 191, 0.5);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.product-image-container {
    position: relative;
    overflow: hidden;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.05);
}

.product-image {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.quick-view-btn {
    transform: translateY(20px);
    transition: transform 0.3s ease;
}

.product-card:hover .quick-view-btn {
    transform: translateY(0);
}

/* Бейджи скидок */
.discount-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    z-index: 2;
}

.mega-discount {
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    color: white;
}

.popular-discount {
    background: linear-gradient(135deg, #4ecdc4, #44a08d);
    color: white;
}

/* Секция цен */
.price-section {
    min-height: auto;
}

.savings-info {
    font-size: 0.9rem;
    font-weight: 500;
}

.stock-warning {
    font-size: 0.8rem;
}

/* Прогресс бар популярности */
.popularity-progress .progress {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
}

.popularity-progress .progress-bar {
    border-radius: 10px;
}

/* Баннер скидки */
.bg-gradient-banner {
    background: linear-gradient(135deg, rgba(139, 95, 191, 0.3), rgba(74, 107, 196, 0.3), rgba(255, 107, 107, 0.3));
    border: 1px solid rgba(139, 95, 191, 0.4);
    position: relative;
    overflow: hidden;
}

.bg-gradient-banner::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

/* Анимации */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse {
    animation: pulse 2s infinite;
}

/* Адаптивность */
@media (max-width: 768px) {
    .countdown-timer {
        gap: 10px;
    }
    
    .countdown-number {
        font-size: 1.2rem;
        min-width: 40px;
        padding: 3px 8px;
    }
    
    .product-image-container {
        height: 150px;
    }
    
    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    
    .filter-buttons .btn {
        font-size: 0.8rem;
        padding: 5px 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Таймер обратного отсчета
    function updateCountdown() {
        const daysElem = document.getElementById('days');
        const hoursElem = document.getElementById('hours');
        const minutesElem = document.getElementById('minutes');
        
        // Устанавливаем дату окончания акции (3 дня от текущей даты)
        const endDate = new Date();
        endDate.setDate(endDate.getDate() + 3);
        endDate.setHours(23, 59, 59, 999);
        
        function update() {
            const now = new Date().getTime();
            const distance = endDate - now;
            
            if (distance < 0) {
                // Акция закончилась
                daysElem.textContent = '00';
                hoursElem.textContent = '00';
                minutesElem.textContent = '00';
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            
            daysElem.textContent = days.toString().padStart(2, '0');
            hoursElem.textContent = hours.toString().padStart(2, '0');
            minutesElem.textContent = minutes.toString().padStart(2, '0');
        }
        
        update();
        setInterval(update, 60000); // Обновлять каждую минуту
    }
    
    updateCountdown();
    
    // Фильтрация товаров
    const filterButtons = document.querySelectorAll('.filter-buttons .btn');
    const productItems = document.querySelectorAll('.product-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Убираем активный класс у всех кнопок
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Добавляем активный класс текущей кнопке
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            productItems.forEach(item => {
                const discount = parseInt(item.getAttribute('data-discount'));
                const popularity = parseInt(item.getAttribute('data-popularity'));
                
                switch(filter) {
                    case 'all':
                        item.style.display = 'block';
                        break;
                    case 'high':
                        item.style.display = discount > 50 ? 'block' : 'none';
                        break;
                    case 'popular':
                        item.style.display = popularity > 80 ? 'block' : 'none';
                        break;
                }
            });
        });
    });
    
    // Быстрый просмотр товара
    const quickViewButtons = document.querySelectorAll('.quick-view-btn');
    
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            // Здесь можно реализовать модальное окно быстрого просмотра
            alert('Быстрый просмотр товара ID: ' + productId);
        });
    });
    
    // Анимация появления товаров
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'slideInUp 0.6s ease forwards';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    productItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        observer.observe(item);
    });
    
    // Плавная прокрутка к секциям
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>