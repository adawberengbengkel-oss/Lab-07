<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\Timestampable;

class Buku
{
    use Timestampable;

    public function __construct(
        private string $judul,
        private bool $tersedia = true
    ) {
        $this->touch();
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function isTersedia(): bool
    {
        return $this->tersedia;
    }

    public function setTersedia(bool $tersedia): void
    {
        $this->tersedia = $tersedia;
        $this->touch();
    }
}
