<?php

namespace App\Controllers;

use App\Helpers\FieldValidation;
use App\Models\Notification;
use App\Models\Quizz;
use App\Services\QuizzFormValidator;
use App\Services\Uploader;

class QuizzController {

    public function showHome($id = '', array $oldPost = [], array $errors = [], $c ='')
    {
        $categories =  Quizz::getCategories();
        
        $vcategories = array_filter($categories, function($e) {
            return $e['status'] == 'published';
        });

        $uvcategories = array_filter($categories, function($e) {
            return $e['status'] == 'unpublished' || $e['status'] == 'refused';
        });

        require VIEW_PATH . '/quizz/home.php';
      
    }

    public function loadQuizz($id)
    {
        $oldPost = Quizz::getQuizz($id);
        var_dump($oldPost);
        $this->showHome($id,$oldPost, []);
    }
    public function addCategory()
    {
        // var_dump($_POST);
        $errors['cname'] = FieldValidation::validateText($_POST['cname'], 4, 18, 'Categorie');

        if(empty($errors['cname'])) {
            if(Quizz::categoryExist($_POST['cname'])) {
                $errors['cname'] = "Catégorie déjà existante";
            }
        }
        
        if(empty($errors['cname'])) {
            $statut = ($_SESSION['user']['role'] == 'admin') ? 'published': 'unpublished';
            if(Quizz::addCategory($_POST['cname'], $_SESSION['user']['id'], $statut, date('d-m-Y'))) {
                header('Location: '. URL_BASE . '/createQuizz');
            }
        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showHome('', $oldPost, $errors);

        }
    }

    public function loadCategory($id)
    {
        $oldPost['cname'] = Quizz::loadCategory($id)['title'];
        var_dump($oldPost);
        $this->showHome('', $oldPost, [], $id); 
    }

    public function editCategory($id)
    {
        $errors['cname'] = FieldValidation::validateText($_POST['cname'], 4, 18, 'Categorie');

        if(empty($errors['cname'])) {
            if(Quizz::categoryExist($_POST['cname'])) {
                $errors['cname'] = "Catégorie déjà existante";
            }
        }
        
        if(empty($errors['cname'])) {
            $statut = 'unpublished';
            if(Quizz::editCategory($id, $_POST['cname'], date('d-m-Y'))) {
                if(Notification::haveNotification($id, 'cat')) {
                    Notification::deleteNotification($id, 'cat');
                } 
                
                header('Location: '. URL_BASE . '/createQuizz');
            }   
        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showHome('', $oldPost, $errors, $id);

        }
    }
    public function newQuizz()
    {
        $errors = QuizzFormValidator::validateNewQuizz($_POST);
        if(!empty($errors)) {
            $oldPost = $_POST;
            unset($_POST);
            $this->showHome('',$oldPost, $errors);
        } else {
            $statut = 'unpublished';
            if(!empty($_FILES['poster']['name'])) {
                $poster = Uploader::uploadFile($_FILES['poster'], 'quizz');
            } else {
                $poster = '';
            }
            $id = Quizz::addQuizz($_SESSION['user']['id'], $_POST, $statut, $poster);
            header('Location: '. URL_BASE . '/createQuizz/'. $id);
        }
    }

    public function editQuizz($id)
    {
        // var_dump($_POST);
        $errors = QuizzFormValidator::validateNewQuizz($_POST);
        if(!empty($errors)) {
            $oldPost = $_POST;
            var_dump($oldPost);
            unset($_POST);
            $this->showHome($id,$oldPost, $errors);
        } else {
            if(!empty($_FILES['poster']['name'])) {
                Uploader::removeOld('quizz', $id);
                $poster = Uploader::uploadFile($_FILES['poster'], 'quizz');
            } else {
                $poster = '';
            }
            Quizz::updateQuiz($_POST, $id, $poster);
            header('Location: '. URL_BASE . '/createQuizz/'. $id);
        }
    }

    public function showFill($id, $q = '', $oldPost = [], $errors = [])
    {
        $quizz = Quizz::quizzInfo($id);
        $questions = Quizz::getQuestions($id);
        $notification = Notification::getNotification($id, 'quizz');
        ($quizz['status'] == 'published' || $quizz['status'] == 'submit') ? require VIEW_PATH .'/quizz/submit.php' :  require VIEW_PATH . '/quizz/fill.php';
    }

    public function addQuestion($id)
    {
        $errors = QuizzFormValidator::validateQuestion($_POST, $id);
        var_dump($errors);
        if(empty($errors)) {
           if(Quizz::addQuestion($id,$_POST)) {
                Quizz::updateQuestionNumber($id);
                header('Location: '. URL_BASE . '/createQuizz/' . $id);
           }
        } else {
            $oldPost = $_POST;
            // var_dump($oldPost);
            $this->showFill($id, '', $oldPost, $errors);
        }
    }

    public function loadQuestion($id, $q)
    {
        $oldPost = Quizz::getQuestion($q);
        $this->showFill($id,$q, $oldPost);
    }

    public function editQuestion($id, $q)
    {
        $errors = QuizzFormValidator::validateQuestion($_POST,$id);
        if(!empty($errors)) {
            $oldPost = $_POST;
            unset($_POST);
            $this->showFill($id,$q,$oldPost, $errors);
        } else {
            Quizz::updateQuestion($_POST, $q);
            header('Location: '. URL_BASE. '/createQuizz/'. $id);
        }
    }

    public function deleteQuestion($id, $q)
    {
        Quizz::deleteQuestion($q);
        header('Location: '. URL_BASE. '/createQuizz/'. $id);
    }

    public function submitHome()
    {
        require VIEW_PATH . '/quizz/';
    }

    public function submitQuizz($id)
    {
        Quizz::submitQuizz($id);
        if(Notification::haveNotification($id, 'quizz')) {
            Notification::deleteNotification($id, 'quizz');
        }
        $this->showFill($id, '', [], []);
    }
   
}