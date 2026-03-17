<?php

namespace App\Services;

use App\Models\Quizz;
use App\Models\User;

class Uploader {

    public static function validateImg(array $img)
    {
        $errors = [];
        $allow_ext = ['jpg', 'png', 'jpeg'];

        $ext = strtolower(pathinfo(basename($img['name']), PATHINFO_EXTENSION));
        if(!in_array($ext, $allow_ext)) {
            $errors['profil'] = "Extension non autorisés";
        }
        if(empty($img['name'])) {
            $errors['profil'] = 'Vous devez ajouter une image';
        }

        if($img['error'] !== 0) {
            $errors['profil'] = 'Erreur lors de l\'upload de fichier';
        }

        if($img['size'] >  1024*1024) {
            $errors['profil'] = "Fichier trop volumineux (> 1 Mo)";
        }

        return $errors;
    }

    public static function uploadFile(array $img, $type)
    {
        $ext = strtolower(pathinfo(basename($img['name']), PATHINFO_EXTENSION));
        $filename = ($type == 'profil') ? uniqid('profil_') . '.' . $ext : uniqid('quizz_') . '.' . $ext;

        $destination = ($type == 'profil') ? UPLOAD . '/uploads/profil/' : UPLOAD . '/uploads/quizz/';
        $destination .= $filename;

       return move_uploaded_file($img['tmp_name'], $destination) ? $filename : false;
       
    }

    public static function removeOld($type, $id = '')
    {
        $user =  User::getByMail($_SESSION['user']['email']);
        $poster = !empty($id) ? Quizz::getQuizz($id)['poster'] : ''; 
        $file = ($type == 'profil') ? UPLOAD .'/uploads/profil/'. $user['profil'] : UPLOAD .'/uploads/quizz/'. $poster;
        if(!is_dir($file) && file_exists($file)) {
            return unlink($file);
        }
    }
}