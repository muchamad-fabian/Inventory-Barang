<?php

declare(strict_types=1);

namespace App\Domain\Repository;

interface SaleRepositoryInterface
{
    public function create(array $payload): bool;
    public function count(?string $startDate = null, ?string $endDate = null): int;
    public function paginate(int $limit, int $offset, ?string $startDate = null, ?string $endDate = null): array;
    public function findById(int $id): ?array;
    public function update(int $id, array $payload): bool;
    public function delete(int $id): bool;
    public function deleteAll(): bool;
    public function sumRevenue(): int;
    public function allForExport(?string $startDate = null, ?string $endDate = null): array;
    public function dailyRevenue(?string $startDate = null, ?string $endDate = null): array;
}
