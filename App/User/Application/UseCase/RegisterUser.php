<?php
namespace App\User\Application\UseCase;

use App\User\Domain\Repository\UserInterface;
use App\User\Domain\ValueObject\Email;
use App\User\Application\DTO\Request\UserRegisterDTO;
use App\User\Application\DTO\Response\UserResponseDTO;
use App\Shared\Infrastructure\Exceptions\ValidationException;
use App\User\Infrastructure\Mapper\UserMapper;

class RegisterUser
{
    public function __construct(
        private UserInterface $repo,
        private UserMapper $mapper,
    ) {}

    public function execute(UserRegisterDTO $dto): UserResponseDTO
    {
        if ($this->repo->findByEmail($dto->email)) {
            throw new ValidationException('Email already exists', [
                'email' => ['Email already exists'],
            ]);
        }

        $email = new Email($dto->email);

        $hashedPassword = password_hash($dto->password, PASSWORD_BCRYPT);

        $user = $this->mapper->toModel($dto, $hashedPassword);

        $this->repo->createUser($user);

        return $this->mapper->toResponse($user);
    }
}
?>
