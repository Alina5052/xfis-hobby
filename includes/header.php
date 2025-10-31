
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Иксфис Хобби - Магазин товаров для хобби'; ?></title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Modern Styles -->
    <link href="css/modern.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark modern-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-palette me-2"></i>Иксфис Хобби
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Переключить навигацию">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                           href="index.php">
                           <i class="fas fa-home me-1"></i>Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'catalog.php' ? 'active' : ''; ?>" 
                           href="catalog.php">
                           <i class="fas fa-shopping-bag me-1"></i>Каталог
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'active' : ''; ?>" 
                           href="sales.php">
                           <i class="fas fa-fire me-1"></i>Акции
                        </a>
                    </li>
                    <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/">
                               <i class="fas fa-cog me-1"></i>Админ-панель
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                

                <!-- Счетчик корзины -->
<?php
if (isLoggedIn()) {
    $database = new Database();
    $db = $database->getConnection();
    $user_id = $_SESSION['user_id'];
    
    $cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
    $cart_count_stmt = $db->prepare($cart_count_query);
    $cart_count_stmt->bindParam(':user_id', $user_id);
    $cart_count_stmt->execute();
    $cart_count = $cart_count_stmt->fetch(PDO::FETCH_ASSOC);
    $total_items = $cart_count['total'] ?? 0;
} else {
    $total_items = 0;
}
?>

<style>
.cart-counter {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--gradient-accent);
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
.cart-link {
    position: relative;
}
</style>

<!-- В навигации обновите ссылку на корзину: -->
<a href="cart.php" class="nav-link cart-link">
    <i class="fas fa-shopping-cart"></i> Корзина
    <?php if ($total_items > 0): ?>
        <span class="cart-counter"><?php echo $total_items; ?></span>
    <?php endif; ?>
</a>
<!-- В навигации обновите форму поиска: -->
<form class="d-flex me-3" action="search.php" method="GET">
    <div class="input-group">
        <input class="form-control form-modern" type="search" name="q" placeholder="Поиск товаров..." 
               aria-label="Поиск товаров" required>
        <button class="btn btn-modern" type="submit">
            <i class="fas fa-search"></i>
        </button>
    </div>
</form>
                
                <!-- User Menu -->
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" 
                               href="profile.php">
                               <i class="fas fa-user me-1"></i>Профиль
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i>Выйти
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" 
                               href="login.php">
                               <i class="fas fa-sign-in-alt me-1"></i>Войти
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : ''; ?>" 
                               href="register.php">
                               <i class="fas fa-user-plus me-1"></i>Регистрация
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">