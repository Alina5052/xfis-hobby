

<script>
    if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    header("Location: search.php?q=" . urlencode(trim($_GET['q'])));
    exit();
}
// Исправление для кнопок
document.addEventListener('DOMContentLoaded', function() {
    // Плавное появление элементов
    const fadeElements = document.querySelectorAll('.fade-in-up');
    
    fadeElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 200);
    });

    // Исправление кликабельных кнопок
    const buttons = document.querySelectorAll('.btn-modern');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#' || !this.getAttribute('href')) {
                e.preventDefault();
                return;
            }
            
            // Добавляем анимацию нажатия
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    });

    // Предотвращение множественных кликов
    function preventMultipleClicks() {
        const links = document.querySelectorAll('a[href]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.classList.contains('clicked')) {
                    e.preventDefault();
                    return;
                }
                this.classList.add('clicked');
                setTimeout(() => {
                    this.classList.remove('clicked');
                }, 2000);
            });
        });
    }
    preventMultipleClicks();
});

// CSS для плавного появления
const style = document.createElement('style');
style.textContent = `
    .fade-in-up {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .btn-modern {
        transition: all 0.3s ease !important;
    }
    .btn-modern:active {
        transform: scale(0.95) !important;
    }
`;
document.head.appendChild(style);
</script>
<?php
include 'includes/auth.php';
include 'config/database.php';



$database = new Database();
$db = $database->getConnection();

// Получение featured товаров
$featured_query = "SELECT p.*, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.is_featured = TRUE LIMIT 6";
$featured_stmt = $db->prepare($featured_query);
$featured_stmt->execute();

// Получение товаров по акции
$sale_query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.is_on_sale = TRUE LIMIT 4";
$sale_stmt = $db->prepare($sale_query);
$sale_stmt->execute();

$page_title = "Иксфис Хобби - Магазин товаров для хобби";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <h1 class="hero-title">Творчество без границ</h1>
                <p class="hero-subtitle">Откройте для себя мир увлекательных хобби с нашими премиальными наборами и материалами</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="catalog.php" class="btn btn-modern btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Смотреть каталог
                    </a>
                    <a href="sales.php" class="btn btn-modern btn-accent btn-lg">
                        <i class="fas fa-fire me-2"></i>Акционные товары
                    </a>
                    <a href="training.php" class="btn btn-modern btn-lg" style="background: var(--gradient-accent);">
                        <i class="fas fa-calculator me-2"></i>Тренировочные задачи
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="modern-card glass-effect p-4 text-center">
                    <i class="fas fa-palette display-1 text-gradient mb-3"></i>
                    <h4 class="text-light mb-3">Более 1000 товаров для творчества</h4>
                    <p class="text-muted">От начинающих до профессиональных наборов</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-modern" style="background: rgba(45, 45, 68, 0.3);">
    <div class="container">
        <h2 class="section-title">Популярные товары</h2>
        <div class="row g-4">
            <?php while ($product = $featured_stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-lg-4 col-md-6 fade-in-up">
                <div class="product-card h-100">
                    <div class="position-relative">
                        <img src="images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 300px; object-fit: cover; width: 100%;">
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
                                    <small class="text-light opacity-75 text-decoration-line-through d-block"><?php echo $product['old_price']; ?> руб.</small>
                                <?php endif; ?>
                                <span class="h5 text-gradient mb-0"><?php echo $product['price']; ?> руб.</span>
                            </div>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-modern btn-sm">
                                <i class="fas fa-eye me-1"></i>Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Sale Products -->
<section class="section-modern">
    <div class="container">
        <h2 class="section-title">🔥 Горящие предложения</h2>
        <div class="row g-4">
            <?php while ($product = $sale_stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="product-card text-center h-100">
                    <div class="position-relative">
                        <img src="images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 220px; object-fit: cover; width: 100%;">
                        <span class="badge-modern position-absolute top-0 end-0 m-2">Скидка</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title text-white mb-2"><?php echo $product['name']; ?></h6>
                        <div class="mb-2">
                            <small class="text-light opacity-75 text-decoration-line-through d-block"><?php echo $product['old_price']; ?> руб.</small>
                            <div class="h5 text-gradient mb-0"><?php echo $product['price']; ?> руб.</div>
                        </div>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-modern btn-accent btn-sm mt-auto">
                            <i class="fas fa-bolt me-1"></i>Купить сейчас
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Training Tasks Section -->
<section class="section-modern" style="background: rgba(45, 45, 68, 0.3);">
    <div class="container">
        <h2 class="section-title">🧮 Тренировочные задачи</h2>
        <p class="text-center text-light opacity-75 mb-5">Развивайте математические навыки с нашими интерактивными инструментами</p>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-shapes display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Калькулятор фигур</h4>
                    <p class="text-light opacity-75 mb-4">Рассчитайте площадь и периметр различных геометрических фигур</p>
                    <a href="training_shapes.php" class="btn btn-modern">Открыть калькулятор</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-exchange-alt display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Конвертер систем счисления</h4>
                    <p class="text-light opacity-75 mb-4">Переводите числа между различными системами счисления</p>
                    <a href="training_converter.php" class="btn btn-modern">Открыть конвертер</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-chart-line display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Калькулятор процентов</h4>
                    <p class="text-light opacity-75 mb-4">Рассчитайте сложные проценты для инвестиций и вкладов</p>
                    <a href="training_interest.php" class="btn btn-modern">Открыть калькулятор</a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="training.php" class="btn btn-modern btn-lg">
                <i class="fas fa-calculator me-2"></i>Все тренировочные задачи
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>