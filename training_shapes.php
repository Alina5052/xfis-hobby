<?php
// training_shapes.php
include 'includes/auth.php';
include 'config/database.php';

// Обработка формы
$result = '';
$shape = $_POST['shape'] ?? 'circle';
$calculation_type = $_POST['calculation_type'] ?? 'area';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    switch ($shape) {
        case 'circle':
            $radius = floatval($_POST['radius'] ?? 0);
            if ($radius > 0) {
                if ($calculation_type == 'area') {
                    $area = M_PI * pow($radius, 2);
                    $result = [
                        'type' => 'Площадь круга',
                        'value' => round($area, 2),
                        'formula' => 'π × r²',
                        'calculation' => "π × $radius = " . round($area, 2)
                    ];
                } else {
                    $circumference = 2 * M_PI * $radius;
                    $result = [
                        'type' => 'Длина окружности',
                        'value' => round($circumference, 2),
                        'formula' => '2 × π × r',
                        'calculation' => "2 × π × $radius = " . round($circumference, 2)
                    ];
                }
            } else {
                $error = "Радиус должен быть положительным числом";
            }
            break;
            
        case 'rectangle':
            $length = floatval($_POST['length'] ?? 0);
            $width = floatval($_POST['width'] ?? 0);
            if ($length > 0 && $width > 0) {
                if ($calculation_type == 'area') {
                    $area = $length * $width;
                    $result = [
                        'type' => 'Площадь прямоугольника',
                        'value' => round($area, 2),
                        'formula' => 'a × b',
                        'calculation' => "$length × $width = " . round($area, 2)
                    ];
                } else {
                    $perimeter = 2 * ($length + $width);
                    $result = [
                        'type' => 'Периметр прямоугольника',
                        'value' => round($perimeter, 2),
                        'formula' => '2 × (a + b)',
                        'calculation' => "2 × ($length + $width) = " . round($perimeter, 2)
                    ];
                }
            } else {
                $error = "Длина и ширина должны быть положительными числами";
            }
            break;
            
        case 'triangle':
            $side1 = floatval($_POST['side1'] ?? 0);
            $side2 = floatval($_POST['side2'] ?? 0);
            $side3 = floatval($_POST['side3'] ?? 0);
            if ($side1 > 0 && $side2 > 0 && $side3 > 0) {
                // Проверка на существование треугольника
                if ($side1 + $side2 > $side3 && $side1 + $side3 > $side2 && $side2 + $side3 > $side1) {
                    if ($calculation_type == 'area') {
                        // Формула Герона
                        $s = ($side1 + $side2 + $side3) / 2;
                        $area = sqrt($s * ($s - $side1) * ($s - $side2) * ($s - $side3));
                        $result = [
                            'type' => 'Площадь треугольника',
                            'value' => round($area, 2),
                            'formula' => '√[s(s-a)(s-b)(s-c)]',
                            'calculation' => "√[$s × ($s-$side1) × ($s-$side2) × ($s-$side3)] = " . round($area, 2)
                        ];
                    } else {
                        $perimeter = $side1 + $side2 + $side3;
                        $result = [
                            'type' => 'Периметр треугольника',
                            'value' => round($perimeter, 2),
                            'formula' => 'a + b + c',
                            'calculation' => "$side1 + $side2 + $side3 = " . round($perimeter, 2)
                        ];
                    }
                } else {
                    $error = "Треугольник с такими сторонами не существует";
                }
            } else {
                $error = "Все стороны должны быть положительными числами";
            }
            break;
            
        case 'square':
            $side = floatval($_POST['side'] ?? 0);
            if ($side > 0) {
                if ($calculation_type == 'area') {
                    $area = pow($side, 2);
                    $result = [
                        'type' => 'Площадь квадрата',
                        'value' => round($area, 2),
                        'formula' => 'a²',
                        'calculation' => "$side² = " . round($area, 2)
                    ];
                } else {
                    $perimeter = 4 * $side;
                    $result = [
                        'type' => 'Периметр квадрата',
                        'value' => round($perimeter, 2),
                        'formula' => '4 × a',
                        'calculation' => "4 × $side = " . round($perimeter, 2)
                    ];
                }
            } else {
                $error = "Сторона должна быть положительным числом";
            }
            break;
            
        case 'sphere':
            $radius = floatval($_POST['sphere_radius'] ?? 0);
            if ($radius > 0) {
                if ($calculation_type == 'area') {
                    $area = 4 * M_PI * pow($radius, 2);
                    $result = [
                        'type' => 'Площадь поверхности сферы',
                        'value' => round($area, 2),
                        'formula' => '4 × π × r²',
                        'calculation' => "4 × π × $radius² = " . round($area, 2)
                    ];
                } else {
                    $volume = (4/3) * M_PI * pow($radius, 3);
                    $result = [
                        'type' => 'Объем сферы',
                        'value' => round($volume, 2),
                        'formula' => '(4/3) × π × r³',
                        'calculation' => "(4/3) × π × $radius³ = " . round($volume, 2)
                    ];
                }
            } else {
                $error = "Радиус должен быть положительным числом";
            }
            break;
    }
}

$page_title = "Калькулятор фигур - Иксфис Хобби";
include 'includes/header.php';
?>

<div class="section-modern">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="modern-card">
                    <h2 class="text-gradient mb-4">🧮 Калькулятор геометрических фигур</h2>
                    <p class="text-light opacity-75 mb-4">Рассчитайте параметры различных геометрических фигур</p>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger modern-card mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($result): ?>
                        <div class="modern-card glass-effect p-4 mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4 class="text-white mb-2">📐 <?php echo $result['type']; ?></h4>
                                    <p class="text-light opacity-75 mb-1">
                                        <strong>Формула:</strong> <?php echo $result['formula']; ?>
                                    </p>
                                    <p class="text-light opacity-75 mb-0">
                                        <strong>Расчет:</strong> <?php echo $result['calculation']; ?>
                                    </p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="display-4 text-gradient"><?php echo $result['value']; ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="shapeForm">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-white">Выберите фигуру:</label>
                                <select class="form-select form-modern" name="shape" id="shapeSelect" required>
                                    <option value="circle" <?php echo $shape == 'circle' ? 'selected' : ''; ?>>⭕ Круг</option>
                                    <option value="square" <?php echo $shape == 'square' ? 'selected' : ''; ?>>⬜ Квадрат</option>
                                    <option value="rectangle" <?php echo $shape == 'rectangle' ? 'selected' : ''; ?>>📏 Прямоугольник</option>
                                    <option value="triangle" <?php echo $shape == 'triangle' ? 'selected' : ''; ?>>🔺 Треугольник</option>
                                    <option value="sphere" <?php echo $shape == 'sphere' ? 'selected' : ''; ?>>🔵 Сфера</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white">Тип расчета:</label>
                                <select class="form-select form-modern" name="calculation_type" id="calculationType" required>
                                    <option value="area" <?php echo $calculation_type == 'area' ? 'selected' : ''; ?>>📐 Площадь/Поверхность</option>
                                    <option value="perimeter" <?php echo $calculation_type == 'perimeter' ? 'selected' : ''; ?>>📏 Периметр/Длина/Объем</option>
                                </select>
                            </div>
                        </div>

                        <!-- Визуализация фигуры -->
                        <div class="modern-card glass-effect p-4 mb-4 text-center">
                            <div id="shapeVisualization" class="shape-visualization">
                                <!-- Здесь будет отображаться выбранная фигура -->
                            </div>
                            <div id="shapeDescription" class="mt-3">
                                <p class="text-light opacity-75 mb-0" id="shapeDescText"></p>
                            </div>
                        </div>

                        <!-- Поля для круга -->
                        <div class="shape-fields" id="circleFields" style="display: <?php echo $shape == 'circle' ? 'block' : 'none'; ?>">
                            <div class="mb-3">
                                <label class="form-label text-white">Радиус (r):</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-modern" name="radius" 
                                           step="0.01" min="0.01" value="<?php echo $_POST['radius'] ?? 1; ?>" required>
                                    <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Поля для квадрата -->
                        <div class="shape-fields" id="squareFields" style="display: <?php echo $shape == 'square' ? 'block' : 'none'; ?>">
                            <div class="mb-3">
                                <label class="form-label text-white">Сторона (a):</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-modern" name="side" 
                                           step="0.01" min="0.01" value="<?php echo $_POST['side'] ?? 1; ?>" required>
                                    <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Поля для прямоугольника -->
                        <div class="shape-fields" id="rectangleFields" style="display: <?php echo $shape == 'rectangle' ? 'block' : 'none'; ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Длина (a):</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-modern" name="length" 
                                               step="0.01" min="0.01" value="<?php echo $_POST['length'] ?? 1; ?>" required>
                                        <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Ширина (b):</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-modern" name="width" 
                                               step="0.01" min="0.01" value="<?php echo $_POST['width'] ?? 1; ?>" required>
                                        <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Поля для треугольника -->
                        <div class="shape-fields" id="triangleFields" style="display: <?php echo $shape == 'triangle' ? 'block' : 'none'; ?>">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-white">Сторона A:</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-modern" name="side1" 
                                               step="0.01" min="0.01" value="<?php echo $_POST['side1'] ?? 1; ?>" required>
                                        <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-white">Сторона B:</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-modern" name="side2" 
                                               step="0.01" min="0.01" value="<?php echo $_POST['side2'] ?? 1; ?>" required>
                                        <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-white">Сторона C:</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-modern" name="side3" 
                                               step="0.01" min="0.01" value="<?php echo $_POST['side3'] ?? 1; ?>" required>
                                        <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Поля для сферы -->
                        <div class="shape-fields" id="sphereFields" style="display: <?php echo $shape == 'sphere' ? 'block' : 'none'; ?>">
                            <div class="mb-3">
                                <label class="form-label text-white">Радиус (r):</label>
                                <div class="input-group">
                                    <input type="number" class="form-control form-modern" name="sphere_radius" 
                                           step="0.01" min="0.01" value="<?php echo $_POST['sphere_radius'] ?? 1; ?>" required>
                                    <span class="input-group-text bg-dark text-white border-purple">ед.</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-modern btn-lg">
                                <i class="fas fa-calculator me-2"></i>Рассчитать
                            </button>
                            <button type="reset" class="btn btn-modern btn-outline">
                                <i class="fas fa-redo me-2"></i>Сбросить
                            </button>
                        </div>
                    </form>
                    
                    <!-- Справка по формулам -->
                    <div class="modern-card glass-effect mt-4 p-4">
                        <h5 class="text-white mb-3">📚 Справочник формул</h5>
                        <div id="formulasHelp">
                            <!-- Здесь будут отображаться формулы для выбранной фигуры -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.shape-visualization {
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.shape-svg {
    max-width: 120px;
    max-height: 120px;
    filter: drop-shadow(0 0 10px rgba(138, 43, 226, 0.3));
}

.formula-item {
    border-left: 3px solid var(--accent-color);
    padding-left: 15px;
    margin-bottom: 15px;
}

.formula-item:last-child {
    margin-bottom: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shapeSelect = document.getElementById('shapeSelect');
    const calculationType = document.getElementById('calculationType');
    const shapeVisualization = document.getElementById('shapeVisualization');
    const shapeDescText = document.getElementById('shapeDescText');
    const formulasHelp = document.getElementById('formulasHelp');
    
    // Описания фигур
    const shapeDescriptions = {
        circle: {
            area: 'Круг - множество точек плоскости, равноудаленных от центра',
            perimeter: 'Окружность - граница круга'
        },
        square: {
            area: 'Квадрат - правильный четырехугольник с равными сторонами и углами',
            perimeter: 'Квадрат - все стороны равны'
        },
        rectangle: {
            area: 'Прямоугольник - четырехугольник с прямыми углами',
            perimeter: 'Прямоугольник - противоположные стороны равны'
        },
        triangle: {
            area: 'Треугольник - фигура с тремя сторонами и тремя углами',
            perimeter: 'Треугольник - сумма длин трех сторон'
        },
        sphere: {
            area: 'Сфера - объемная фигура, все точки которой равноудалены от центра',
            perimeter: 'Сфера - объем шарообразной фигуры'
        }
    };
    
    // Формулы для справки
    const shapeFormulas = {
        circle: {
            area: { formula: 'S = π × r²', description: 'Площадь круга' },
            perimeter: { formula: 'P = 2 × π × r', description: 'Длина окружности' }
        },
        square: {
            area: { formula: 'S = a²', description: 'Площадь квадрата' },
            perimeter: { formula: 'P = 4 × a', description: 'Периметр квадрата' }
        },
        rectangle: {
            area: { formula: 'S = a × b', description: 'Площадь прямоугольника' },
            perimeter: { formula: 'P = 2 × (a + b)', description: 'Периметр прямоугольника' }
        },
        triangle: {
            area: { formula: 'S = √[s(s-a)(s-b)(s-c)]', description: 'Площадь по формуле Герона' },
            perimeter: { formula: 'P = a + b + c', description: 'Периметр треугольника' }
        },
        sphere: {
            area: { formula: 'S = 4 × π × r²', description: 'Площадь поверхности сферы' },
            perimeter: { formula: 'V = (4/3) × π × r³', description: 'Объем сферы' }
        }
    };
    
    // SVG для визуализации фигур
    const shapeSVG = {
        circle: `<svg class="shape-svg" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" stroke="#8a2be2" stroke-width="2" fill="rgba(138, 43, 226, 0.1)" />
                    <line x1="50" y1="50" x2="95" y2="50" stroke="#8a2be2" stroke-width="1" />
                    <text x="70" y="47" font-size="8" fill="#8a2be2">r</text>
                </svg>`,
        square: `<svg class="shape-svg" viewBox="0 0 100 100">
                    <rect x="10" y="10" width="80" height="80" stroke="#8a2be2" stroke-width="2" fill="rgba(138, 43, 226, 0.1)" />
                    <text x="50" y="60" font-size="8" fill="#8a2be2" text-anchor="middle">a</text>
                </svg>`,
        rectangle: `<svg class="shape-svg" viewBox="0 0 100 100">
                    <rect x="5" y="20" width="90" height="60" stroke="#8a2be2" stroke-width="2" fill="rgba(138, 43, 226, 0.1)" />
                    <text x="20" y="50" font-size="8" fill="#8a2be2">a</text>
                    <text x="50" y="85" font-size="8" fill="#8a2be2">b</text>
                </svg>`,
        triangle: `<svg class="shape-svg" viewBox="0 0 100 100">
                    <polygon points="50,10 90,90 10,90" stroke="#8a2be2" stroke-width="2" fill="rgba(138, 43, 226, 0.1)" />
                    <text x="30" y="70" font-size="6" fill="#8a2be2">a</text>
                    <text x="60" y="70" font-size="6" fill="#8a2be2">b</text>
                    <text x="45" y="30" font-size="6" fill="#8a2be2">c</text>
                </svg>`,
        sphere: `<svg class="shape-svg" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" stroke="#8a2be2" stroke-width="2" fill="url(#sphereGradient)" />
                    <defs>
                        <radialGradient id="sphereGradient">
                            <stop offset="0%" stop-color="rgba(138, 43, 226, 0.3)" />
                            <stop offset="100%" stop-color="rgba(138, 43, 226, 0.1)" />
                        </radialGradient>
                    </defs>
                    <line x1="50" y1="50" x2="95" y2="50" stroke="#8a2be2" stroke-width="1" />
                    <text x="70" y="47" font-size="8" fill="#8a2be2">r</text>
                </svg>`
    };
    
    function updateShapeDisplay() {
        const selectedShape = shapeSelect.value;
        const calcType = calculationType.value;
        
        // Обновляем визуализацию
        shapeVisualization.innerHTML = shapeSVG[selectedShape];
        
        // Обновляем описание
        shapeDescText.textContent = shapeDescriptions[selectedShape][calcType];
        
        // Обновляем справку по формулам
        updateFormulasHelp(selectedShape);
        
        // Скрываем все поля
        document.querySelectorAll('.shape-fields').forEach(function(field) {
            field.style.display = 'none';
        });
        
        // Показываем нужные поля
        document.getElementById(selectedShape + 'Fields').style.display = 'block';
        
        // Обновляем текст для сферы
        if (selectedShape === 'sphere') {
            const option = calculationType.options[calculationType.selectedIndex];
            if (calcType === 'perimeter') {
                option.text = '📏 Объем';
            } else {
                option.text = '📐 Площадь поверхности';
            }
        } else {
            // Восстанавливаем стандартные тексты
            calculationType.options[0].text = '📐 Площадь/Поверхность';
            calculationType.options[1].text = '📏 Периметр/Длина/Объем';
        }
    }
    
    function updateFormulasHelp(shape) {
        const formulas = shapeFormulas[shape];
        let html = '';
        
        for (const [type, data] of Object.entries(formulas)) {
            const typeName = type === 'area' ? 'Площадь' : (shape === 'sphere' && type === 'perimeter' ? 'Объем' : 'Периметр');
            html += `
                <div class="formula-item">
                    <strong class="text-white">${typeName}:</strong>
                    <div class="text-gradient">${data.formula}</div>
                    <small class="text-light opacity-75">${data.description}</small>
                </div>
            `;
        }
        
        formulasHelp.innerHTML = html;
    }
    
    // Инициализация
    updateShapeDisplay();
    
    // Обработчики событий
    shapeSelect.addEventListener('change', updateShapeDisplay);
    calculationType.addEventListener('change', updateShapeDisplay);
});
</script>

<?php include 'includes/footer.php'; ?>