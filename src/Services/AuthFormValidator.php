<?php

namespace App\Services;
use App\Helpers\FieldValidation;
use App\Models\User;

class AuthFormValidator {

    public static function validateRegister(array $data)
    {
        $errors = [];
        
        $firstname =  FieldValidation::validateName($data['firstname'], 'firstname');
        !empty($firstname) ? $errors['firstname'] = $firstname : null;
        
        $lastname =  FieldValidation::validateName($data['lastname'], 'lastname');
        !empty($lastname) ? $errors['lastname'] = $lastname : null;

        $email =  FieldValidation::validateEmail($data['email']);
        if(empty($email)) {
            if(User::checkMailExist($email)) {
                $errors['email'] = 'Email déjà existant';
             }
            
        }

        $password = FieldValidation::validatePassword($data['password'], 8, 15);
        !empty($password) ? $errors['password'] = $password : null;
        
        if(!empty($password)) {
            $errors['cpassword'] = "Mot de passe invalide";
        } else {
            if($data['cpassword'] !== $data['password']) {
                $errors['cpassword'] = 'Mot de passe de confirmation erroné';
            }
        }

        return $errors;
    }

    public static function validateLogin($data)
    {
        $errors = [];
        $email =  FieldValidation::validateEmail($data['email']);
        if(empty($email)) {
            $user = User::getByMail($data['email']);
            if(empty($user)) {
                $errors['email'] = 'Email non valide';
            } else {
                if(!password_verify($data['password'], $user['mdp'])) {
                    $errors['password'] = 'Mot de passe incorrect';
                }
            }
            
        }
        return $errors;
    }

    public static function validateUpdateInfo($data)
    {
        $errors = [];

        $firstname =  FieldValidation::validateName($data['firstname'], 'firstname');
        !empty($firstname) ? $errors['firstname'] = $firstname : null;
        
        $lastname =  FieldValidation::validateName($data['lastname'], 'lastname');
        !empty($lastname) ? $errors['lastname'] = $lastname : null;

        $email =  FieldValidation::validateEmail($data['email']);
        if(empty($email)) {
            if(User::checkMailExist($email)) {
                $user = User::getByMail($email);
                if($user['id'] !== $_SESSION['user']['id']) {
                    $errors['email'] = 'Email déjà utilisé';
                }
            }
            
        } else {
            $errors['email'] = $email;
        }
        return $errors;
    }

    public static function validateUpdatePassword($data)
    {
        $errors = [];
        $user = User::getByMail($_SESSION['user']['email']);
        if(password_verify($data['activepassword'], $user['mdp'])) {
            $password = FieldValidation::validatePassword($data['password'], 8, 15);
            !empty($password) ? $errors['password'] = $password : null;
        
            if(!empty($password)) {
                $errors['cpassword'] = "Mot de passe invalide";
            } else {
                if($data['cpassword'] !== $data['password']) {
                    $errors['cpassword'] = 'Mot de passe de confirmation erroné';
                }
            }
        } else {
            $errors['activepassword'] = "Mot de passe incorrect";
        }

        return $errors;
    }
}