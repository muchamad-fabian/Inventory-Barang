<?php

declare(strict_types=1);

namespace App\Domain\Repository;

interface SupplierRepositoryInterface
{
    public function create(array $payload): bool;
    public function count(): int;
    public function paginate(int $limit, int $offset): array;
    public function findById(int $id): ?array;
    public function update(int $id, array $payload): bool;
    public function delete(int $id): bool;
}
