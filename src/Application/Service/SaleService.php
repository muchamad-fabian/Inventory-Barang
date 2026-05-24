<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Repository\ProductRepositoryInterface;
use App\Domain\Repository\SaleRepositoryInterface;
use PDO;

final class SaleService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private SaleRepositoryInterface $saleRepository,
        private PDO $pdo
    ) {
    }

    public function create(array $payload): string
    {
        $date = (string) ($payload['tanggal'] ?? '');
        $productName = trim((string) ($payload['jenis'] ?? ''));
        $qty = (int) ($payload['jumlah'] ?? 0);

        if ($date === '' || $productName === '' || $qty <= 0) {
            return 'Memasukan Penjualan Gagal';
        }

        $product = $this->productRepository->findByName($productName);
        if ($product === null) {
            return 'Memasukan Penjualan Gagal';
        }

        $stock = (int) $product['JumlahB'];
        $left = $stock - $qty;

        $totalPrice = ((int) $product['hargaJ']) * $qty;

        try {
            $this->pdo->beginTransaction();
            $okSale = $this->saleRepository->create([
                'tanggal' => $date,
                'namabarang' => $productName,
                'hargaU' => $totalPrice,
                'JumlahB' => $qty,
            ]);

            $okProduct = $this->productRepository->update((int) $product['id'], [
                'nama' => $product['nama'],
                'jenis' => $product['jenis'],
                'suplier' => $product['suplier'],
                'hargaU' => (int) $product['hargaU'],
                'hargaJ' => (int) $product['hargaJ'],
                'JumlahB' => $left,
            ]);

            if (!$okSale || !$okProduct) {
                throw new \RuntimeException('transaction failed');
            }

            $this->pdo->commit();
            return 'Memasukan Penjualan Berhasil';
        } catch (\Throwable $throwable) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return 'Memasukan Penjualan Gagal';
        }
    }

    public function update(int $id, array $payload): bool
    {
        $productName = trim((string) ($payload['jenis'] ?? ''));
        $qty = (int) ($payload['jumlah'] ?? 0);
        $date = (string) ($payload['tanggal'] ?? '');

        if ($id <= 0 || $productName === '' || $qty <= 0 || $date === '') {
            return false;
        }

        $product = $this->productRepository->findByName($productName);
        if ($product === null) {
            return false;
        }

        $total = ((int) $product['hargaJ']) * $qty;

        $currentStock = (int) $product['JumlahB'];
        $left = $currentStock - $qty;
        $this->productRepository->update((int) $product['id'], [
            'nama' => $product['nama'],
            'jenis' => $product['jenis'],
            'suplier' => $product['suplier'],
            'hargaU' => (int) $product['hargaU'],
            'hargaJ' => (int) $product['hargaJ'],
            'JumlahB' => $left,
        ]);

        return $this->saleRepository->update($id, [
            'tanggal' => $date,
            'namabarang' => $productName,
            'hargaU' => $total,
            'JumlahB' => $qty,
        ]);
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $sale = $this->saleRepository->findById($id);
        if ($sale === null) {
            return false;
        }

        $product = $this->productRepository->findByName((string) $sale['namabarang']);
        if ($product === null) {
            return false;
        }

        $restored = (int) $product['JumlahB'] + (int) $sale['JumlahB'];

        try {
            $this->pdo->beginTransaction();

            $okProduct = $this->productRepository->update((int) $product['id'], [
                'nama' => $product['nama'],
                'jenis' => $product['jenis'],
                'suplier' => $product['suplier'],
                'hargaU' => (int) $product['hargaU'],
                'hargaJ' => (int) $product['hargaJ'],
                'JumlahB' => $restored,
            ]);

            $okSale = $this->saleRepository->delete($id);

            if (!$okProduct || !$okSale) {
                throw new \RuntimeException('transaction failed');
            }

            $this->pdo->commit();
            return true;
        } catch (\Throwable $throwable) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }
}
