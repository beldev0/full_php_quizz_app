<?php
namespace App\Controllers;

use App\Models\Quizz;
use App\Models\User;

class DashbordController {

    public function home()
    {
        define('PER_PAGE', 3);
        $nbquizz = Quizz::countQuizz([], $_SESSION['user']['id']);
        $nbpage = ceil($nbquizz / PER_PAGE);
        $page = $_GET['p'] ?? 1;
        $quizz = Quizz::askQuizz([], $_SESSION['user']['id']);
        $categories = Quizz::userCategories($_SESSION['user']['id']);
        $stats = User::topStats($_SESSION['user']['id']);
        $playedQuizz = Quizz::getPlayedQuizz($_SESSION['user']['id']);
        $rank = Quizz::getRank($_SESSION['user']['id']);
        require VIEW_PATH . '/dashbord/home.php';
    }

    public function viewQuizz($id)
    {
        $quizz = Quizz::quizzInfo($id);
        $questions = Quizz::getQuestions($id);
        require VIEW_PATH . '/quizz/submit.php';
    }

    public function showHistory()
    {
        $playedQuizz = Quizz::getPlayedQuizz($_SESSION['user']['id']);
        require VIEW_PATH . '/dashbord/history.php';
    }

}
?>