<?php
namespace App\Request;
use App\DTO\Request\UserLoginDTO;

class LoginRequest extends FormRequest
{
    public function rules(): array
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

    public function toDTO(array $data): UserLoginDTO
    {
        return new UserLoginDTO($data['email'], $data['password']);
    }
}
?>
