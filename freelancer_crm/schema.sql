CREATE DATABASE IF NOT EXISTS freelancer_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE freelancer_crm;

-- Таблица фрилансеров (пользователей)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    hourly_rate DECIMAL(10, 2) DEFAULT 0.00, -- Почасовая ставка
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Таблица проектов (Раздел CRUD)
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    project_name VARCHAR(100) NOT NULL,
    stage VARCHAR(50) DEFAULT 'Planlama', -- Этапы: Planlama, Tasarım, Geliştirme, Test, Tamamlandı
    logged_hours DECIMAL(10, 2) DEFAULT 0.00, -- Потраченные часы
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;