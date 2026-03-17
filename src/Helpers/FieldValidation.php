<?php

namespace App\Helpers;

class FieldValidation { 
    public static function validateName(string $name, string $field)
    {
        $error = '';
        if(strlen(trim($name)) < 3) {
            $error = 'Le ' . $field . ' est trop court';
        }

        if(strlen(trim($name)) > 12) {
            $error = 'Le ' . $field . ' est trop long';
        }
        if(trim($name) == '') {
            $error = "$field doit être rempli";
        }

        return $error;
    }

    public static function validateEmail($email)
    {
        $error = '';
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Email invalide';
        }
        return $error;
    }

    public static function validatePassword($password, $min, $max)
    {
        $error = '';
        if(strlen(trim($password))  < $min) {
            $error = 'Mot de passe trop court';
        } 

         if(strlen(trim($password)) > $max) {
            $error = 'Mot de passe trop long';
        }

        if(trim($password) == '') {
            $error = "Le mot de passe doit être rempli";
        }

        return $error;
    }

    public static function validateText(string $text, int $min, int $max, string $field)
    {
        $error = '';
         if(strlen(trim($text))  < $min) {
            $error =  $field .' trop court';
        } 

         if(strlen(trim($text)) > $max) {
            $error = $field . ' trop long';
        } 

        if(trim($text) == '') {
            $error = "$field doit être rempli";
        }

        return $error;
    }
}