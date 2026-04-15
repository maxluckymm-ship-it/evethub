-- Создай базу: CREATE DATABASE eventhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    region VARCHAR(100),
    INDEX(name)
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'performer', 'admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE performers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    category_id INT,
    city_id INT,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    description TEXT,
    price_min INT,
    price_max INT,
    website VARCHAR(200),
    avatar_url VARCHAR(500) DEFAULT '/uploads/placeholder.jpg',
    rating DECIMAL(2,1) DEFAULT 0.0,
    is_verified BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (city_id) REFERENCES cities(id)
);

CREATE TABLE media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    performer_id INT,
    type ENUM('image', 'video'),
    url VARCHAR(500) NOT NULL,
    title VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (performer_id) REFERENCES performers(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    performer_id INT,
    user_name VARCHAR(100),
    text TEXT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (performer_id) REFERENCES performers(id) ON DELETE CASCADE
);

INSERT INTO categories (name) VALUES 
('Фотограф'), ('Видеограф'), ('Ведущий'), ('Декоратор'), ('Спецэффекты'), ('Банкетный зал');

INSERT INTO cities (name, region) VALUES 
('Москва', 'Московская область'),
('Санкт-Петербург', 'Ленинградская область'),
('Новосибирск', 'Новосибирская область'),
('Екатеринбург', 'Свердловская область'),
('Казань', 'Республика Татарстан');