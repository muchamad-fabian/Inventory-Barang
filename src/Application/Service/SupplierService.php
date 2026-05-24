<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Repository\SupplierRepositoryInterface;

final class SupplierService
{
    public function __construct(private SupplierRepositoryInterface $supplierRepository)
    {
    }

    public function create(array $payload): string
    {
        $name = trim((string) ($payload['nama'] ?? ''));
        $phone = trim((string) ($payload['telepon'] ?? ''));
        $address = trim((string) ($payload['alamat'] ?? ''));

        if ($name === '' || $phone === '' || $address === '') {
            return 'Data tidak valid.';
        }

        $ok = $this->supplierRepository->create([
            'nama' => $name,
            'telepon' => $phone,
            'alamat' => $address,
        ]);

        return $ok ? 'Menambahkan Suplier Sukses' : 'Menambahkan Suplier Gagal';
    }

    public function update(int $id, array $payload): bool
    {
        $name = trim((string) ($payload['nama'] ?? ''));
        $phone = trim((string) ($payload['telepon'] ?? ''));
        $address = trim((string) ($payload['alamat'] ?? ''));

        if ($id <= 0 || $name === '' || $phone === '' || $address === '') {
            return false;
        }

        return $this->supplierRepository->update($id, [
            'nama' => $name,
            'telepon' => $phone,
            'alamat' => $address,
        ]);
    }
}
