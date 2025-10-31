<?php
include '../includes/auth.php';
include '../config/database.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

// Добавление/редактирование категории
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $image = $_POST['image'];
    
    if (isset($_POST['category_id'])) {
        // Редактирование
        $query = "UPDATE categories SET name = :name, description = :description, image = :image WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_POST['category_id']);
    } else {
        // Добавление
        $query = "INSERT INTO categories (name, description, image) VALUES (:name, :description, :image)";
        $stmt = $db->prepare($query);
    }
    
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':image', $image);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Категория успешно " . (isset($_POST['category_id']) ? "обновлена" : "добавлена");
        header("Location: categories.php");
        exit();
    } else {
        $error = "Ошибка при сохранении категории";
    }
}

// Удаление категории
if (isset($_GET['delete'])) {
    // Проверяем, есть ли товары в этой категории
    $check_query = "SELECT COUNT(*) FROM products WHERE category_id = :category_id";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':category_id', $_GET['delete']);
    $check_stmt->execute();
    $products_count = $check_stmt->fetchColumn();
    
    if ($products_count > 0) {
        $_SESSION['error'] = "Нельзя удалить категорию, в которой есть товары. Сначала удалите или переместите товары.";
    } else {
        $delete_query = "DELETE FROM categories WHERE id = :id";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->bindParam(':id', $_GET['delete']);
        if ($delete_stmt->execute()) {
            $_SESSION['success'] = "Категория успешно удалена";
        }
    }
    header("Location: categories.php");
    exit();
}

// Получение всех категорий
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_stmt = $db->prepare($categories_query);
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

// Получение категории для редактирования
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_query = "SELECT * FROM categories WHERE id = :id";
    $edit_stmt = $db->prepare($edit_query);
    $edit_stmt->bindParam(':id', $_GET['edit']);
    $edit_stmt->execute();
    $edit_category = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}

// Статистика по категориям
$stats_query = "
    SELECT c.id, c.name, COUNT(p.id) as products_count, 
           COALESCE(SUM(p.stock_quantity), 0) as total_stock
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id, c.name 
    ORDER BY products_count DESC
";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$category_stats = $stats_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление категориями - Админ-панель</title>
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
                    <h1 class="h2">Управление категориями</h1>
                </div>

                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <div class="row">
                    <!-- Форма категории -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php echo $edit_category ? 'Редактирование категории' : 'Добавление новой категории'; ?>
                                </h5>
                                <form method="POST">
                                    <?php if($edit_category): ?>
                                        <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Название категории</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?php echo $edit_category['name'] ?? ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Описание</label>
                                        <textarea class="form-control" name="description" rows="3"><?php echo $edit_category['description'] ?? ''; ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Изображение</label>
                                        <input type="text" class="form-control" name="image" 
                                               value="<?php echo $edit_category['image'] ?? ''; ?>" 
                                               placeholder="Название файла изображения">
                                        <div class="form-text">Введите название файла изображения (например: category.jpg)</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <?php echo $edit_category ? 'Обновить категорию' : 'Добавить категорию'; ?>
                                    </button>
                                    
                                    <?php if($edit_category): ?>
                                        <a href="categories.php" class="btn btn-secondary w-100 mt-2">Отмена</a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Список категорий -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Список категорий</h5>
                                
                                <?php if(empty($categories)): ?>
                                    <div class="alert alert-info">
                                        Категории не найдены. Добавьте первую категорию.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Название</th>
                                                    <th>Описание</th>
                                                    <th>Товаров</th>
                                                    <th>Действия</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($categories as $category): 
                                                    $products_count = 0;
                                                    foreach($category_stats as $stat) {
                                                        if ($stat['id'] == $category['id']) {
                                                            $products_count = $stat['products_count'];
                                                            break;
                                                        }
                                                    }
                                                ?>
                                                <tr>
                                                    <td><?php echo $category['id']; ?></td>
                                                    <td>
                                                        <strong><?php echo $category['name']; ?></strong>
                                                        <?php if($category['image']): ?>
                                                            <br><small class="text-muted"><?php echo $category['image']; ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo $category['description'] ? substr($category['description'], 0, 50) . '...' : '-'; ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo $products_count; ?></span>
                                                    </td>
                                                    <td>
                                                        <a href="categories.php?edit=<?php echo $category['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary">
                                                           <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="categories.php?delete=<?php echo $category['id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger" 
                                                           onclick="return confirm('Вы уверены, что хотите удалить эту категорию?')">
                                                           <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Статистика по категориям -->
                        <div class="card mt-4">
                            <div class="card-body">
                                <h5 class="card-title">Статистика по категориям</h5>
                                <div class="row">
                                    <?php foreach($category_stats as $stat): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo $stat['name']; ?></h6>
                                                <div class="d-flex justify-content-between">
                                                    <span>Товаров:</span>
                                                    <strong><?php echo $stat['products_count']; ?></strong>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span>На складе:</span>
                                                    <strong><?php echo $stat['total_stock']; ?> шт.</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>