<?php

namespace App\Model;

class User
{
    public static function rules(): array
    {
        return [
            'username' => [
                'required' => true,
                'min' => 3,
                'max' => 50,
            ],

            'email' => [
                'required' => true,
                'email' => true,
                'max' => 100,
            ],

            'password' => [
                'required' => true,
                'min' => 8,
                'strong' => true,
            ],

            'confirm_password' => [
                'required' => true,
                'match' => 'password',
            ],
        ];
    }

    public static function loginRules(): array
    {
        return [
            'email' => [
                'required' => true,
                'email' => true,
            ],

            'password' => [
                'required' => true,
                'min' => 6,
            ],
        ];
    }
}
?>
