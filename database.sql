-- Создание базы данных
CREATE DATABASE IF NOT EXISTS xfis_hobby DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xfis_hobby;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    address TEXT,
    phone VARCHAR(20),
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица категорий
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- Таблица товаров
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2),
    image VARCHAR(255),
    category_id INT,
    stock_quantity INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    is_on_sale BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Таблица корзины
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Таблица заказов
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Таблица элементов заказа
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Вставка тестовых данных
INSERT INTO categories (name, description, image) VALUES
('Моделирование', 'Наборы для сборки моделей, краски и инструменты', 'modeling.jpg'),
('Рисование', 'Краски, кисти, холсты и мольберты', 'drawing.jpg'),
('Рукоделие', 'Пряжа, ткани, вышивка и вязание', 'handmade.jpg'),
('Электроника', 'Наборы для пайки, Arduino, Raspberry Pi', 'electronics.jpg'),
('Деревообработка', 'Инструменты и материалы для работы с деревом', 'woodworking.jpg');

INSERT INTO products (name, description, price, old_price, image, category_id, stock_quantity, is_featured, is_on_sale) VALUES
('Набор для сборки корабля', 'Деревянный набор для сборки парусного корабля с детальной инструкцией', 2500.00, 3000.00, 'ship_model.jpg', 1, 15, TRUE, TRUE),
('Акварельные краски 24 цвета', 'Профессиональные акварельные краски в металлической коробке', 1200.00, NULL, 'watercolor.jpg', 2, 30, TRUE, FALSE),
('Набор для вязания', 'Шерсть и спицы для создания теплого свитера', 800.00, 1000.00, 'knitting_set.jpg', 3, 25, FALSE, TRUE),
('Arduino Starter Kit', 'Полный набор для начинающих с Arduino Uno', 3500.00, NULL, 'arduino_kit.jpg', 4, 10, TRUE, FALSE),
('Набор резца по дереву', 'Профессиональные резцы для художественной резьбы', 4200.00, 5000.00, 'wood_carving.jpg', 5, 8, FALSE, TRUE),
('Масляные краски', 'Набор масляных красок 12 цветов для художников', 1800.00, NULL, 'oil_paints.jpg', 2, 20, FALSE, FALSE),
('Вышивка крестом', 'Набор для вышивки картины "Горный пейзаж"', 600.00, 750.00, 'cross_stitch.jpg', 3, 35, FALSE, TRUE);

-- Создание администратора (пароль: admin123)
INSERT INTO users (username, email, password, first_name, last_name, is_admin) VALUES
('admin', 'admin@xfis-hobby.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'System', TRUE);

-- Создание обычного пользователя (пароль: user123)
INSERT INTO users (username, email, password, first_name, last_name) VALUES
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Иван', 'Петров');