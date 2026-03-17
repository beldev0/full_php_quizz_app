<?php

namespace App\Models;
use App\Database;

class User {

    public static function haveAdmin()
    {
        $pdo =  Database::getConnection();
        $nb = $pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();
        return $nb > 0;
    }

    public static function checkMailExist(string $email)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() != 0;
    }

    public static function saveUser($data, $role)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO user (firstname, lastname, email, mdp, role) VALUES (:firstname, :lastname, :email, :mdp, :role)");
        $stmt->execute([
            ':firstname' => $data['firstname'],
            ':lastname' => $data['lastname'],
            ':email' => $data['email'],
            ':mdp' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role' => $role
        ]);
        return $pdo->lastInsertId();
    }

    public static function getByMail(string $email)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(" SELECT * FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return empty($user) ? [] : $user;
    }

    public static function updateInfo($data, $id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE user SET firstname = :firstname, lastname = :lastname, email = :email WHERE id = $id");
        return $stmt->execute([
            ':firstname' => $data['firstname'],
            ':lastname' => $data['lastname'],
            ':email' => $data['email']
        ]);
    }

    public static function updatePassword($password, $id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE user SET mdp = ? WHERE id = $id");
        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function updateProfil($chemin, $id)
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE user SET profil = '$chemin' WHERE id = $id");
    }

    public static function afterQuizz($point, $id){
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE user SET donequizz = donequizz + 1, points = points + $point WHERE id = $id");
    }

    public static function topStats($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT points, donequizz FROM user WHERE id = $id")->fetch();
    }

}