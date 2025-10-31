<?php
include 'includes/auth.php';
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    $page_title = "Корзина - Иксфис Хобби";
    include 'includes/header.php';
    ?>
    
    <!-- Хлебные крошки -->
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-gradient">Главная</a></li>
                <li class="breadcrumb-item active text-light">Корзина</li>
            </ol>
        </nav>
    </div>

    <div class="section-modern">
        <div class="container">
            <h1 class="section-title">🛒 Корзина покупок</h1>
            
            <div class="modern-card text-center py-5">
                <i class="fas fa-shopping-cart display-1 text-gradient mb-3"></i>
                <h4 class="text-white mb-3">Для доступа к корзине требуется авторизация</h4>
                <p class="text-light opacity-75 mb-4">Войдите в свой аккаунт или зарегистрируйтесь, чтобы продолжить покупки</p>
                
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-3">
                        <a href="login.php" class="btn btn-modern btn-lg w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Войти в аккаунт
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="register.php" class="btn btn-modern btn-accent btn-lg w-100">
                            <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                        </a>
                    </div>
                </div>
                
                <div class="row justify-content-center mt-4">
                    <div class="col-md-8">
                        <div class="modern-card glass-effect p-4">
                            <h6 class="text-white mb-3">🎁 Преимущества регистрации:</h6>
                            <div class="row text-start">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-shopping-cart text-accent me-2"></i>
                                        <small class="text-light opacity-75">Сохраняйте товары в корзине</small>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-heart text-accent me-2"></i>
                                        <small class="text-light opacity-75">Добавляйте в избранное</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-history text-accent me-2"></i>
                                        <small class="text-light opacity-75">История заказов</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-tachometer-alt text-accent me-2"></i>
                                        <small class="text-light opacity-75">Быстрое оформление</small>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-gift text-accent me-2"></i>
                                        <small class="text-light opacity-75">Специальные предложения</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-star text-accent me-2"></i>
                                        <small class="text-light opacity-75">Бонусная программа</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <p class="text-light opacity-75 mb-3">или продолжите покупки как гость</p>
                    <a href="catalog.php" class="btn btn-outline-modern btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Продолжить покупки
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
    .btn-outline-modern {
        border: 2px solid var(--accent-color);
        color: var(--accent-color);
        background: transparent;
        transition: all 0.3s ease;
    }
    
    .btn-outline-modern:hover {
        background: var(--accent-color);
        color: white;
        transform: translateY(-2px);
    }
    </style>

    <?php
    include 'includes/footer.php';
    exit();
}

// Если пользователь авторизован, продолжаем выполнение основного кода
$user_id = $_SESSION['user_id'];

// Получение данных пользователя для оформления заказа
$user_query = "SELECT first_name, last_name, email, phone, address FROM users WHERE id = :user_id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(':user_id', $user_id);
$user_stmt->execute();
$user_data = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Обновление количества товара
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_quantity'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        
        if ($quantity <= 0) {
            // Удаление товара из корзины
            $delete_query = "DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id";
            $delete_stmt = $db->prepare($delete_query);
            $delete_stmt->bindParam(':user_id', $user_id);
            $delete_stmt->bindParam(':product_id', $product_id);
            $delete_stmt->execute();
            
            $_SESSION['success'] = "Товар удален из корзины";
        } else {
            // Проверка наличия на складе
            $stock_query = "SELECT stock_quantity FROM products WHERE id = :product_id";
            $stock_stmt = $db->prepare($stock_query);
            $stock_stmt->bindParam(':product_id', $product_id);
            $stock_stmt->execute();
            $stock = $stock_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stock && $quantity <= $stock['stock_quantity']) {
                $update_query = "UPDATE cart SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->bindParam(':quantity', $quantity);
                $update_stmt->bindParam(':user_id', $user_id);
                $update_stmt->bindParam(':product_id', $product_id);
                $update_stmt->execute();
                
                $_SESSION['success'] = "Количество товара обновлено";
            } else {
                $_SESSION['error'] = "Недостаточно товара на складе";
            }
        }
    }
    
    // Удаление товара
    if (isset($_POST['remove_item'])) {
        $product_id = intval($_POST['product_id']);
        
        $delete_query = "DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->bindParam(':user_id', $user_id);
        $delete_stmt->bindParam(':product_id', $product_id);
        $delete_stmt->execute();
        
        $_SESSION['success'] = "Товар удален из корзины";
    }
    
    // Удаление всех товаров
    if (isset($_POST['remove_all_items'])) {
        $delete_all_query = "DELETE FROM cart WHERE user_id = :user_id";
        $delete_all_stmt = $db->prepare($delete_all_query);
        $delete_all_stmt->bindParam(':user_id', $user_id);
        $delete_all_stmt->execute();
        
        $_SESSION['success'] = "Все товары удалены из корзины";
    }
    
    header("Location: cart.php");
    exit();
}

// Получение товаров в корзине
$query = "SELECT c.*, p.name, p.price, p.image, p.stock_quantity, p.old_price 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = :user_id 
          ORDER BY c.added_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Расчет итогов
$subtotal = 0;
$total_discount = 0;
$total_items = 0;

foreach ($cart_items as $item) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    $total_items += $item['quantity'];
    
    if ($item['old_price']) {
        $discount = ($item['old_price'] - $item['price']) * $item['quantity'];
        $total_discount += $discount;
    }
}

$shipping = 0; // Бесплатная доставка
$total = $subtotal + $shipping;

$page_title = "Корзина - Иксфис Хобби";
include 'includes/header.php';
?>

<!-- Хлебные крошки -->
<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-gradient">Главная</a></li>
            <li class="breadcrumb-item active text-light">Корзина</li>
        </ol>
    </nav>
</div>

<div class="section-modern">
    <div class="container">
        <h1 class="section-title">🛒 Корзина покупок</h1>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success modern-card mb-4">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger modern-card mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(empty($cart_items)): ?>
            <div class="modern-card text-center py-5">
                <i class="fas fa-shopping-cart display-1 text-gradient mb-3"></i>
                <h4 class="text-white mb-3">Ваша корзина пуста</h4>
                <p class="text-light opacity-75 mb-4">Добавьте товары из каталога</p>
                <a href="catalog.php" class="btn btn-modern btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Перейти к покупкам
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Список товаров -->
                <div class="col-lg-8">
                    <div class="modern-card">
                        <!-- Заголовок с выбором всех и удалением -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label text-white" for="selectAll">
                                        Выбрать все
                                    </label>
                                </div>
                                <form method="POST" id="removeAllForm">
                                    <input type="hidden" name="remove_all_items" value="1">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Удалить все товары из корзины?')">
                                        <i class="fas fa-trash me-1"></i>Удалить выбранные
                                    </button>
                                </form>
                            </div>
                            <a href="catalog.php" class="btn btn-modern btn-sm">
                                <i class="fas fa-plus me-2"></i>Добавить товары
                            </a>
                        </div>
                        
                        <!-- Список товаров -->
                        <div class="cart-items-list">
                            <?php foreach($cart_items as $index => $item): 
                                $item_total = $item['price'] * $item['quantity'];
                                $old_total = $item['old_price'] ? $item['old_price'] * $item['quantity'] : 0;
                            ?>
                            <div class="cart-item modern-card glass-effect p-3 mb-3" data-item-id="<?php echo $item['product_id']; ?>">
                                <div class="row align-items-center">
                                    <!-- Чекбокс выбора -->
                                    <div class="col-auto">
                                        <div class="form-check">
                                            <input class="form-check-input item-checkbox" type="checkbox" 
                                                   value="<?php echo $item['product_id']; ?>">
                                        </div>
                                    </div>
                                    
                                    <!-- Изображение товара -->
                                    <div class="col-auto">
                                        <img src="images/<?php echo $item['image']; ?>" 
                                             class="cart-item-image rounded" 
                                             alt="<?php echo $item['name']; ?>">
                                    </div>
                                    
                                    <!-- Информация о товаре -->
                                    <div class="col">
                                        <div class="row align-items-center">
                                            <div class="col-md-4">
                                                <h6 class="text-white mb-1"><?php echo $item['name']; ?></h6>
                                                <div class="price-info">
                                                    <?php if($item['old_price']): ?>
                                                        <small class="text-light opacity-75 text-decoration-line-through">
                                                            <?php echo number_format($item['old_price'], 0, ',', ' '); ?> руб.
                                                        </small>
                                                        <div class="text-gradient h6 mb-0"><?php echo number_format($item['price'], 0, ',', ' '); ?> руб.</div>
                                                    <?php else: ?>
                                                        <div class="text-gradient h6 mb-0"><?php echo number_format($item['price'], 0, ',', ' '); ?> руб.</div>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if($item['stock_quantity'] < 10 && $item['stock_quantity'] > 0): ?>
                                                    <small class="text-warning">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        Осталось всего <?php echo $item['stock_quantity']; ?> шт.
                                                    </small>
                                                <?php elseif($item['stock_quantity'] == 0): ?>
                                                    <small class="text-danger">
                                                        <i class="fas fa-times-circle me-1"></i>
                                                        Нет в наличии
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <!-- Управление количеством -->
                                            <div class="col-md-3">
                                                <div class="quantity-controls">
                                                    <form method="POST" class="d-flex align-items-center">
                                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                        <input type="hidden" name="update_quantity" value="1">
                                                        <button type="button" class="btn btn-sm btn-modern quantity-btn decrease-btn">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" name="quantity" 
                                                               value="<?php echo $item['quantity']; ?>" 
                                                               min="1" max="<?php echo $item['stock_quantity']; ?>"
                                                               class="form-control form-modern mx-2 text-center quantity-input" 
                                                               style="width: 70px;"
                                                               onchange="this.form.submit()">
                                                        <button type="button" class="btn btn-sm btn-modern quantity-btn increase-btn">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            
                                            <!-- Итог по товару -->
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <div class="h5 text-gradient mb-1"><?php echo number_format($item_total, 0, ',', ' '); ?> руб.</div>
                                                    <?php if($old_total > 0): ?>
                                                        <small class="text-success">
                                                            <i class="fas fa-piggy-bank me-1"></i>
                                                            Экономия <?php echo number_format($old_total - $item_total, 0, ',', ' '); ?> руб.
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <!-- Удаление -->
                                            <div class="col-md-2">
                                                <div class="text-end">
                                                    <form method="POST">
                                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                                        <input type="hidden" name="remove_item" value="1">
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Удалить товар из корзины?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Боковая панель с итогами -->
                <div class="col-lg-4">
                    <div class="modern-card sticky-top" style="top: 20px;">
                        <h5 class="text-white mb-4">Итоги заказа</h5>
                        
                        <div class="order-summary">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-light">Товары (<?php echo $total_items; ?>):</span>
                                <span class="text-white"><?php echo number_format($subtotal, 2, ',', ' '); ?> руб.</span>
                            </div>
                            
                            <?php if($total_discount > 0): ?>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-light">Скидка:</span>
                                <span class="text-success">-<?php echo number_format($total_discount, 2, ',', ' '); ?> руб.</span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-light">Доставка:</span>
                                <span class="text-success">Бесплатно</span>
                            </div>
                            
                            <hr class="my-3 border-secondary">
                            
                            <div class="d-flex justify-content-between mb-4">
                                <strong class="text-white h5">Итого:</strong>
                                <strong class="h4 text-gradient"><?php echo number_format($total, 2, ',', ' '); ?> руб.</strong>
                            </div>
                            
                            <button type="button" class="btn btn-modern btn-accent w-100 btn-lg" 
                                    data-bs-toggle="modal" data-bs-target="#checkoutModal">
                                <i class="fas fa-credit-card me-2"></i>Перейти к оформлению
                            </button>
                            
                            <div class="text-center mt-3">
                                <small class="text-light opacity-75">
                                    <i class="fas fa-lock me-1"></i>Безопасная оплата
                                </small>
                            </div>
                            
                            <!-- Дополнительные преимущества -->
                            <div class="mt-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-shipping-fast text-accent me-2"></i>
                                    <small class="text-light opacity-75">Бесплатная доставка</small>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-undo-alt text-accent me-2"></i>
                                    <small class="text-light opacity-75">Возврат в течение 14 дней</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shield-alt text-accent me-2"></i>
                                    <small class="text-light opacity-75">Гарантия качества</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Модальное окно оформления заказа -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modern-card">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">Оформление заказа</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="process_order.php">
                <div class="modal-body">
                    <!-- Информация о пользователе -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h6 class="text-white mb-3">👤 Ваши данные</h6>
                            <div class="modern-card glass-effect p-3">
                                <p class="text-light mb-1">
                                    <strong>Имя:</strong> <?php echo $user_data['first_name'] . ' ' . $user_data['last_name']; ?>
                                </p>
                                <p class="text-light mb-1">
                                    <strong>Email:</strong> <?php echo $user_data['email']; ?>
                                </p>
                                <p class="text-light mb-0">
                                    <strong>Телефон:</strong> <?php echo $user_data['phone'] ?: 'Не указан'; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <a href="profile.php" class="btn btn-modern btn-sm w-100">
                                <i class="fas fa-edit me-2"></i>Изменить данные
                            </a>
                        </div>
                    </div>
                    
                    <!-- Адрес доставки -->
                    <div class="mb-4">
                        <label class="form-label text-white">🏠 Адрес доставки *</label>
                        <textarea class="form-control form-modern" name="shipping_address" 
                                  rows="3" required placeholder="Укажите полный адрес доставки (город, улица, дом, квартира)"><?php echo $user_data['address'] ?? ''; ?></textarea>
                        <small class="text-light opacity-75">Обязательно для заполнения</small>
                    </div>
                    
                    <!-- Способ оплаты -->
                    <div class="mb-4">
                        <label class="form-label text-white">💳 Способ оплаты *</label>
                        <select class="form-select form-modern" name="payment_method" required>
                            <option value="card">💳 Банковская карта онлайн</option>
                            <option value="cash">💵 Наличные при получении</option>
                            <option value="sbp">📱 СБП (Сбербанк)</option>
                            <option value="online">🌐 Другие онлайн-платежи</option>
                        </select>
                    </div>
                    
                    <!-- Итоги заказа -->
                    <div class="modern-card glass-effect p-3 mb-3">
                        <h6 class="text-white mb-3">🛍️ Состав заказа</h6>
                        <?php foreach($cart_items as $item): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="flex-grow-1">
                                    <span class="text-light"><?php echo $item['name']; ?></span>
                                    <small class="text-light opacity-75 d-block">x<?php echo $item['quantity']; ?> шт. × <?php echo $item['price']; ?> руб.</small>
                                </div>
                                <span class="text-gradient fw-bold"><?php echo $item['price'] * $item['quantity']; ?> руб.</span>
                            </div>
                        <?php endforeach; ?>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-light">Товары:</span>
                            <span class="text-light"><?php echo number_format($subtotal, 2, ',', ' '); ?> руб.</span>
                        </div>
                        <?php if($total_discount > 0): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-light">Скидка:</span>
                            <span class="text-success">-<?php echo number_format($total_discount, 2, ',', ' '); ?> руб.</span>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-light">Доставка:</span>
                            <span class="text-success">Бесплатно</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between">
                            <strong class="text-white h5">Итого к оплате:</strong>
                            <strong class="text-gradient h4"><?php echo number_format($total, 2, ',', ' '); ?> руб.</strong>
                        </div>
                    </div>
                    
                    <!-- Информация о доставке -->
                    <div class="modern-card glass-effect p-3">
                        <h6 class="text-white mb-2">📦 Информация о доставке</h6>
                        <ul class="list-unstyled text-light opacity-75 small mb-0">
                            <li class="mb-1">• 🚚 Бесплатная доставка по всей России</li>
                            <li class="mb-1">• ⏱️ Срок доставки: 2-7 рабочих дней</li>
                            <li class="mb-1">• 📱 Отслеживание заказа доступно после отправки</li>
                            <li class="mb-1">• 🔄 Возврат в течение 14 дней</li>
                            <li>• 📞 Поддержка: +7 (999) 123-45-67</li>
                        </ul>
                    </div>
                </div>
                
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-2"></i>Вернуться в корзину
                    </button>
                    <button type="submit" class="btn btn-modern btn-accent btn-lg">
                        <i class="fas fa-check me-2"></i>Подтвердить заказ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.cart-item {
    transition: all 0.3s ease;
    border: 1px solid rgba(139, 95, 191, 0.2);
    border-radius: 12px;
    background: rgba(45, 45, 68, 0.5);
}

.cart-item:hover {
    border-color: rgba(139, 95, 191, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.cart-item-image {
    height: 80px;
    width: 80px;
    object-fit: cover;
}

.quantity-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.quantity-btn {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    transition: all 0.2s ease;
    border: none;
    background: var(--gradient-accent);
    color: white;
}

.quantity-btn:hover {
    transform: scale(1.1);
    background: var(--accent-color);
}

.quantity-input {
    width: 70px !important;
    min-width: 70px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(139, 95, 191, 0.3);
    color: white;
    font-weight: bold;
    text-align: center;
    margin: 0 8px !important;
}

.quantity-input:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 0.2rem rgba(138, 43, 226, 0.25);
    background: rgba(255, 255, 255, 0.15);
}

/* Убираем стрелки у input number */
.quantity-input::-webkit-outer-spin-button,
.quantity-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.quantity-input[type=number] {
    -moz-appearance: textfield;
}

.price-info {
    min-height: auto;
}

.order-summary {
    position: relative;
}

.sticky-top {
    position: sticky;
    z-index: 10;
}

/* Стили для чекбоксов */
.form-check-input {
    background-color: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(139, 95, 191, 0.3);
    width: 18px;
    height: 18px;
}

.form-check-input:checked {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
}

.form-check-label {
    font-weight: 500;
}

/* Адаптивность для мобильных устройств */
@media (max-width: 768px) {
    .cart-item {
        padding: 15px !important;
    }
    
    .cart-item .row > div {
        margin-bottom: 15px;
    }
    
    .cart-item .row > div:last-child {
        margin-bottom: 0;
    }
    
    .quantity-controls {
        justify-content: center !important;
    }
    
    .cart-item-image {
        height: 60px;
        width: 60px;
    }
    
    .quantity-input {
        width: 60px !important;
        min-width: 60px;
    }
}

/* Анимация появления товаров */
.cart-item {
    animation: slideInUp 0.5s ease forwards;
    opacity: 0;
    transform: translateY(20px);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Задержка для последовательного появления */
.cart-item:nth-child(1) { animation-delay: 0.1s; }
.cart-item:nth-child(2) { animation-delay: 0.2s; }
.cart-item:nth-child(3) { animation-delay: 0.3s; }
.cart-item:nth-child(4) { animation-delay: 0.4s; }
.cart-item:nth-child(5) { animation-delay: 0.5s; }
.cart-item:nth-child(6) { animation-delay: 0.6s; }

/* Стили для кнопки удаления */
.btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border: none;
    transition: all 0.3s ease;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #a71e2a);
    transform: scale(1.05);
}

.btn-outline-danger {
    border-color: #dc3545;
    color: #dc3545;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-outline-modern {
    border: 2px solid var(--accent-color);
    color: var(--accent-color);
    background: transparent;
    transition: all 0.3s ease;
}

.btn-outline-modern:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Управление выбором всех товаров
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const removeAllForm = document.getElementById('removeAllForm');
    
    // Выбрать все / снять выделение
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    
    // Обновление состояния "Выбрать все"
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(itemCheckboxes).some(cb => cb.checked);
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            }
        });
    });
    
    // Удаление выбранных товаров
    if (removeAllForm) {
        removeAllForm.addEventListener('submit', function(e) {
            const checkedItems = Array.from(itemCheckboxes).filter(cb => cb.checked);
            
            if (checkedItems.length === 0) {
                e.preventDefault();
                alert('Пожалуйста, выберите товары для удаления');
                return false;
            }
            
            if (!confirm(`Вы уверены, что хотите удалить ${checkedItems.length} товаров из корзины?`)) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Обработка кнопок увеличения/уменьшения количества
    const decreaseButtons = document.querySelectorAll('.decrease-btn');
    const increaseButtons = document.querySelectorAll('.increase-btn');
    
    decreaseButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const quantityInput = form.querySelector('.quantity-input');
            let currentValue = parseInt(quantityInput.value);
            
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
                form.submit();
            }
        });
    });
    
    increaseButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const quantityInput = form.querySelector('.quantity-input');
            const max = parseInt(quantityInput.getAttribute('max'));
            let currentValue = parseInt(quantityInput.value);
            
            if (currentValue < max) {
                quantityInput.value = currentValue + 1;
                form.submit();
            } else {
                alert('Максимальное количество: ' + max);
            }
        });
    });
    
    // Подтверждение удаления отдельного товара
    const deleteButtons = document.querySelectorAll('button[name="remove_item"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить товар из корзины?')) {
                e.preventDefault();
            }
        });
    });
    
    // Валидация количества при ручном вводе
    const quantityInputs = document.querySelectorAll('.quantity-input');
    quantityInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            let value = parseInt(this.value);
            
            if (isNaN(value) || value < min) {
                this.value = min;
            } else if (value > max) {
                this.value = max;
                alert('Максимальное количество: ' + max);
            }
        });
    });
    
    // Плавное появление модального окна
    const checkoutModal = document.getElementById('checkoutModal');
    if (checkoutModal) {
        checkoutModal.addEventListener('show.bs.modal', function () {
            this.style.opacity = '0';
            setTimeout(() => {
                this.style.transition = 'opacity 0.3s ease';
                this.style.opacity = '1';
            }, 10);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>