<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Persistence\Doctrine\Entity;

use App\Application\Common\Domain\Enum\UserRole;
use App\Application\Common\Domain\Model\User;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
class UserEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $email;

    #[ORM\Column(type: 'string', length: 32, enumType: UserRole::class)]
    private UserRole $role = UserRole::USER;

    public function __construct(string $name, string $email, UserRole $role = UserRole::USER)
    {
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function toDomain(): User
    {
        return new User(
            id: $this->id,
            name: $this->name,
            email: $this->email,
            role: $this->role,
        );
    }
}
