<?php

namespace App;
use PDO;

class Database {
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        try {
            $con = new PDO("mysql:host=localhost;charset=utf8mb4","root","");

            $con->exec("CREATE DATABASE IF NOT EXISTS quizzapp");

            $this->pdo = new PDO("mysql:host=localhost;dbname=quizzapp;charset=utf8mb4", 'root', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de donné :' . $e->getMessage());
        }
    }

    private static function getInstance()
    {
        if(self::$instance == null) {
            self::$instance =  new Database();
        }
        return self::$instance;
    }

    public static function getConnection()
    {
        return self::getInstance()->pdo;
    }
}
