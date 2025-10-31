<?php
include '../includes/auth.php';
include '../config/database.php';

redirectIfNotAdmin();


$database = new Database();
$db = $database->getConnection();

// Добавление/редактирование товара
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $old_price = $_POST['old_price'] ?: NULL;
    $category_id = $_POST['category_id'];
    $stock_quantity = $_POST['stock_quantity'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_on_sale = isset($_POST['is_on_sale']) ? 1 : 0;
    
    if (isset($_POST['product_id'])) {
        // Редактирование
        $query = "UPDATE products SET name = :name, description = :description, price = :price, 
                 old_price = :old_price, category_id = :category_id, stock_quantity = :stock_quantity,
                 is_featured = :is_featured, is_on_sale = :is_on_sale 
                 WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['product_id']);
    } else {
        // Добавление
        $query = "INSERT INTO products (name, description, price, old_price, category_id, stock_quantity, is_featured, is_on_sale) 
                 VALUES (:name, :description, :price, :old_price, :category_id, :stock_quantity, :is_featured, :is_on_sale)";
        $stmt = $db->prepare($query);
    }
    
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':old_price', $old_price);
    $stmt->bindParam(':category_id', $category_id);
    $stmt->bindParam(':stock_quantity', $stock_quantity);
    $stmt->bindParam(':is_featured', $is_featured);
    $stmt->bindParam(':is_on_sale', $is_on_sale);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Товар успешно " . (isset($_POST['product_id']) ? "обновлен" : "добавлен");
        header("Location: products.php");
        exit();
    }
}

// Удаление товара
if (isset($_GET['delete'])) {
    $delete_query = "DELETE FROM products WHERE id = :id";
    $delete_stmt = $db->prepare($delete_query);
    $delete_stmt->bindParam(':id', $_GET['delete']);
    if ($delete_stmt->execute()) {
        $_SESSION['success'] = "Товар успешно удален";
        header("Location: products.php");
        exit();
    }
}

// Получение товаров
$products_query = "SELECT p.*, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  ORDER BY p.created_at DESC";
$products_stmt = $db->prepare($products_query);
$products_stmt->execute();
$products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение категорий
$categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Получение товара для редактирования
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_query = "SELECT * FROM products WHERE id = :id";
    $edit_stmt = $db->prepare($edit_query);
    $edit_stmt->bindParam(':id', $_GET['edit']);
    $edit_stmt->execute();
    $edit_product = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами - Админ-панель</title>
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
                    <h1 class="h2">Управление товарами</h1>
                </div>

                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <!-- Форма добавления/редактирования -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $edit_product ? 'Редактирование товара' : 'Добавление нового товара'; ?></h5>
                        <form method="POST">
                            <?php if($edit_product): ?>
                                <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                            <?php endif; ?>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Название товара</label>
                                    <input type="text" class="form-control" name="name" value="<?php echo $edit_product['name'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Категория</label>
                                    <select class="form-select" name="category_id" required>
                                        <option value="">Выберите категорию</option>
                                        <?php foreach($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ($edit_product['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                                <?php echo $category['name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="3" required><?php echo $edit_product['description'] ?? ''; ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Цена (руб.)</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Старая цена (руб.)</label>
                                    <input type="number" step="0.01" class="form-control" name="old_price" value="<?php echo $edit_product['old_price'] ?? ''; ?>">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Количество на складе</label>
                                    <input type="number" class="form-control" name="stock_quantity" value="<?php echo $edit_product['stock_quantity'] ?? 0; ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" 
                                        <?php echo ($edit_product['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label">Популярный товар</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="is_on_sale" value="1"
                                        <?php echo ($edit_product['is_on_sale'] ?? 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label">Товар по акции</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <?php echo $edit_product ? 'Обновить товар' : 'Добавить товар'; ?>
                            </button>
                            <?php if($edit_product): ?>
                                <a href="products.php" class="btn btn-secondary">Отмена</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Список товаров -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Список товаров</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Название</th>
                                        <th>Категория</th>
                                        <th>Цена</th>
                                        <th>На складе</th>
                                        <th>Статус</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($products as $product): ?>
                                    <tr>
                                        <td><?php echo $product['id']; ?></td>
                                        <td><?php echo $product['name']; ?></td>
                                        <td><?php echo $product['category_name']; ?></td>
                                        <td><?php echo $product['price']; ?> руб.</td>
                                        <td><?php echo $product['stock_quantity']; ?></td>
                                        <td>
                                            <?php if($product['is_on_sale']): ?>
                                                <span class="badge bg-danger">Акция</span>
                                            <?php endif; ?>
                                            <?php if($product['is_featured']): ?>
                                                <span class="badge bg-warning">Популярный</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="products.php?edit=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">Редактировать</a>
                                            <a href="products.php?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Вы уверены?')">Удалить</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>