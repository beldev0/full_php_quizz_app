<?php
namespace App\Models;

use App\Database;

class Notification {

    public static function getNotification($id, $table)
    {
        $pdo = Database::getConnection();
        if($table == 'quizz') {
            $req = "SELECT * FROM quizz_notification WHERE quizz_id = $id";
        } else {
            $req = "SELECT * FROM category_notification WHERE category_id = $id";
        }
        return $pdo->query($req)->fetch();
    }

    public static function addNotification($id, $motif)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO quizz_notification (motif, quizz_id) VALUES (?, ?)");
        $stmt->execute([$motif, $id]);
    }

    public static function haveNotification($id, $table)
    {
        $pdo = Database::getConnection();
        $t = ($table == 'quizz') ? 'quizz_notification' : 'category_notification';
        $at = ($table == 'quizz') ? 'quizz_id' : 'category_id';
        return $pdo->query("SELECT COUNT(*) FROM $t WHERE $at = $id")->fetchColumn() > 0;
    }

    public static function deleteNotification($id, $table)
    {
        $pdo = Database::getConnection();
        $t = ($table == 'quizz') ? 'quizz_notification' : 'category_notification';
        $at = ($table == 'quizz') ? 'quizz_id' : 'category_id';
        $pdo->exec("DELETE FROM $t WHERE $at = $id");
    }
}
?>