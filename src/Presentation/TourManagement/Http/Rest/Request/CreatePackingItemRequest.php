<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreatePackingItemRequest
{
    public function __construct(
        #[Assert\Choice(choices: ['clothing', 'footwear', 'equipment', 'documents', 'personal'])]
        public string $category,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $title,
        #[Assert\Choice(choices: ['required', 'included', 'seasonal'])]
        public string $status,
        #[Assert\Length(max: 500)]
        public ?string $seasonNote = null,
    ) {
    }
}
