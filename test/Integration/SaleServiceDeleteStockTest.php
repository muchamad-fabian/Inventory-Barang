<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Application\Service\SaleService;
use App\Infrastructure\Persistence\PdoProductRepository;
use App\Infrastructure\Persistence\PdoSaleRepository;

final class SaleServiceDeleteStockTest extends DatabaseTestCase
{
    public function testDeleteRestoresStockFromSale(): void
    {
        $productRepo = new PdoProductRepository($this->pdo);
        $saleRepo = new PdoSaleRepository($this->pdo);
        $service = new SaleService($productRepo, $saleRepo, $this->pdo);

        $productRepo->create([
            'nama' => 'Pensil',
            'jenis' => 'ATK',
            'suplier' => 'Vendor',
            'hargaU' => 1000,
            'hargaJ' => 2000,
            'JumlahB' => 6,
        ]);

        $saleRepo->create([
            'tanggal' => '2026-05-01',
            'namabarang' => 'Pensil',
            'hargaU' => 2000,
            'JumlahB' => 2,
        ]);

        $saleId = (int) $this->pdo->lastInsertId();

        $result = $service->delete($saleId);

        $this->assertTrue($result);

        $product = $productRepo->findByName('Pensil');

        $this->assertNotNull($product);
        $this->assertSame(8, (int) $product['JumlahB']);
    }
}
