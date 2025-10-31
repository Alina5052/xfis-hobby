<?php
include 'includes/auth.php';
include 'config/database.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: cart.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Получение данных из формы
$shipping_address = trim($_POST['shipping_address']);
$payment_method = $_POST['payment_method'];

// Валидация
if (empty($shipping_address)) {
    $_SESSION['error'] = "Пожалуйста, укажите адрес доставки";
    header("Location: cart.php");
    exit();
}

// Получение товаров из корзины
$cart_query = "SELECT c.*, p.name, p.price, p.stock_quantity 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = :user_id";
$cart_stmt = $db->prepare($cart_query);
$cart_stmt->bindParam(':user_id', $user_id);
$cart_stmt->execute();
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    $_SESSION['error'] = "Корзина пуста";
    header("Location: cart.php");
    exit();
}

try {
    $db->beginTransaction();
    
    // Расчет общей суммы
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Создание заказа
    $order_query = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, status) 
                   VALUES (:user_id, :total_amount, :shipping_address, :payment_method, 'pending')";
    $order_stmt = $db->prepare($order_query);
    $order_stmt->bindParam(':user_id', $user_id);
    $order_stmt->bindParam(':total_amount', $total_amount);
    $order_stmt->bindParam(':shipping_address', $shipping_address);
    $order_stmt->bindParam(':payment_method', $payment_method);
    $order_stmt->execute();
    
    $order_id = $db->lastInsertId();
    
    // Добавление товаров в заказ
    $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES (:order_id, :product_id, :quantity, :price)";
    $order_item_stmt = $db->prepare($order_item_query);
    
    foreach ($cart_items as $item) {
        // Проверка наличия товара
        if ($item['quantity'] > $item['stock_quantity']) {
            throw new Exception("Недостаточно товара '{$item['name']}' на складе. Доступно: {$item['stock_quantity']} шт.");
        }
        
        $order_item_stmt->bindParam(':order_id', $order_id);
        $order_item_stmt->bindParam(':product_id', $item['product_id']);
        $order_item_stmt->bindParam(':quantity', $item['quantity']);
        $order_item_stmt->bindParam(':price', $item['price']);
        $order_item_stmt->execute();
        
        // Обновление количества на складе
        $update_stock_query = "UPDATE products SET stock_quantity = stock_quantity - :quantity 
                             WHERE id = :product_id";
        $update_stock_stmt = $db->prepare($update_stock_query);
        $update_stock_stmt->bindParam(':quantity', $item['quantity']);
        $update_stock_stmt->bindParam(':product_id', $item['product_id']);
        $update_stock_stmt->execute();
    }
    
    // Очистка корзины
    $clear_cart_query = "DELETE FROM cart WHERE user_id = :user_id";
    $clear_cart_stmt = $db->prepare($clear_cart_query);
    $clear_cart_stmt->bindParam(':user_id', $user_id);
    $clear_cart_stmt->execute();
    
    $db->commit();
    
    // Перенаправление на страницу успеха
    header("Location: order_success.php?order_id=" . $order_id);
    exit();
    
} catch (Exception $e) {
    $db->rollBack();
    $_SESSION['error'] = "Ошибка при оформлении заказа: " . $e->getMessage();
    header("Location: cart.php");
    exit();
}
?>