<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use RuntimeException;

class Peminjaman
{
    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        if (!$buku->isTersedia()) {
            throw new RuntimeException("Buku '{$buku->getJudul()}' sedang dipinjam.");
        }

        $buku->setTersedia(false);

        return "Anggota '{$anggota->getNama()}' meminjam buku '{$buku->getJudul()}' (Diperbarui: {$buku->getCreatedAt()}).";
    }
}
