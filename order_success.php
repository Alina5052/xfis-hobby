<?php
include 'includes/auth.php';
include 'config/database.php';
redirectIfNotLoggedIn();

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

$database = new Database();
$db = $database->getConnection();

// Получение информации о заказе
$order_query = "SELECT o.*, COUNT(oi.id) as items_count 
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                WHERE o.id = :order_id AND o.user_id = :user_id 
                GROUP BY o.id";
$order_stmt = $db->prepare($order_query);
$order_stmt->bindParam(':order_id', $order_id);
$order_stmt->bindParam(':user_id', $user_id);
$order_stmt->execute();
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: index.php");
    exit();
}

// Получение товаров заказа
$items_query = "SELECT oi.*, p.name, p.image 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = :order_id";
$items_stmt = $db->prepare($items_query);
$items_stmt->bindParam(':order_id', $order_id);
$items_stmt->execute();
$order_items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Заказ оформлен - Иксфис Хобби";
include 'includes/header.php';
?>

<!-- Success Section -->
<section class="section-modern" style="background: rgba(45, 45, 68, 0.3);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="modern-card text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle display-1 text-gradient"></i>
                    </div>
                    <h1 class="text-gradient mb-3">Заказ успешно оформлен!</h1>
                    <p class="text-light lead mb-4">Спасибо за ваш заказ. Мы уже начали его обработку.</p>
                    
                    <div class="modern-card glass-effect p-4 mb-4 text-start">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="text-white mb-2">📦 Информация о заказе</h6>
                                <p class="text-light opacity-75 mb-1"><strong>Номер заказа:</strong> #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                <p class="text-light opacity-75 mb-1"><strong>Дата заказа:</strong> <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></p>
                                <p class="text-light opacity-75 mb-1"><strong>Товаров:</strong> <?php echo $order['items_count']; ?> шт.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="text-white mb-2">💰 Стоимость</h6>
                                <p class="text-light opacity-75 mb-1"><strong>Общая сумма:</strong> <span class="text-gradient h5"><?php echo $order['total_amount']; ?> руб.</span></p>
                                <p class="text-light opacity-75 mb-1"><strong>Статус:</strong> 
                                    <span class="badge-modern">
                                        <?php 
                                        $status_text = [
                                            'pending' => '⏳ Ожидает обработки',
                                            'processing' => '🔄 В обработке',
                                            'shipped' => '🚚 Отправлен',
                                            'delivered' => '✅ Доставлен',
                                            'cancelled' => '❌ Отменен'
                                        ];
                                        echo $status_text[$order['status']] ?? $order['status'];
                                        ?>
                                    </span>
                                </p>
                                <p class="text-light opacity-75 mb-1"><strong>Оплата:</strong> 
                                    <?php 
                                    $payment_text = [
                                        'card' => '💳 Банковская карта',
                                        'cash' => '💵 Наличные',
                                        'sbp' => '📱 СБП',
                                        'online' => '🌐 Онлайн-оплата'
                                    ];
                                    echo $payment_text[$order['payment_method']] ?? $order['payment_method'];
                                    ?>
                                </p>
                            </div>
                        </div>
                        
                        <?php if(!empty($order['shipping_address'])): ?>
                        <div class="mt-3">
                            <h6 class="text-white mb-2">🏠 Адрес доставки</h6>
                            <p class="text-light opacity-75"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Товары заказа -->
                    <div class="modern-card glass-effect p-4 mb-4">
                        <h5 class="text-white mb-3">🛍️ Состав заказа</h5>
                        <div class="row">
                            <?php foreach($order_items as $item): ?>
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-center">
                                    <img src="images/<?php echo $item['image']; ?>" class="rounded me-3" alt="<?php echo $item['name']; ?>" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="text-white mb-1"><?php echo $item['name']; ?></h6>
                                        <p class="text-light opacity-75 mb-0">Количество: <?php echo $item['quantity']; ?> шт.</p>
                                    </div>
                                    <div class="text-end">
                                        <p class="text-gradient mb-0"><?php echo $item['price']; ?> руб.</p>
                                        <p class="text-light opacity-75 small mb-0">Итого: <?php echo $item['price'] * $item['quantity']; ?> руб.</p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-light opacity-75">
                            Мы отправим уведомление на вашу почту, когда заказ будет отправлен.<br>
                            Вы можете отслеживать статус заказа в личном кабинете.
                        </p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="profile.php" class="btn btn-modern">
                            <i class="fas fa-user me-2"></i>Мои заказы
                        </a>
                        <a href="catalog.php" class="btn btn-modern btn-accent">
                            <i class="fas fa-shopping-bag me-2"></i>Продолжить покупки
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>