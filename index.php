<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek PHP');
$anggota = new Anggota('Rabiatul Adawiyah');
$layanan = new Peminjaman();

echo "Buku: {$buku->getJudul()} | createdAt: {$buku->getCreatedAt()}\n";
echo "Anggota: {$anggota->getNama()} | createdAt: {$anggota->getCreatedAt()}\n";
echo $layanan->pinjam($anggota, $buku) . "\n";
