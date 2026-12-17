
CREATE DATABASE IF NOT EXISTS school_canteen
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE school_canteen;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_class VARCHAR(30) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name, category, description, price)
VALUES
('Класически сандвич', 'Сандвичи', 'Шунка и кашкавал', 3.00),
('Тост с кашкавал', 'Сандвичи', 'Топъл и вкусен тост', 2.50),
('Чийзбургер', 'Бургери', 'Бургер с кашкавал', 5.00),
('Пилешки бургер', 'Бургери', 'С пилешко месо', 5.50),
('Класически хот-дог', 'Хот-дог', 'С кренвирш и сос', 3.50),
('Минерална вода', 'Напитки', '500 мл', 1.00),
('Натурален сок', 'Напитки', 'Плодов сок', 2.00),
('Лимонада', 'Напитки', 'Освежаваща напитка', 2.00),
('Шоколад', 'Десерти', 'Млечен шоколад', 2.50),
('Кроасан', 'Десерти', 'Шоколадов кроасан', 2.00);
