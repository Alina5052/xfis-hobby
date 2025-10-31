<?php
// training_converter.php
include 'includes/auth.php';
include 'config/database.php';

// Обработка формы
$result = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number = trim($_POST['number'] ?? '');
    $from_base = intval($_POST['from_base'] ?? 10);
    $to_base = intval($_POST['to_base'] ?? 2);
    
    if (empty($number)) {
        $error = "Введите число для конвертации";
    } else {
        try {
            // Преобразуем в десятичную систему
            $decimal = base_convert($number, $from_base, 10);
            
            // Преобразуем в целевую систему
            $result = base_convert($decimal, 10, $to_base);
            
            $result = "Результат: <strong>{$result}</strong><br><small>(в {$to_base}-ной системе)</small>";
            
        } catch (Exception $e) {
            $error = "Ошибка: неверный формат числа или системы счисления";
        }
    }
}

$page_title = "Конвертер систем счисления - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="modern-card">
                    <h2 class="text-gradient mb-4">🔄 Конвертер систем счисления</h2>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger modern-card mb-4">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($result): ?>
                        <div class="alert alert-success modern-card mb-4">
                            <h5 class="mb-2">✅ Конвертация завершена:</h5>
                            <div class="h5 mt-2"><?php echo $result; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-white">Введите число:</label>
                            <input type="text" class="form-control form-modern" name="number" 
                                   value="<?php echo htmlspecialchars($_POST['number'] ?? ''); ?>" 
                                   placeholder="Например: 255, FF, 1010" required>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-white">Из системы:</label>
                                <select class="form-select form-modern" name="from_base" required>
                                    <option value="2" <?php echo ($_POST['from_base'] ?? 10) == 2 ? 'selected' : ''; ?>>Двоичная (2)</option>
                                    <option value="8" <?php echo ($_POST['from_base'] ?? 10) == 8 ? 'selected' : ''; ?>>Восьмеричная (8)</option>
                                    <option value="10" <?php echo ($_POST['from_base'] ?? 10) == 10 ? 'selected' : ''; ?>>Десятичная (10)</option>
                                    <option value="16" <?php echo ($_POST['from_base'] ?? 10) == 16 ? 'selected' : ''; ?>>Шестнадцатеричная (16)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white">В систему:</label>
                                <select class="form-select form-modern" name="to_base" required>
                                    <option value="2" <?php echo ($_POST['to_base'] ?? 2) == 2 ? 'selected' : ''; ?>>Двоичная (2)</option>
                                    <option value="8" <?php echo ($_POST['to_base'] ?? 2) == 8 ? 'selected' : ''; ?>>Восьмеричная (8)</option>
                                    <option value="10" <?php echo ($_POST['to_base'] ?? 2) == 10 ? 'selected' : ''; ?>>Десятичная (10)</option>
                                    <option value="16" <?php echo ($_POST['to_base'] ?? 2) == 16 ? 'selected' : ''; ?>>Шестнадцатеричная (16)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-modern btn-lg w-100">
                            <i class="fas fa-exchange-alt me-2"></i>Конвертировать
                        </button>
                    </form>
                    
                    <div class="modern-card glass-effect mt-4 p-3">
                        <h6 class="text-white mb-2">💡 Подсказка:</h6>
                        <p class="text-light opacity-75 small mb-0">
                            • Двоичная: только 0 и 1 (например: 1011)<br>
                            • Восьмеричная: цифры 0-7 (например: 755)<br>
                            • Десятичная: обычные числа (например: 123)<br>
                            • Шестнадцатеричная: цифры 0-9 и A-F (например: FF, 1A3)
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>