<?php

declare(strict_types=1);

namespace App\Application\Common\Domain\Model;

use App\Application\Common\Exception\InvalidTourDataException;

final class City
{
    public function __construct(
        private ?int $id,
        private string $name,
    ) {
        if (trim($name) === '') {
            throw new InvalidTourDataException('City name cannot be empty.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
