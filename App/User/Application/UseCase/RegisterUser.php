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
        // 1. check email
        if ($this->repo->findByEmail($dto->email)) {
            throw new ValidationException('Email already exists', [
                'email' => ['Email already exists'],
            ]);
        }

        // 2. hash password
        $hashedPassword = password_hash($dto->password, PASSWORD_BCRYPT);

        // 3. create model (NO DTO RETURN YET)
        $userModel = $this->mapper->toModel($dto, $hashedPassword);

        // 4. insert user
        $this->repo->createUser($userModel);

        // 5. IMPORTANT: fetch fresh user WITH ID
        $createdUser = $this->repo->findByEmail($dto->email);

        // 6. map to response DTO
        return $this->mapper->toResponse($createdUser);
    }
}
?>
