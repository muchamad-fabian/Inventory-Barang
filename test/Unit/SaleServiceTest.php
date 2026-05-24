<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\SaleService;
use PDO;
use PHPUnit\Framework\TestCase;
use Tests\Support\ProductRepositoryStub;
use Tests\Support\SaleRepositoryStub;

final class SaleServiceTest extends TestCase
{
    public function testCreateRejectsEmptyPayload(): void
    {
        $productRepo = new ProductRepositoryStub();
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $result = $service->create([]);

        $this->assertSame('Memasukan Penjualan Gagal', $result);
    }

    public function testCreateRejectsUnknownProduct(): void
    {
        $productRepo = new ProductRepositoryStub();
        $productRepo->product = null;
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $result = $service->create([
            'tanggal' => '2026-05-01',
            'jenis' => 'Produk Tidak Ada',
            'jumlah' => 1,
        ]);

        $this->assertSame('Memasukan Penjualan Gagal', $result);
    }

    public function testCreateReturnsSuccessWhenReposSucceed(): void
    {
        $productRepo = new ProductRepositoryStub();
        $productRepo->product = [
            'id' => 1,
            'nama' => 'Roti',
            'jenis' => 'Makanan',
            'suplier' => 'Vendor',
            'hargaU' => 1000,
            'hargaJ' => 2000,
            'JumlahB' => 5,
        ];
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $result = $service->create([
            'tanggal' => '2026-05-01',
            'jenis' => 'Roti',
            'jumlah' => 2,
        ]);

        $this->assertSame('Memasukan Penjualan Berhasil', $result);
        $this->assertSame(3, $productRepo->lastUpdatePayload['JumlahB']);
    }

    public function testCreateRejectsWhenStockInsufficient(): void
    {
        $productRepo = new ProductRepositoryStub();
        $productRepo->product = [
            'id' => 1,
            'nama' => 'Pencil',
            'jenis' => 'ATK',
            'suplier' => 'Vendor',
            'hargaU' => 1000,
            'hargaJ' => 2000,
            'JumlahB' => 50,
        ];
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $result = $service->create([
            'tanggal' => '2026-05-01',
            'jenis' => 'Pencil',
            'jumlah' => 51,
        ]);

        $this->assertSame('Memasukan Penjualan Gagal', $result);
        $this->assertSame([], $saleRepo->lastCreatePayload);
        $this->assertSame([], $productRepo->lastUpdatePayload);
    }

    public function testUpdateRecalculatesStockFromPreviousSale(): void
    {
        $productRepo = new ProductRepositoryStub();
        $productRepo->product = [
            'id' => 1,
            'nama' => 'Pencil',
            'jenis' => 'ATK',
            'suplier' => 'Vendor',
            'hargaU' => 1000,
            'hargaJ' => 2000,
            'JumlahB' => 7,
        ];
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $service->update(10, [
            'tanggal' => '2026-05-01',
            'jenis' => 'Pencil',
            'jumlah' => 5,
        ]);

        $this->assertSame(5, $productRepo->lastUpdatePayload['JumlahB']);
    }

    public function testUpdateReturnsFalseOnInvalidInput(): void
    {
        $productRepo = new ProductRepositoryStub();
        $saleRepo = new SaleRepositoryStub();
        $pdo = new PDO('sqlite::memory:');

        $service = new SaleService($productRepo, $saleRepo, $pdo);

        $result = $service->update(0, ['tanggal' => '2026-05-01']);

        $this->assertFalse($result);
    }
}
