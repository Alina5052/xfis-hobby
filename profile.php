<?php
include 'includes/auth.php';
include 'config/database.php';
redirectIfNotLoggedIn();

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Получение данных пользователя
$user_query = "SELECT * FROM users WHERE id = :id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(':id', $user_id);
$user_stmt->execute();
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Получение заказов пользователя
$orders_query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
$orders_stmt = $db->prepare($orders_query);
$orders_stmt->bindParam(':user_id', $user_id);
$orders_stmt->execute();
$orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);

// Обновление профиля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    
    $update_query = "UPDATE users SET first_name = :first_name, last_name = :last_name, 
                    email = :email, address = :address, phone = :phone WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':first_name', $first_name);
    $update_stmt->bindParam(':last_name', $last_name);
    $update_stmt->bindParam(':email', $email);
    $update_stmt->bindParam(':address', $address);
    $update_stmt->bindParam(':phone', $phone);
    $update_stmt->bindParam(':id', $user_id);
    
    if ($update_stmt->execute()) {
        $success = "Профиль успешно обновлен!";
        $user_stmt->execute();
        $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error = "Ошибка при обновлении профиля";
    }
}

$page_title = "Профиль - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="modern-card text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-1"><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></h4>
                    <p class="text-light opacity-75 mb-2">@<?php echo $user['username']; ?></p>
                    <p class="text-light opacity-75 mb-3"><?php echo $user['email']; ?></p>
                    <div class="badge-modern">Заказов: <?php echo count($orders); ?></div>
                </div>
                
                <div class="modern-card mt-4">
                    <h5 class="text-white mb-3">Быстрые ссылки</h5>
                    <div class="d-grid gap-2">
                        <a href="cart.php" class="btn btn-modern btn-sm">
                            <i class="fas fa-shopping-cart me-2"></i>Корзина
                        </a>
                        <a href="catalog.php" class="btn btn-modern btn-sm">
                            <i class="fas fa-shopping-bag me-2"></i>Каталог товаров
                        </a>
                        <a href="sales.php" class="btn btn-modern btn-accent btn-sm">
                            <i class="fas fa-fire me-2"></i>Товары по акции
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="modern-card">
                    <h4 class="text-gradient mb-4">Редактирование профиля</h4>
                    
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Имя</label>
                                <input type="text" class="form-control form-modern" name="first_name" 
                                       value="<?php echo $user['first_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Фамилия</label>
                                <input type="text" class="form-control form-modern" name="last_name" 
                                       value="<?php echo $user['last_name']; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Email</label>
                            <input type="email" class="form-control form-modern" name="email" 
                                   value="<?php echo $user['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Телефон</label>
                            <input type="text" class="form-control form-modern" name="phone" 
                                   value="<?php echo $user['phone'] ?? ''; ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white">Адрес доставки</label>
                            <textarea class="form-control form-modern" name="address" rows="3"><?php echo $user['address'] ?? ''; ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-modern">Обновить профиль</button>
                    </form>
                </div>
                
                <!-- История заказов -->
                 
                <div class="modern-card mt-4">
                    <h4 class="text-gradient mb-4">История заказов</h4>
                    
                    <?php if(empty($orders)): ?>
                        <p class="text-light opacity-75 text-center py-3">У вас еще нет заказов.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-modern">
                                <thead>
                                    <tr>
                                        <th>№ Заказа</th>
                                        <th>Дата</th>
                                        <th>Сумма</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td class="text-white">#<?php echo $order['id']; ?></td>
                                        <td class="text-light"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                        <td class="text-gradient"><?php echo $order['total_amount']; ?> руб.</td>
                                        <td>
                                            <?php 
                                            $status_class = [
                                                'pending' => 'bg-secondary',
                                                'processing' => 'bg-warning',
                                                'shipped' => 'bg-info', 
                                                'delivered' => 'bg-success',
                                                'cancelled' => 'bg-danger'
                                            ];
                                            ?>
                                            <span class="badge <?php echo $status_class[$order['status']] ?? 'bg-secondary'; ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

