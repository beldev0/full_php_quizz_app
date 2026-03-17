<?php
namespace App\Services;

use App\Helpers\FieldValidation;
use App\Models\Quizz;

class QuizzFormValidator {

    public static function validateNewQuizz($data)
    {
        $errors  = [];
        $title = FieldValidation::validateText($data['title'], 8, 90, 'Nom de quizz');
        !empty($title) ? $errors['title'] = $title : null;

        $desc = FieldValidation::validateText($data['description'], 8, 120, 'Description');
        !empty($desc) ? $errors['description'] = $desc : null;

        if(!isset($_POST['category_id'])) {
            $errors['category'] = "Vous devez ajouter une categorie";
        }
        if(!empty($_FILES['poster']['name'])) {
            $poster = Uploader::validateImg($_FILES['poster']);
            !empty($poster) ? $errors['poster'] = $poster['profil'] : null;
        }
        return $errors;
    }

    public static function validateQuestion($data, $id)
    {
        $errors = [];
        $question = FieldValidation::validateText($data['question'], 12, 50, 'Question');
        !empty($question) ? $errors['question'] = $question : null;

        $Existquestion = Quizz::questionExist($data['question'], $id);
        if(!empty($Existquestion)) {
            if((!empty($data['q']) && $Existquestion['id'] != $data['q']) || empty($data['q'])) {
                $errors['question'] = 'Question déjà existante';
            }
        }

        $reponse = FieldValidation::validateText($data['answer'], 1, 30, 'Réponse');
        !empty($reponse) ? $errors['answer'] = $reponse : null;

        $choice =  preg_split('/\r\n|\n|\r/', $data['choice']);
        // var_dump($choice);
        
        foreach($choice as $c) {
            $ch = FieldValidation::validateText($c, 1, 30, 'Choix');
            if(!empty($ch)) {
                $errors['choice'] = 'Liste de choix invaide';
                break;
            }
        }

        if(empty($errors['choice'])) {
            (count($choice) < 3) ? $errors['choice'] = '3 choix minimum attendus' : null;
        }
        if(empty($errors['choice'])) {
            $doublon = array_filter(array_count_values($choice), function ($e) {
                return $e > 1;
            });
            count($doublon) > 0 ? $errors['choice'] = 'Pas de duplication possible' : null;
        }
        
        if(!in_array($data['answer'], $choice)) {
            $errors['answer'] = 'Cette réponse n\'est pas dans la liste de choix';
        }

        return $errors;
    }
}

?>