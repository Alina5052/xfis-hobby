<?php
include '../includes/auth.php';
include '../config/database.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

// Обновление статуса заказа
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $update_query = "UPDATE orders SET status = :status WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':status', $status);
    $update_stmt->bindParam(':id', $order_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Статус заказа #$order_id успешно обновлен";
        header("Location: orders.php");
        exit();
    } else {
        $error = "Ошибка при обновлении статуса заказа";
    }
}

// Получение параметров фильтрации
$status_filter = $_GET['status'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Построение запроса для заказов
$query = "SELECT o.*, u.username, u.email, u.first_name, u.last_name 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($status_filter)) {
    $query .= " AND o.status = :status";
    $params[':status'] = $status_filter;
}

if (!empty($date_from)) {
    $query .= " AND DATE(o.created_at) >= :date_from";
    $params[':date_from'] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(o.created_at) <= :date_to";
    $params[':date_to'] = $date_to;
}

$query .= " ORDER BY o.created_at DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Статистика заказов
$stats_query = "
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order_value,
        COUNT(CASE WHEN status = 'delivered' THEN 1 END) as completed_orders,
        COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders
    FROM orders
";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$order_stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Получение деталей заказа для модального окна
$order_details = [];
if (isset($_GET['view'])) {
    $order_id = $_GET['view'];
    $details_query = "
        SELECT o.*, u.username, u.email, u.first_name, u.last_name, u.phone,
               oi.*, p.name as product_name, p.image as product_image
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        JOIN order_items oi ON o.id = oi.order_id 
        JOIN products p ON oi.product_id = p.id 
        WHERE o.id = :order_id
    ";
    $details_stmt = $db->prepare($details_query);
    $details_stmt->bindParam(':order_id', $order_id);
    $details_stmt->execute();
    $order_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами - Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
        .sidebar {
            background-color: #343a40;
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: #007bff;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Управление заказами</h1>
                </div>

                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <!-- Статистика -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h6>Всего заказов</h6>
                                <h3><?php echo $order_stats['total_orders']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h6>Общая выручка</h6>
                                <h3><?php echo $order_stats['total_revenue'] ?? 0; ?> ₽</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h6>Средний чек</h6>
                                <h3><?php echo round($order_stats['avg_order_value'] ?? 0, 2); ?> ₽</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h6>В обработке</h6>
                                <h3><?php echo $order_stats['pending_orders']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-secondary text-white">
                            <div class="card-body text-center">
                                <h6>Завершено</h6>
                                <h3><?php echo $order_stats['completed_orders']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Фильтры -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Фильтры</h5>
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Статус заказа</label>
                                <select name="status" class="form-select">
                                    <option value="">Все статусы</option>
                                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Ожидание</option>
                                    <option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>В обработке</option>
                                    <option value="shipped" <?php echo $status_filter == 'shipped' ? 'selected' : ''; ?>>Отправлен</option>
                                    <option value="delivered" <?php echo $status_filter == 'delivered' ? 'selected' : ''; ?>>Доставлен</option>
                                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Отменен</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Дата с</label>
                                <input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Дата по</label>
                                <input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">Применить</button>
                                    <a href="orders.php" class="btn btn-secondary">Сбросить</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Список заказов -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Список заказов</h5>
                        
                        <?php if(empty($orders)): ?>
                            <div class="alert alert-info">
                                Заказы не найдены.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Клиент</th>
                                            <th>Сумма</th>
                                            <th>Статус</th>
                                            <th>Дата</th>
                                            <th>Адрес доставки</th>
                                            <th>Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td>
                                                <strong><?php echo $order['first_name'] . ' ' . $order['last_name']; ?></strong><br>
                                                <small class="text-muted"><?php echo $order['email']; ?></small>
                                            </td>
                                            <td><?php echo $order['total_amount']; ?> ₽</td>
                                            <td>
                                                <span class="badge 
                                                    <?php echo $order['status'] == 'delivered' ? 'bg-success' : 
                                                          ($order['status'] == 'processing' ? 'bg-warning' : 
                                                          ($order['status'] == 'shipped' ? 'bg-info' : 
                                                          ($order['status'] == 'cancelled' ? 'bg-danger' : 'bg-secondary'))); ?>">
                                                    <?php 
                                                    $status_labels = [
                                                        'pending' => 'Ожидание',
                                                        'processing' => 'В обработке',
                                                        'shipped' => 'Отправлен',
                                                        'delivered' => 'Доставлен',
                                                        'cancelled' => 'Отменен'
                                                    ];
                                                    echo $status_labels[$order['status']] ?? $order['status']; 
                                                    ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <small><?php echo substr($order['shipping_address'], 0, 50); ?>...</small>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        data-bs-toggle="modal" data-bs-target="#orderModal"
                                                        onclick="loadOrderDetails(<?php echo $order['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                                        data-bs-toggle="modal" data-bs-target="#statusModal"
                                                        onclick="setOrderId(<?php echo $order['id']; ?>, '<?php echo $order['status']; ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Модальное окно деталей заказа -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Детали заказа #<span id="modalOrderId"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetails">
                    <!-- Детали заказа будут загружены через AJAX -->
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно изменения статуса -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Изменение статуса заказа #<span id="statusOrderId"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="updateOrderId">
                        <div class="mb-3">
                            <label class="form-label">Новый статус</label>
                            <select name="status" class="form-select" id="statusSelect" required>
                                <option value="pending">Ожидание</option>
                                <option value="processing">В обработке</option>
                                <option value="shipped">Отправлен</option>
                                <option value="delivered">Доставлен</option>
                                <option value="cancelled">Отменен</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Обновить статус</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setOrderId(orderId, currentStatus) {
            document.getElementById('updateOrderId').value = orderId;
            document.getElementById('statusOrderId').textContent = orderId;
            document.getElementById('statusSelect').value = currentStatus;
        }

        function loadOrderDetails(orderId) {
            document.getElementById('modalOrderId').textContent = orderId;
            document.getElementById('orderDetails').innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div></div>';
            
            // В реальном проекте здесь был бы AJAX запрос
            // Для демонстрации просто перезагружаем страницу с параметром view
            window.location.href = 'orders.php?view=' + orderId;
        }

        // Если есть параметр view, показываем модальное окно при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(isset($_GET['view']) && !empty($order_details)): ?>
                const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
                document.getElementById('modalOrderId').textContent = <?php echo $_GET['view']; ?>;
                
                let detailsHTML = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Клиент:</strong> ${<?php echo json_encode($order_details[0]['first_name'] . ' ' . $order_details[0]['last_name']); ?>}<br>
                            <strong>Email:</strong> ${<?php echo json_encode($order_details[0]['email']); ?>}<br>
                            <strong>Телефон:</strong> ${<?php echo json_encode($order_details[0]['phone'] ?? 'Не указан'); ?>}
                        </div>
                        <div class="col-md-6">
                            <strong>Адрес доставки:</strong><br>
                            ${<?php echo json_encode($order_details[0]['shipping_address']); ?>}<br>
                            <strong>Способ оплаты:</strong> ${<?php echo json_encode($order_details[0]['payment_method'] ?? 'Не указан'); ?>}
                        </div>
                    </div>
                    <hr>
                    <h6>Товары в заказе:</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                <?php foreach($order_details as $item): ?>
                    detailsHTML += `
                        <tr>
                            <td>${<?php echo json_encode($item['product_name']); ?>}</td>
                            <td>${<?php echo $item['price']; ?>} ₽</td>
                            <td>${<?php echo $item['quantity']; ?>}</td>
                            <td>${<?php echo $item['price'] * $item['quantity']; ?>} ₽</td>
                        </tr>
                    `;
                <?php endforeach; ?>
                
                detailsHTML += `
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                                <td><strong>${<?php echo $order_details[0]['total_amount']; ?>} ₽</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                `;
                
                document.getElementById('orderDetails').innerHTML = detailsHTML;
                orderModal.show();
            <?php endif; ?>
        });
    </script>
</body>
</html>