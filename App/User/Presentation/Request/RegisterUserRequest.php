<?php
namespace App\User\Presentation\Request;
use App\User\Application\DTO\Request\UserRegisterDTO;
use App\User\Presentation\Request\FormRequest;

class RegisterUserRequest extends FormRequest
{
    public function rules(): array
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

    public function toDTO(array $data): UserRegisterDTO
    {
        return new UserRegisterDTO(
            $data['username'],
            $data['email'],
            $data['password'],
        );
    }
}
?>
