<?php

declare(strict_types=1);

namespace App\Concerns;

use DateTimeImmutable;

trait Timestampable
{
    private ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = (new DateTimeImmutable())->format('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}
