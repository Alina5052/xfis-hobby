<?php
include 'includes/auth.php';
include 'config/database.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone'] ?? '');
    
    // Валидация
    $errors = [];
    
    if (empty($username)) $errors[] = "Имя пользователя обязательно";
    if (empty($email)) $errors[] = "Email обязателен";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный формат email";
    if (strlen($password) < 6) $errors[] = "Пароль должен быть не менее 6 символов";
    if ($password !== $confirm_password) $errors[] = "Пароли не совпадают";
    if (empty($first_name)) $errors[] = "Имя обязательно";
    if (empty($last_name)) $errors[] = "Фамилия обязательна";
    
    // Проверка уникальности
    $check_query = "SELECT id FROM users WHERE username = :username OR email = :email";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':username', $username);
    $check_stmt->bindParam(':email', $email);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        $errors[] = "Пользователь с таким именем или email уже существует";
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_query = "INSERT INTO users (username, email, password, first_name, last_name, phone) 
                        VALUES (:username, :email, :password, :first_name, :last_name, :phone)";
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->bindParam(':username', $username);
        $insert_stmt->bindParam(':email', $email);
        $insert_stmt->bindParam(':password', $hashed_password);
        $insert_stmt->bindParam(':first_name', $first_name);
        $insert_stmt->bindParam(':last_name', $last_name);
        $insert_stmt->bindParam(':phone', $phone);
        
        if ($insert_stmt->execute()) {
            $_SESSION['success'] = "Регистрация успешна! Теперь вы можете войти.";
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Ошибка при регистрации. Попробуйте еще раз.";
        }
    }
}

$page_title = "Регистрация - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="modern-card">
                    <h2 class="text-center text-gradient mb-4">Регистрация</h2>
                    
                    <?php if(isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger modern-card mb-4">
                            <?php foreach($errors as $error): ?>
                                <div class="text-white"><?php echo $error; ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Фамилия</label>
                                <input type="text" class="form-control form-modern" name="last_name" 
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Имя</label>
                                <input type="text" class="form-control form-modern" name="first_name" 
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Имя пользователя</label>
                                <input type="text" class="form-control form-modern" name="username" 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Телефон</label>
                                <input type="tel" class="form-control form-modern" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Email</label>
                            <input type="email" class="form-control form-modern" name="email" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Пароль</label>
                                <input type="password" class="form-control form-modern" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Подтвердите пароль</label>
                                <input type="password" class="form-control form-modern" name="confirm_password" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-modern w-100 mb-3">Зарегистрироваться</button>
                    </form>
                    
                    <div class="text-center">
                        <a href="login.php" class="text-gradient text-decoration-none">Уже есть аккаунт? Войдите</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>