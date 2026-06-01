<?php
namespace App\User\Application\UseCase;

use App\User\Domain\Repository\UserInterface;
use App\User\Application\DTO\Request\UserLoginDTO;
use App\User\Application\DTO\Response\UserResponseDTO;
use App\Shared\Infrastructure\Exceptions\AuthenticationException;
use App\User\Infrastructure\Mapper\UserMapper;

class LoginUser
{
    public function __construct(
        private UserInterface $repo,
        private UserMapper $mapper,
    ) {}

    public function execute(UserLoginDTO $dto): UserResponseDTO
    {
        $user = $this->repo->findByEmail($dto->email);

        if (!$user) {
            throw new AuthenticationException('Invalid email or password');
        }

        if (!$user->verifyPassword($dto->password)) {
            throw new AuthenticationException('Invalid email or password');
        }

        return $this->mapper->toResponse($user);
    }
}
?>
