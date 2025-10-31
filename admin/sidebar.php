<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse" style="background-color: #343a40;">
    <div class="position-sticky pt-3">
        <h4 class="text-white text-center mb-4">Админ-панель</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active bg-primary' : ''; ?>" 
                   href="index.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Дашборд
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active bg-primary' : ''; ?>" 
                   href="products.php">
                    <i class="fas fa-shopping-bag me-2"></i>Товары
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active bg-primary' : ''; ?>" 
                   href="categories.php">
                    <i class="fas fa-folder me-2"></i>Категории
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active bg-primary' : ''; ?>" 
                   href="orders.php">
                    <i class="fas fa-shopping-cart me-2"></i>Заказы
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active bg-primary' : ''; ?>" 
                   href="users.php">
                    <i class="fas fa-users me-2"></i>Пользователи
                </a>
            </li>
            <li class="nav-item mt-4">
                <a class="nav-link text-white" href="../index.php">
                    <i class="fas fa-home me-2"></i>На сайт
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>Выйти
                </a>
            </li>
        </ul>
    </div>
</nav>