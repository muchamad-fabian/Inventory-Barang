<?php

declare(strict_types=1);

namespace Tests\Support;

use PDO;

final class SqliteSchema
{
    public static function create(PDO $pdo): void
    {
        $pdo->exec('CREATE TABLE admin (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL, password TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE about (id INTEGER PRIMARY KEY AUTOINCREMENT, foto TEXT NOT NULL, nama TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE masuk (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT NOT NULL, jenis TEXT NOT NULL, suplier TEXT NOT NULL, hargaU TEXT NOT NULL, hargaJ TEXT NOT NULL, JumlahB TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE keluar (id INTEGER PRIMARY KEY AUTOINCREMENT, tanggal TEXT NOT NULL, namabarang TEXT NOT NULL, hargaU TEXT NOT NULL, JumlahB TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE modal (id INTEGER PRIMARY KEY AUTOINCREMENT, jumlah_modal TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE supplier (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT NOT NULL, telepon TEXT NOT NULL, alamat TEXT NOT NULL)');
    }
}
