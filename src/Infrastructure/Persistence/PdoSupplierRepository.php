<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Repository\SupplierRepositoryInterface;
use PDO;

final class PdoSupplierRepository implements SupplierRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(array $payload): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO supplier (nama, telepon, alamat) VALUES (:nama, :telepon, :alamat)');
        return $stmt->execute([
            'nama' => $payload['nama'],
            'telepon' => $payload['telepon'],
            'alamat' => $payload['alamat'],
        ]);
    }

    public function count(): int
    {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS total FROM supplier');
        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public function paginate(int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM supplier ORDER BY id DESC LIMIT :offset, :limit');
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM supplier WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function update(int $id, array $payload): bool
    {
        $stmt = $this->pdo->prepare('UPDATE supplier SET nama = :nama, telepon = :telepon, alamat = :alamat WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'nama' => $payload['nama'],
            'telepon' => $payload['telepon'],
            'alamat' => $payload['alamat'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM supplier WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
