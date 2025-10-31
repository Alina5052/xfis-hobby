<?php
include 'includes/auth.php';
include 'config/database.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "admin/index.php" : "index.php"));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT id, username, password, is_admin FROM users WHERE username = :username OR email = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = (bool)$user['is_admin'];
            
            header("Location: " . ($user['is_admin'] ? "admin/index.php" : "index.php"));
            exit();
        }
    }
    $error = "Неверное имя пользователя или пароль";
}

$page_title = "Вход - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="modern-card">
                    <h2 class="text-center text-gradient mb-4">Вход в систему</h2>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-white">Имя пользователя или Email</label>
                            <input type="text" class="form-control form-modern" name="username" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white">Пароль</label>
                            <input type="password" class="form-control form-modern" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-modern w-100 mb-3">Войти</button>
                    </form>
                    
                    <div class="text-center">
                        <a href="register.php" class="text-gradient text-decoration-none">Нет аккаунта? Зарегистрируйтесь</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>