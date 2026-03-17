<?php

namespace App\Controllers;

use App\Helpers\FieldValidation;
use App\Models\Notification;
use App\Models\Quizz;

class AdminController {
    
    public function showHome()
    {
        $categories = Quizz::getCategories("a");
        $data[] = ['q.status' => 'submit'];
        $quizz =  Quizz::askQuizz($data);
        $nbquizz = Quizz::countQuizz($data);
        $nbpage = ceil($nbquizz / 3);
        $page = $_GET['p'] ?? 1;
        require VIEW_PATH . '/admin/home.php';
    }

    public function okCategory()
    {
        var_dump($_POST);
        if(!empty($_POST)){
            foreach($_POST['vcategories'] as $id) {
                Quizz::updateCategoryStatus($id, 'published');
            }
        }
        header('Location: '. URL_BASE .'/admin');
    }

    public function showReasonForm($id, $oldPost = [], $errors = [])
    {
       require VIEW_PATH . '/admin/addReason.php';
    }

    public function addReason($id)
    {
        $errors = [];
        $motif = FieldValidation::validateText($_POST['motif'], 8, 255, 'Motif');
        !empty($motif) ? $errors['motif'] = $motif : null;
        var_dump($errors);
        if(empty($errors)) {
            Quizz::banCategory($id, $_POST['motif']);
            header('Location: ' . URL_BASE . '/admin'); 
        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showReasonForm($id, $oldPost, $errors);
        }
    }

    public function showvalidateQuizz($id, $oldPost = [], $errors = [])
    {
        $quizz = Quizz::quizzInfo($id);
        $questions = Quizz::getQuestions($id);
        require VIEW_PATH . '/quizz/submit.php';
    }

    public function banQuizz($id)
    {
        $motif = FieldValidation::validateText($_POST['motif'], 8, 255, 'Motif');
        !empty($motif) ?  $errors['motif'] = $motif : null;
        if(empty($errors['motif'])) {
            Quizz::updateQuizzStatus($id, 'refused');
            Notification::addNotification($id, $_POST["motif"]);
            header('Location: '  . URL_BASE . '/admin');
        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showvalidateQuizz($id, $oldPost, $errors);
        }
    }

    public function okQuizz($id)
    {
        Quizz::updateQuizzStatus($id, 'published');
        header('Location: ' . URL_BASE . '/admin');

    }
}
?>