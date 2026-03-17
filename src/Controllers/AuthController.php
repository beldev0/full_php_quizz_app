<?php

namespace App\Controllers;
use App\Models\User;
use App\Services\AuthFormValidator;

class AuthController {

    public function showRegisterForm($oldPost = [], $errors = [])
    {
        $haveAdmin = User::haveAdmin(); // utilisé pour varier le layout
        require VIEW_PATH . '/auth/register.php';
    }

    public function register()
    {
       $errors = AuthFormValidator::validateRegister($_POST);
       if(empty($errors)) {
            $role = User::haveAdmin() ? 'simple' : 'admin';
            $_SESSION['user'] = $_POST;
            $_SESSION['user']['role'] = $role;
            $_SESSION['user']['id'] = User::saveUser($_POST, $role);

            header('Location: /quizzapp/public');
       } else {
            $oldPost = $_POST;
            $this->showRegisterForm($oldPost, $errors);
       }
    }

    public function showLoginForm($oldPost = [], $errors = [])
    {
        require VIEW_PATH . '/auth/login.php';

    }

    public function login()
    {
        $errors = AuthFormValidator::validateLogin($_POST);
        if(empty($errors)) {
            $user = User::getByMail($_POST['email']);
            $_SESSION['user'] = $user;
            header('Location: /quizzapp/public');
        } else {
            $oldPost = $_POST;
            $this->showLoginForm($oldPost, $errors);
        }
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: /quizzapp/public');
    }
}