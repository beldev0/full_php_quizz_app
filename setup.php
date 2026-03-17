<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\Database;

$pdo = Database::getConnection();

$pdo->exec("CREATE TABLE IF NOT EXISTS user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    firstname VARCHAR(30),
    lastname VARCHAR(30),
    email VARCHAR(30),
    profil VARCHAR(90),
    mdp VARCHAR(255),
    donequizz INT DEFAULT 0,
    points INT DEFAULT 0,
    role VARCHAR(20)
)");

// $pdo->exec("ALTER TABLE user ADD COLUMN profil VARCHAR(90)");

$pdo->exec("CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(30),
    description VARCHAR(60),
    author_id INT,
    date VARCHAR(10),
    status VARCHAR(30),
    CONSTRAINT fk_author FOREIGN KEY (author_id)
    REFERENCES user(id)
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS quizz (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(90),
    description VARCHAR(120),
    status VARCHAR(30),
    level VARCHAR(30),
    poster VARCHAR(60),
    category_id INT,
    nbquestion INT DEFAULT 0,
    author_id INT,
    CONSTRAINT fk_author_id FOREIGN KEY (author_id)
    REFERENCES user(id) 
    ON DELETE CASCADE,
    CONSTRAINT fk_category FOREIGN KEY (category_id)  
    REFERENCES categories(id)
    ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question VARCHAR(60),
    reponse VARCHAR(30),
    choice VARCHAR(600),
    quizz_id INT,
    CONSTRAINT fk_quizz_id FOREIGN KEY (quizz_id) 
    REFERENCES quizz(id)
    ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS category_notification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    motif VARCHAR(255),
    category_id INT,
    CONSTRAINT fk_category_notification_id
    FOREIGN KEY (category_id) REFERENCES categories(id) 
    ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS quizz_notification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    motif VARCHAR(255),
    quizz_id INT,
    CONSTRAINT fk_quizz_notification_id
    FOREIGN KEY (quizz_id) REFERENCES quizz(id) 
    ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    score VARCHAR(20),
    answers VARCHAR(255),
    user_id INT,
    quizz_id INT,
    percent INT,
    CONSTRAINT fk_history_user 
    FOREIGN KEY (user_id) REFERENCES user(id)
    ON DELETE CASCADE,
    CONSTRAINT fk_history_quizz 
    FOREIGN KEY (quizz_id) REFERENCES quizz(id)
    ON DELETE CASCADE
)");