<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Domain\Repository\AdminRepositoryInterface;
use App\Domain\Repository\ModalRepositoryInterface;
use App\Domain\Repository\ProductRepositoryInterface;
use App\Domain\Repository\ProfileRepositoryInterface;
use App\Domain\Repository\SaleRepositoryInterface;
use App\Domain\Repository\SupplierRepositoryInterface;

final class AdminRepositoryStub implements AdminRepositoryInterface
{
    public ?array $user = null;
    public ?array $firstUser = null;
    public ?array $findByIdUser = null;
    public bool $updatePasswordResult = true;
    public array $lastCredentials = [];
    public array $lastUpdatePassword = [];

    public function findByCredentials(string $username, string $passwordMd5): ?array
    {
        $this->lastCredentials = ['username' => $username, 'passwordMd5' => $passwordMd5];
        return $this->user;
    }

    public function first(): ?array
    {
        return $this->firstUser;
    }

    public function findById(int $id): ?array
    {
        return $this->findByIdUser;
    }

    public function updatePassword(string $username, string $newPasswordMd5): bool
    {
        $this->lastUpdatePassword = ['username' => $username, 'passwordMd5' => $newPasswordMd5];
        return $this->updatePasswordResult;
    }
}

final class ProductRepositoryStub implements ProductRepositoryInterface
{
    public ?array $product = null;
    public bool $createResult = true;
    public bool $updateResult = true;
    public bool $existsDuplicateResult = false;
    public int $countResult = 0;
    public int $sumQtyResult = 0;
    public array $lastCreatePayload = [];
    public array $lastUpdatePayload = [];

    public function existsDuplicate(string $name, string $type, string $supplier): bool
    {
        return $this->existsDuplicateResult;
    }

    public function create(array $payload): bool
    {
        $this->lastCreatePayload = $payload;
        return $this->createResult;
    }

    public function count(?string $search = null, ?string $type = null): int
    {
        return $this->countResult;
    }

    public function sumQty(): int
    {
        return $this->sumQtyResult;
    }

    public function paginate(int $limit, int $offset, ?string $search = null, ?string $type = null): array
    {
        return [];
    }

    public function findById(int $id): ?array
    {
        return $this->product;
    }

    public function findByName(string $name): ?array
    {
        return $this->product;
    }

    public function update(int $id, array $payload): bool
    {
        $this->lastUpdatePayload = $payload;
        return $this->updateResult;
    }

    public function delete(int $id): bool
    {
        return true;
    }

    public function deleteAllWithModal(): bool
    {
        return true;
    }
}

final class SaleRepositoryStub implements SaleRepositoryInterface
{
    public bool $createResult = true;
    public bool $updateResult = true;
    public int $sumRevenueReturn = 0;
    public array $dailyRevenueRows = [];
    public array $lastCreatePayload = [];
    public array $lastUpdatePayload = [];

    public function create(array $payload): bool
    {
        $this->lastCreatePayload = $payload;
        return $this->createResult;
    }

    public function count(?string $startDate = null, ?string $endDate = null): int
    {
        return 0;
    }

    public function paginate(int $limit, int $offset, ?string $startDate = null, ?string $endDate = null): array
    {
        return [];
    }

    public function findById(int $id): ?array
    {
        return null;
    }

    public function update(int $id, array $payload): bool
    {
        $this->lastUpdatePayload = $payload;
        return $this->updateResult;
    }

    public function delete(int $id): bool
    {
        return true;
    }

    public function deleteAll(): bool
    {
        return true;
    }

    public function sumRevenue(): int
    {
        return $this->sumRevenueReturn;
    }

    public function allForExport(?string $startDate = null, ?string $endDate = null): array
    {
        return [];
    }

    public function dailyRevenue(?string $startDate = null, ?string $endDate = null): array
    {
        return $this->dailyRevenueRows;
    }
}

final class ModalRepositoryStub implements ModalRepositoryInterface
{
    public int $sumReturn = 0;
    public ?int $lastCreatedAmount = null;
    public bool $createResult = true;

    public function create(int $amount): bool
    {
        $this->lastCreatedAmount = $amount;
        return $this->createResult;
    }

    public function sum(): int
    {
        return $this->sumReturn;
    }
}

final class ProfileRepositoryStub implements ProfileRepositoryInterface
{
    public ?array $firstProfile = null;

    public function first(): ?array
    {
        return $this->firstProfile;
    }

    public function findById(int $id): ?array
    {
        return $this->firstProfile;
    }

    public function update(int $id, string $name, string $photo): bool
    {
        return true;
    }
}

final class SupplierRepositoryStub implements SupplierRepositoryInterface
{
    public bool $createResult = true;
    public bool $updateResult = true;
    public int $countResult = 0;
    public array $paginateResult = [];
    public ?array $supplier = null;
    public array $lastCreatePayload = [];
    public array $lastUpdatePayload = [];

    public function create(array $payload): bool
    {
        $this->lastCreatePayload = $payload;
        return $this->createResult;
    }

    public function count(): int
    {
        return $this->countResult;
    }

    public function paginate(int $limit, int $offset): array
    {
        return $this->paginateResult;
    }

    public function findById(int $id): ?array
    {
        return $this->supplier;
    }

    public function update(int $id, array $payload): bool
    {
        $this->lastUpdatePayload = $payload;
        return $this->updateResult;
    }

    public function delete(int $id): bool
    {
        return true;
    }
}
