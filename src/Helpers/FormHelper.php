<?php

namespace App\Helpers;

class FormHelper {

    public static function errorClass(string $field, array $oldPost, array $errors)
    {
        $class ='';
        if(!empty($errors[$field])) {
            $class = 'is-invalid';
        } else {
            if(!empty($oldPost['field'])) {
                $class = 'is-valid';
            }
        } 

        return $class;
    }
}