<?php
namespace App\Models;

use App\Database;

class Quizz {

    public static function getCategories($status = '')
    {
        $pdo = Database::getConnection();
        if($status == '') {
            $req =  "SELECT * FROM categories";
        } else {
            $req = "
            SELECT 
                c.id,
                c.title,
                c.date,
                u.firstname,
                u.lastname
            FROM categories AS c
            INNER JOIN user AS u
            ON c.author_id = u.id
            WHERE c.status = 'unpublished'
            ";
        }
        $categories = $pdo->query($req)->fetchAll();
        return empty($categories) ? [] : $categories;
    }

    public static function addCategory($name, $id, $status, $date)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO categories (title, author_id, status, date) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $id, $status, $date]);
    }

    public static function categoryExist($name)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE title = ?");
        $stmt->execute([$name]);
        $cat = $stmt->fetchAll();
        return count($cat) > 0;
    }

    public static function updateCategoryStatus($id, $status)
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE categories SET status = '$status' WHERE id = $id");
    }

    public static function addQuizz($author_id, $data, $status, $poster = '')
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO quizz(title, description, status, level, author_id, category_id, poster) VALUES (:title, :description, :status, :level, :author_id, :category_id, :poster)");
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':status' => $status,
            ':level' => $data['level'],
            ':author_id' => $author_id,
            ':category_id' => $data['category_id'],
            ':poster' => $poster
        ]);
        return $pdo->lastInsertId();
    }

    public static function quizzInfo($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
        SELECT
            q.title AS quizz_title,
            q.description,
            q.level,
            q.status,
            q.nbquestion,
            q.poster,
            c.title AS category_title
        FROM quizz AS q
        JOIN categories AS c 
        ON q.category_id = c.id 
        WHERE q.id = $id
        ");
        $stmt->execute();

        return $stmt->fetch();
    }

    public static function addQuestion($quizz, $data)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO questions (question, reponse, choice, quizz_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['question'], $data['answer'], $data['choice'], $quizz]);
    }

    public static function getQuestions($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM questions WHERE quizz_id  = $id");
        $questions = $stmt->fetchAll();
        return empty($questions) ? [] : $questions;
    }

    public static function questionExist($question, $id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM questions WHERE question = ? AND quizz_id = $id");
        $stmt->execute([$question]);
        $result = $stmt->fetch();
        return empty($result) ? [] : $result;
    }

    public static function updateQuestionNumber($id)
    {
        $pdo = Database::getConnection();
        echo $pdo->exec("UPDATE quizz SET nbquestion = nbquestion + 1 WHERE id = $id");
    }  
    
    public static function getQuestion($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM questions WHERE id = $id")->fetch();
    }

    public static function updateQuestion($data, $id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE questions SET question = ?, reponse = ?, choice = ? WHERE id = $id");
        $stmt->execute([$data['question'], $data['answer'], $data['choice']]);
    }

    public static function deleteQuestion($q)
    {
        $pdo = Database::getConnection();
        $pdo->exec("DELETE FROM questions WHERE id = $q");
    }

    public static function getQuizz($id = '')
    {
        $req = empty($id) ? "SELECT * FROM quizz" : "SELECT * FROM quizz WHERE id = $id";
        $pdo = Database::getConnection();
        $result =  empty($id) ? $pdo->query($req)->fetchAll() : $pdo->query($req)->fetch();
        return empty($result) ? [] : $result;
    }

    public static function updateQuiz($data, $id, $poster ='')
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE quizz SET title = ?, description = ?, level = ?, category_id = ?, poster = ? WHERE id = $id");
        $stmt->execute([$data['title'], $data['description'], $data['level'], $data['category_id'], $poster]);
    }

    public static function submitQuizz($id)
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE quizz SET status = 'submit' WHERE id = $id");
    }

    public static function banCategory($id, $notif)
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE categories SET status = 'refused' WHERE id = $id");
        $stmt = $pdo->prepare("INSERT INTO category_notification (motif, category_id) VALUES (?, ?)");
        $stmt->execute([$notif, $id]);
    }

    public static function allQuizz()
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT
                q.id,
                q.title,
                q.description,
                q.level,
                q.poster,
                q.nbquestion,
                c.title AS category_title,
                u.firstname,
                u.lastname,
                u.profil
            FROM quizz AS q
            JOIN categories AS c
                ON q.category_id = c.id
            JOIN user AS u
                ON q.author_id = u.id
            WHERE c.status != 'refused' AND q.status = 'submit'
        ")->fetchAll();
    }

    public static function updateQuizzStatus($id, $status)
    {
        $pdo = Database::getConnection();
        $pdo->exec("UPDATE quizz SET status = '$status' WHERE id = $id");
    }

    public static function userQuizz($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT
                q.id,
                q.title,
                q.status,
                q.description,
                q.level,
                q.poster,
                q.nbquestion,
                c.title AS category_title,
                u.firstname,
                u.lastname,
                u.profil
            FROM quizz AS q
            JOIN categories AS c
                ON q.category_id = c.id
            JOIN user AS u
                ON q.author_id = u.id
            WHERE u.id = $id
        ")->fetchAll();
    }

    public static function userCategories($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT 
        c.id,
        c.title,
        c.status,
        cn.motif
        FROM categories AS c
        LEFT JOIN category_notification AS cn 
            ON c.id = cn.category_id
        WHERE c.author_id = $id AND c.status != 'published'")->fetchAll();
    }

    public static function loadCategory($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT title FROM categories WHERE id = $id")->fetch();
    }
    public static function editCategory($id, $title, $date)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE categories SET title = ?, date = ?, status = 'unpublished' WHERE id = $id");
        return $stmt->execute([$title, $date]);
    }

    public static function nbquizz()
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT COUNT(*) FROM quizz WHERE status = 'published'")->fetchColumn();
    }

    public static function getCat()
    {
        $pdo = Database::getConnection();
        $cat = $pdo->query("SELECT id, title FROM categories WHERE status = 'published'")->fetchAll();
        return empty($cat) ? [] : $cat;
    }

    public static function getAuthor()
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id, firstname, lastname FROM user")->fetchAll();
    }

    public static function askQuizz($data = [], $id = '')
    {
        $req =  "
            SELECT
                q.id,
                q.title,
                q.status,
                q.description,
                q.level,
                q.poster,
                q.nbquestion,
                c.title AS category_title,
                u.firstname,
                u.lastname,
                u.profil
            FROM quizz AS q
            JOIN categories AS c
                ON q.category_id = c.id
            JOIN user AS u
                ON q.author_id = u.id
            WHERE ";

        if(!empty($data)) {
            for($i = 0; $i <= count($data)-1; $i++)
            {
                foreach($data[$i] as $at => $val) {
                    ($i == 0) ?  $req .= " $at = '$val' " :  $req .= " AND $at = '$val'";
                }
            }
        }
        
        if(!empty($id)) {
            $req .= " q.author_id = $id";
        }

        $off = (($_GET['p'] ?? 1) - 1) * 3; 
        $req .= " LIMIT 3 OFFSET $off";
        $pdo = Database::getConnection();
        return $pdo->query($req)->fetchAll();
    }
    public static function countQuizz($data = [], $id = '')
    {
        $req =  "
            SELECT
               COUNT(*)
            FROM quizz AS q
            JOIN categories AS c
                ON q.category_id = c.id
            JOIN user AS u
                ON q.author_id = u.id
            WHERE ";

        if(!empty($data)) {
            for($i = 0; $i <= count($data)-1; $i++)
            {
                foreach($data[$i] as $at => $val) {
                    ($i == 0) ?  $req .= "$at = '$val' " :  $req .= " AND $at = '$val'";
                }
            }
        }
        
        if(!empty($id)) {
            $req .= "q.author_id = $id";
        }

       
        $pdo = Database::getConnection();
        return $pdo->query($req)->fetchColumn();
    }

    public static function getAnswers($id)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT reponse FROM questions WHERE quizz_id = $id")->fetchAll();
    }

    public static function hasPlayed($quizz, $user)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT COUNT(*) FROM history WHERE quizz_id = $quizz AND user_id = $user")->fetchColumn() > 0;
    }

    public static function loadGame($quizz, $user)
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM history WHERE quizz_id = $quizz AND user_id = $user")->fetch();
    }

    public static function setHasPlayed($quizz, $user, $score, $answer, $percent)
    {
        $pdo = Database::getConnection();
        return $pdo->exec("INSERT INTO history (score, answers, user_id, quizz_id, percent) VALUES ('$score', '$answer', $user, $quizz, $percent)");
    }

    public static function getPlayedQuizz($id, $type = 'short')
    {
        $pdo = Database::getConnection();
        $req = "
        SELECT
            h.score,
            h.percent,
            q.title,
            q.id
        FROM history AS h
        JOIN quizz AS q 
        ON h.quizz_id = q.id
        WHERE h.user_id = $id
        ";

        !($type == 'short') ? null : $req .= " LIMIT 3";
        $data = $pdo->query($req)->fetchAll();
        return empty($data) ? [] : $data;
    }

    public static function getRank($id = '')
    {
        $pdo = Database::getConnection();
        if(empty($id)) {
            $req = "SELECT * FROM user ORDER BY points DESC";
            return $pdo->query($req)->fetchAll();
        } else {
            $req = "SELECT 1 + (
                SELECT COUNT(*) FROM user 
                WHERE points > (SELECT points FROM user WHERE id = $id)
            )";
            return $pdo->query($req)->fetchColumn();

        }
    }
}
?>