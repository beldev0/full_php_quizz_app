<?php

namespace App\Controllers;

use App\Models\Quizz;

class HomeController {

    public function goHome()
    {
        // http_response_code(300);
        header('Location: /quizzapp/public/home');

    }
    public function showHome()
    {
        define('PER_PAGE', 3);
        $categories = Quizz::getCat();
        $authors =  Quizz::getAuthor();

        $data[] = ['q.status' => 'published'];

        if(isset($_GET['level'])) {
            $level = $_GET['level'];
            if(in_array($level, ['Facile', 'Moyen', 'Difficile'])) {
                $data[] = ['q.level' => $level];
            }
        }

        if(isset($_GET['category'])) {
            $category = $_GET['category'];
           if(is_numeric($category)) {
                $data[] = ['q.category_id' => $category];
           }
        }

        if(isset($_GET['author'])) {
            $author = $_GET['author'];
           if(is_numeric($author)) {
                $data[] = ['q.author_id' => $author];
           }
        }
        $page = $_GET['p'] ?? 1;

        $nb_quizz = Quizz::countQuizz($data);
        $quizz = Quizz::askQuizz($data);
        $nb_page = ceil($nb_quizz / PER_PAGE);

        require VIEW_PATH . '/home/index.php';

    }
}

?>