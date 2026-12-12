<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\Timestampable;

class Anggota
{
    use Timestampable;

    public function __construct(
        private string $nama
    ) {
        $this->touch();
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
