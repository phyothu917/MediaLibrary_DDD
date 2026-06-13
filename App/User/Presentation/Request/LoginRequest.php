<?php
namespace App\User\Presentation\Request;
use App\User\Application\DTO\Request\UserLoginDTO;
use App\User\Presentation\Request\FormRequest;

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
