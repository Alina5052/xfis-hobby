<?php
include '../includes/auth.php';
include '../config/database.php';
redirectIfNotAdmin();

$database = new Database();
$db = $database->getConnection();

// Обновление пользователя
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    
    $update_query = "UPDATE users SET is_admin = :is_admin WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':is_admin', $is_admin);
    $update_stmt->bindParam(':id', $user_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Права пользователя обновлены";
        header("Location: users.php");
        exit();
    }
}

// Получение всех пользователей
$users_query = "SELECT u.*, COUNT(o.id) as orders_count 
                FROM users u 
                LEFT JOIN orders o ON u.id = o.user_id 
                GROUP BY u.id 
                ORDER BY u.created_at DESC";
$users_stmt = $db->prepare($users_query);
$users_stmt->execute();
$users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);

// Статистика пользователей
$stats_query = "
    SELECT 
        COUNT(*) as total_users,
        COUNT(CASE WHEN is_admin = 1 THEN 1 END) as admin_users,
        COUNT(CASE WHEN is_admin = 0 THEN 1 END) as regular_users,
        COUNT(DISTINCT o.user_id) as users_with_orders
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id
";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$user_stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - Админ-панель</title>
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
                    <h1 class="h2">Управление пользователями</h1>
                </div>

                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <!-- Статистика -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h6>Всего пользователей</h6>
                                <h3><?php echo $user_stats['total_users']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h6>Администраторов</h6>
                                <h3><?php echo $user_stats['admin_users']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h6>Обычных пользователей</h6>
                                <h3><?php echo $user_stats['regular_users']; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h6>Сделали заказы</h6>
                                <h3><?php echo $user_stats['users_with_orders']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Список пользователей -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Список пользователей</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Пользователь</th>
                                        <th>Email</th>
                                        <th>Имя</th>
                                        <th>Заказов</th>
                                        <th>Тип</th>
                                        <th>Дата регистрации</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td>
                                            <strong><?php echo $user['username']; ?></strong>
                                            <?php if($user['id'] == $_SESSION['user_id']): ?>
                                                <span class="badge bg-info">Вы</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $user['email']; ?></td>
                                        <td><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $user['orders_count']; ?></span>
                                        </td>
                                        <td>
                                            <?php if($user['is_admin']): ?>
                                                <span class="badge bg-danger">Администратор</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Пользователь</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                                        data-bs-toggle="modal" data-bs-target="#userModal"
                                                        onclick="editUser(<?php echo $user['id']; ?>, <?php echo $user['is_admin']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">Текущий пользователь</span>
                                            <?php endif; ?>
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

    <!-- Модальное окно редактирования пользователя -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Редактирование пользователя</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="editUserId">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="isAdminCheck">
                                <label class="form-check-label" for="isAdminCheck">
                                    Администратор
                                </label>
                            </div>
                            <div class="form-text">
                                Администраторы имеют доступ к панели управления
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" name="update_user" class="btn btn-primary">Сохранить изменения</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editUser(userId, isAdmin) {
            document.getElementById('editUserId').value = userId;
            document.getElementById('isAdminCheck').checked = isAdmin == 1;
        }
    </script>
</body>
</html>