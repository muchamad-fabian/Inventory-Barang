<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\SupplierService;
use PHPUnit\Framework\TestCase;
use Tests\Support\SupplierRepositoryStub;

final class SupplierServiceTest extends TestCase
{
    public function testCreateRejectsInvalidPayload(): void
    {
        $repo = new SupplierRepositoryStub();
        $service = new SupplierService($repo);

        $result = $service->create([
            'nama' => '',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $this->assertSame('Data tidak valid.', $result);
    }

    public function testCreateTrimsPayload(): void
    {
        $repo = new SupplierRepositoryStub();
        $service = new SupplierService($repo);

        $service->create([
            'nama' => '  Supplier A  ',
            'telepon' => ' 08123456789 ',
            'alamat' => ' Jl. Mawar 1 ',
        ]);

        $this->assertSame('Supplier A', $repo->lastCreatePayload['nama']);
        $this->assertSame('08123456789', $repo->lastCreatePayload['telepon']);
        $this->assertSame('Jl. Mawar 1', $repo->lastCreatePayload['alamat']);
    }

    public function testCreateReturnsFailureMessageWhenCreateFails(): void
    {
        $repo = new SupplierRepositoryStub();
        $repo->createResult = false;
        $service = new SupplierService($repo);

        $result = $service->create([
            'nama' => 'Supplier A',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $this->assertSame('Menambahkan Suplier Gagal', $result);
    }

    public function testCreateReturnsSuccessMessageWhenCreateSucceeds(): void
    {
        $repo = new SupplierRepositoryStub();
        $service = new SupplierService($repo);

        $result = $service->create([
            'nama' => 'Supplier A',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $this->assertSame('Menambahkan Suplier Sukses', $result);
    }

    public function testUpdateRejectsInvalidPayload(): void
    {
        $repo = new SupplierRepositoryStub();
        $service = new SupplierService($repo);

        $result = $service->update(0, [
            'nama' => 'Supplier A',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $this->assertFalse($result);
    }
}
