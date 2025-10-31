<?php
// training.php
include 'includes/auth.php';
include 'config/database.php';

$page_title = "Тренировочные задачи - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <h1 class="section-title">🧮 Тренировочные задачи</h1>
        <p class="text-center text-light opacity-75 mb-5">Развивайте свои навыки с нашими интерактивными инструментами</p>

        <div class="row g-4">
            <!-- Калькулятор геометрических фигур -->
            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-shapes display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Калькулятор фигур</h4>
                    <p class="text-light opacity-75 mb-4">Рассчитайте площадь и периметр различных геометрических фигур</p>
                    <a href="training_shapes.php" class="btn btn-modern">Открыть калькулятор</a>
                </div>
            </div>

            <!-- Конвертер систем счисления -->
            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-exchange-alt display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Конвертер систем счисления</h4>
                    <p class="text-light opacity-75 mb-4">Переводите числа между различными системами счисления</p>
                    <a href="training_converter.php" class="btn btn-modern">Открыть конвертер</a>
                </div>
            </div>

            <!-- Калькулятор сложного процента -->
            <div class="col-lg-4 col-md-6">
                <div class="modern-card text-center h-100">
                    <div class="mb-4">
                        <i class="fas fa-chart-line display-1 text-gradient"></i>
                    </div>
                    <h4 class="text-white mb-3">Калькулятор процентов</h4>
                    <p class="text-light opacity-75 mb-4">Рассчитайте сложные проценты для инвестиций и вкладов</p>
                    <a href="training_interest.php" class="btn btn-modern">Открыть калькулятор</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>