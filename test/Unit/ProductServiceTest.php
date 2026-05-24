<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\ProductService;
use PHPUnit\Framework\TestCase;
use Tests\Support\ModalRepositoryStub;
use Tests\Support\ProductRepositoryStub;

final class ProductServiceTest extends TestCase
{
    public function testCreateRejectsInvalidPayload(): void
    {
        $productRepo = new ProductRepositoryStub();
        $modalRepo = new ModalRepositoryStub();
        $service = new ProductService($productRepo, $modalRepo);

        $result = $service->create([
            'nama_b' => '',
            'jenis' => 'Makanan',
            'suplier' => 'Vendor',
            'modal' => 1000,
            'jual' => 2000,
            'jumlah' => 1,
        ]);

        $this->assertSame('Data tidak valid.', $result);
    }

    public function testCreateReturnsErrorWhenCreateFails(): void
    {
        $productRepo = new ProductRepositoryStub();
        $productRepo->createResult = false;
        $modalRepo = new ModalRepositoryStub();

        $service = new ProductService($productRepo, $modalRepo);

        $result = $service->create([
            'nama_b' => 'Roti',
            'jenis' => 'Makanan',
            'suplier' => 'Vendor',
            'modal' => 1000,
            'jual' => 2000,
            'jumlah' => 2,
        ]);

        $this->assertSame('Menambakan Data Gagal', $result);
    }

    public function testCreateStoresModalAmountOnSuccess(): void
    {
        $productRepo = new ProductRepositoryStub();
        $modalRepo = new ModalRepositoryStub();

        $service = new ProductService($productRepo, $modalRepo);

        $result = $service->create([
            'nama_b' => 'Roti',
            'jenis' => 'Makanan',
            'suplier' => 'Vendor',
            'modal' => 1000,
            'jual' => 2000,
            'jumlah' => 3,
        ]);

        $this->assertSame('Menambakan Data Sukses', $result);
        $this->assertSame(3000, $modalRepo->lastCreatedAmount);
    }
}
