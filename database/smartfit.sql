-- SmartFit database. Import this file once in phpMyAdmin.
-- Each member keeps tables and sample data in their own section, so two members can edit this file.
-- To start again from zero: drop the "smartfit" database, then import again.
CREATE DATABASE smartfit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartfit;

-- ---------- Member 1 : accounts ----------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    security_question VARCHAR(100) NOT NULL,
    security_answer_hash VARCHAR(255) NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    role ENUM('User', 'Fitness Trainer', 'Nutritionist', 'Admin') NOT NULL DEFAULT 'User',
    age TINYINT UNSIGNED NULL,
    height_cm SMALLINT UNSIGNED NULL,
    weekly_target TINYINT UNSIGNED NOT NULL DEFAULT 4,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE user_goals (
    user_id INT NOT NULL,
    goal ENUM('Stay healthy', 'Lose weight', 'Build muscle', 'Improve endurance') NOT NULL,
    PRIMARY KEY (user_id, goal),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample data
-- Demo passwords: admin123 for the admin, user1234 for the others. Security answer: dhaka
INSERT INTO users (id, full_name, email, password_hash, security_question, security_answer_hash, gender, role, age, height_cm) VALUES
(1, 'SmartFit Admin', 'admin@smartfit.com', '$2y$10$MFJEg0CUojCp0jxQvBjnou9b2o6RqIT76xMB5fkqTM499SstchFcS', 'Which city were you born in?', '$2y$10$7yGkKTdiNEMCYRRTiN6aYulbkkIQ1DYj11gh/7cLHkvZDWPqpeGSy', 'Male', 'Admin', NULL, NULL),
(2, 'Rahim Uddin', 'rahim@example.com', '$2y$10$z9LUHbW2c0ly7rVQFOGOdu5CXuMhe8.MB993xpI.2a4OyHtX/8o4O', 'Which city were you born in?', '$2y$10$7yGkKTdiNEMCYRRTiN6aYulbkkIQ1DYj11gh/7cLHkvZDWPqpeGSy', 'Male', 'User', 22, 170),
(3, 'Karim Ahmed', 'karim@example.com', '$2y$10$z9LUHbW2c0ly7rVQFOGOdu5CXuMhe8.MB993xpI.2a4OyHtX/8o4O', 'Which city were you born in?', '$2y$10$7yGkKTdiNEMCYRRTiN6aYulbkkIQ1DYj11gh/7cLHkvZDWPqpeGSy', 'Male', 'Fitness Trainer', 28, 175),
(4, 'Nusrat Jahan', 'nusrat@example.com', '$2y$10$z9LUHbW2c0ly7rVQFOGOdu5CXuMhe8.MB993xpI.2a4OyHtX/8o4O', 'Which city were you born in?', '$2y$10$7yGkKTdiNEMCYRRTiN6aYulbkkIQ1DYj11gh/7cLHkvZDWPqpeGSy', 'Female', 'Nutritionist', 26, 160);

INSERT INTO user_goals (user_id, goal) VALUES (2, 'Stay healthy'), (2, 'Lose weight');

-- ---------- Member 2 : workouts ----------
CREATE TABLE workout_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    workout VARCHAR(50) NOT NULL,
    minutes SMALLINT UNSIGNED NOT NULL,
    logged_on DATE NOT NULL,
    INDEX (user_id, logged_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    day ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
    workout VARCHAR(50) NOT NULL,
    start_time TIME NOT NULL,
    UNIQUE (user_id, day, start_time),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO workout_logs (user_id, workout, minutes, logged_on) VALUES
(2, 'Brisk Walking', 30, CURDATE()),
(2, 'Bodyweight Strength', 20, CURDATE() - INTERVAL 1 DAY),
(2, 'Stretching', 15, CURDATE() - INTERVAL 2 DAY);

INSERT INTO schedules (user_id, day, workout, start_time) VALUES
(2, 'Monday', 'Brisk Walking', '07:00'),
(2, 'Thursday', 'Stretching', '18:30');

-- ---------- Member 3 : nutrition ----------
CREATE TABLE meal_ideas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meal_type ENUM('Breakfast', 'Lunch', 'Dinner', 'Snack') NOT NULL,
    food_name VARCHAR(100) NOT NULL,
    calories SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE meals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    meal_type ENUM('Breakfast', 'Lunch', 'Dinner', 'Snack') NOT NULL,
    food_name VARCHAR(100) NOT NULL,
    calories SMALLINT UNSIGNED NOT NULL,
    eaten_on DATE NOT NULL,
    INDEX (user_id, eaten_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE calorie_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    age TINYINT UNSIGNED NOT NULL,
    sex ENUM('Male', 'Female') NOT NULL,
    weight_kg DECIMAL(5,1) NOT NULL,
    height_cm SMALLINT UNSIGNED NOT NULL,
    activity DECIMAL(4,3) NOT NULL,
    estimate SMALLINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE water_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    logged_on DATE NOT NULL,
    weight_kg DECIMAL(5,1) NOT NULL,
    glasses TINYINT UNSIGNED NOT NULL,
    UNIQUE (user_id, logged_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO meal_ideas (meal_type, food_name, calories) VALUES
('Breakfast', 'Eggs & Whole-grain Toast', 350),
('Breakfast', 'Oatmeal with Banana', 300),
('Lunch', 'Chicken, Rice & Vegetables', 550),
('Lunch', 'Lentil Soup with Rice', 450),
('Dinner', 'Grilled Fish & Salad', 400),
('Dinner', 'Vegetable Curry with Roti', 420),
('Snack', 'Fruit & Yogurt', 200),
('Snack', 'Handful of Nuts', 180);

INSERT INTO meals (user_id, meal_type, food_name, calories, eaten_on) VALUES
(2, 'Breakfast', 'Eggs & Whole-grain Toast', 350, CURDATE()),
(2, 'Lunch', 'Chicken, Rice & Vegetables', 550, CURDATE()),
(2, 'Snack', 'Fruit & Yogurt', 200, CURDATE()),
(2, 'Dinner', 'Grilled Fish & Salad', 400, CURDATE() - INTERVAL 1 DAY);

-- ---------- Member 4 : progress and messages ----------
CREATE TABLE weight_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    weight_kg DECIMAL(5,1) NOT NULL,
    logged_on DATE NOT NULL,
    UNIQUE (user_id, logged_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message VARCHAR(1000) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment VARCHAR(1000) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample data
INSERT INTO weight_logs (user_id, weight_kg, logged_on) VALUES
(2, 68, CURDATE() - INTERVAL 1 DAY),
(2, 69, CURDATE() - INTERVAL 8 DAY),
(2, 70, CURDATE() - INTERVAL 15 DAY);
