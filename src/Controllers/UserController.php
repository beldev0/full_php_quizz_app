<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\AuthFormValidator;
use App\Services\Uploader;

class UserController {

    public function showSettings($errors = [], $oldPost = [])
    {
        require VIEW_PATH .'/settings/settings.php';
    }

    public function updateInfo()
    {
        $errors = AuthFormValidator::validateUpdateInfo($_POST);
        if(empty($errors)) {
            if(User::updateInfo($_POST, $_SESSION['user']['id'])) {
                $_SESSION['user']['firstname'] = $_POST['firstname'];
                $_SESSION['user']['lastname'] = $_POST['lastname'];
                $_SESSION['user']['email'] = $_POST['email'];
                header('Location: /quizzApp/public/settings');
            }
        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showSettings($errors, $oldPost);
        }
    }

    public function updatePassword()
    {
        $errors = AuthFormValidator::validateUpdatePassword($_POST);
        if(!empty($errors)) {
            $oldPost = $_POST;
            unset($_POST);
            $this->showSettings($errors, $oldPost);
        } else {
           if(User::updatePassword($_POST['password'], $_SESSION['user']['id'])) {
                $this->showSettings();
           }
        }
    }

    public function updateProfil()
    {
        $errors = Uploader::validateImg($_FILES['profil']);
        if(empty($errors)) {
            $res = Uploader::uploadFile($_FILES['profil'], 'profil');
            Uploader::removeOld('profil');
            unset($_SESSION['user']['profil']);
            User::updateProfil($res, $_SESSION['user']['id']);
            $_SESSION['user']['profil'] = $res;
            $this->showSettings();

        } else {
            $oldPost = $_POST;
            unset($_POST);
            $this->showSettings($errors, $oldPost);
        }
    }
}