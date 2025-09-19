-- Создание базы данных
CREATE DATABASE IF NOT EXISTS kids_story_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kids_story_db;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблица категорий
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    parent_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id)
);

-- Таблица товаров
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    brand VARCHAR(100),
    age_range VARCHAR(50),
    gender ENUM('male', 'female', 'unisex'),
    stock INT DEFAULT 0,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Таблица заказов
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('new', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'new',
    delivery_address TEXT NOT NULL,
    delivery_method ENUM('post', 'courier', 'pickup') NOT NULL,
    payment_method ENUM('cash', 'card', 'online') NOT NULL,
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Таблица элементов заказа
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Вставка тестовых данных

-- Добавление администратора
INSERT INTO users (email, password, first_name, last_name, phone, address, role) VALUES
('admin@kidsstory.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'Системы', '+79999999999', 'Административный адрес', 'admin');

-- Добавление категорий
INSERT INTO categories (name, description) VALUES
('Конструкторы', 'Развивающие конструкторы для детей всех возрастов'),
('Куклы', 'Куклы и аксессуары для девочек'),
('Машинки', 'Машинки, транспорт и техника для мальчиков'),
('Настольные игры', 'Развивающие и развлекательные настольные игры'),
('Мягкие игрушки', 'Плюшевые и мягкие игрушки для детей');

-- Добавление товаров
INSERT INTO products (name, description, price, image, brand, age_range, gender, stock, category_id) VALUES
('Конструктор LEGO City', 'Большой набор конструктора LEGO City с фигурками и аксессуарами', 2999.00, 'lego_city.jpg', 'LEGO', '6-12', 'unisex', 15, 1),
('Кукла Barbie', 'Красивая кукла Barbie с аксессуарами и сменной одеждой', 1599.00, 'barbie.jpg', 'Barbie', '3-6', 'female', 20, 2),
('Машинка Hot Wheels', 'Быстрая машинка Hot Wheels с треком', 499.00, 'hot_wheels.jpg', 'Hot Wheels', '3-6', 'male', 30, 3),
('Настольная игра Монополия', 'Классическая настольная игра Монополия для всей семьи', 1999.00, 'monopoly.jpg', 'Hasbro', '6-12', 'unisex', 10, 4),
('Плюшевый мишка', 'Мягкий плюшевый мишка коричневого цвета', 899.00, 'teddy_bear.jpg', 'Teddy', '0-3', 'unisex', 25, 5);