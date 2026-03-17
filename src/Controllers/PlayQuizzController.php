<?php

namespace App\Controllers;

use App\Models\Quizz;
use App\Models\User;

class PlayQuizzController {

    public static function showQuizz($id, $errors = [], $oldPost = [])
    {
        if(empty($_SESSION['user'])) {
            header("Location: ". URL_BASE . '/login');
        }
        $quizz = Quizz::quizzInfo($id);
        $questions = Quizz::getQuestions($id);
        $hasPlayed =  Quizz::hasPlayed($id, $_SESSION['user']['id']);
        if($hasPlayed) {
            if(is_numeric($id)) {
                $data = Quizz::loadGame($id, $_SESSION['user']['id']);
                $oldReponse = explode('-', $data['answers']);
                $score = $data['score'];
                $percent = $data['percent'];
                $answer_list = Quizz::getAnswers($id);
                foreach($answer_list as $x => $answer) {
                    if(($answer['reponse'] == $oldReponse[$x])) {
                        $resultat["q$x"] = ['text-success','<i class="bi bi-check-circle-fill me-2"></i>Bonne réponse !🔥'];
                    } else {
                        $resultat["q$x"] = ['text-danger','<i class="bi bi-x-circle-fill me-2"></i>'."Mauvaise réponse. Réponse correct : {$answer['reponse']}"];
                    }
                }
            }
        }
        // print_r($quizz);
        // print_r($questions);

        require VIEW_PATH . '/play/play.php';
    }

    public function correctQuizz($id)
    {
        if(is_numeric($id)) {
            $answer_list = Quizz::getAnswers($id);
            // var_dump($answer_list);
            $errors  = [];
            $good_answer = 0;
            foreach($answer_list as $x => $answer) {
                if(!isset($_POST["q$x"])) {
                    $errors["q$x"] = "Vous n'avez pas repondu a ceci 👆";
                } else {
                    if(($answer['reponse'] == $_POST["q$x"])) {
                        $resultat["q$x"] = 'Bonne réponse !🔥';
                        $good_answer++;
                    } else {
                        $resultat["q$x"] = "Mauvaise réponse. Réponse correct : {$answer['reponse']}";
                    }
                }
            }

            if(!empty($errors)) {
                $oldPost = $_POST;
                $this->showQuizz($id, $errors, $oldPost);
            } else {
                foreach($_POST as $r) {
                    $responses[] = $r;
                }
                $answer = implode('-', $responses);
                $score = $good_answer .'/'.count($answer_list);
                $point = 10 * $good_answer;
                $percent = floor(($good_answer*100) / count($answer_list));
                User::afterQuizz($point, $_SESSION['user']['id']);
                Quizz::setHasPlayed($id, $_SESSION['user']['id'], $score, $answer, $percent);
                header('Location:' . URL_BASE. '/playQuizz/' . $id);
            }
           

        } else {
            header('Location: '. URL_BASE);
        }
        // var_dump($_POST);
    }
}
 ?>