<?php
// training_interest.php
include 'includes/auth.php';
include 'config/database.php';

// Обработка формы
$results = [];
$chart_data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $principal = floatval($_POST['principal'] ?? 0);
    $rate = floatval($_POST['rate'] ?? 0);
    $time = intval($_POST['time'] ?? 0);
    $compound_frequency = intval($_POST['compound_frequency'] ?? 1);
    
    if ($principal > 0 && $rate > 0 && $time > 0) {
        // Расчет по формуле сложных процентов: A = P(1 + r/n)^(nt)
        $r = $rate / 100;
        $amount = $principal * pow(1 + ($r / $compound_frequency), $compound_frequency * $time);
        $interest = $amount - $principal;
        
        $results = [
            'principal' => $principal,
            'rate' => $rate,
            'time' => $time,
            'frequency' => $compound_frequency,
            'final_amount' => $amount,
            'total_interest' => $interest
        ];
        
        // Генерация данных для графика
        for ($year = 0; $year <= $time; $year++) {
            $year_amount = $principal * pow(1 + ($r / $compound_frequency), $compound_frequency * $year);
            $chart_data[] = [
                'year' => $year,
                'amount' => $year_amount
            ];
        }
    }
}

$page_title = "Калькулятор сложных процентов - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="modern-card">
                    <h2 class="text-gradient mb-4">📈 Калькулятор сложных процентов</h2>

                    <form method="POST">
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Начальная сумма (P):</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-modern" name="principal" 
                                           step="100" min="0" value="<?php echo $_POST['principal'] ?? 10000; ?>" required>
                                    <span class="input-group-text bg-dark text-white border-purple">₽</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Годовая ставка (%):</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-modern" name="rate" 
                                           step="0.1" min="0" max="100" value="<?php echo $_POST['rate'] ?? 10; ?>" required>
                                    <span class="input-group-text bg-dark text-white border-purple">%</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Срок (лет):</label>
                                <input type="number" class="form-control form-modern" name="time" 
                                       min="1" max="50" value="<?php echo $_POST['time'] ?? 5; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Капитализация в год:</label>
                                <select class="form-select form-modern" name="compound_frequency" required>
                                    <option value="1" <?php echo ($_POST['compound_frequency'] ?? 1) == 1 ? 'selected' : ''; ?>>Ежегодно (1 раз)</option>
                                    <option value="2" <?php echo ($_POST['compound_frequency'] ?? 1) == 2 ? 'selected' : ''; ?>>Раз в полгода (2 раза)</option>
                                    <option value="4" <?php echo ($_POST['compound_frequency'] ?? 1) == 4 ? 'selected' : ''; ?>>Ежеквартально (4 раза)</option>
                                    <option value="12" <?php echo ($_POST['compound_frequency'] ?? 1) == 12 ? 'selected' : ''; ?>>Ежемесячно (12 раз)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-modern btn-lg w-100">
                            <i class="fas fa-chart-line me-2"></i>Рассчитать
                        </button>
                    </form>
                    
                    <?php if(!empty($results)): ?>
                    <div class="modern-card mt-4 glass-effect">
                        <h4 class="text-gradient mb-4">📊 Результаты расчета</h4>
                        
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <div class="modern-card p-3">
                                    <h6 class="text-white mb-2">Начальная сумма</h6>
                                    <div class="h4 text-gradient"><?php echo number_format($results['principal'], 0, ',', ' '); ?> ₽</div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="modern-card p-3">
                                    <h6 class="text-white mb-2">Накопленные проценты</h6>
                                    <div class="h4 text-accent">+<?php echo number_format($results['total_interest'], 0, ',', ' '); ?> ₽</div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="modern-card p-3">
                                    <h6 class="text-white mb-2">Итоговая сумма</h6>
                                    <div class="h4 text-success"><?php echo number_format($results['final_amount'], 0, ',', ' '); ?> ₽</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="text-white mb-3">📈 Рост капитала по годам:</h6>
                            <div class="table-responsive">
                                <table class="table table-dark table-modern">
                                    <thead>
                                        <tr>
                                            <th>Год</th>
                                            <th>Сумма</th>
                                            <th>Прирост</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($chart_data as $data): ?>
                                        <tr>
                                            <td class="text-white"><?php echo $data['year']; ?></td>
                                            <td class="text-gradient"><?php echo number_format($data['amount'], 0, ',', ' '); ?> ₽</td>
                                            <td class="text-accent">
                                                <?php if($data['year'] > 0): ?>
                                                    +<?php echo number_format($data['amount'] - $chart_data[$data['year']-1]['amount'], 0, ',', ' '); ?> ₽
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>