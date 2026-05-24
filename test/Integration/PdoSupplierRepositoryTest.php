<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoSupplierRepository;

final class PdoSupplierRepositoryTest extends DatabaseTestCase
{
    public function testCreateAndFindById(): void
    {
        $repo = new PdoSupplierRepository($this->pdo);

        $created = $repo->create([
            'nama' => 'Supplier A',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $this->assertTrue($created);

        $id = (int) $this->pdo->lastInsertId();
        $supplier = $repo->findById($id);

        $this->assertNotNull($supplier);
        $this->assertSame('Supplier A', $supplier['nama']);
        $this->assertSame('08123456789', $supplier['telepon']);
        $this->assertSame('Jl. Mawar 1', $supplier['alamat']);
    }

    public function testPaginateOrdersByLatest(): void
    {
        $repo = new PdoSupplierRepository($this->pdo);

        $repo->create([
            'nama' => 'Supplier A',
            'telepon' => '08111111111',
            'alamat' => 'Jl. Mawar 1',
        ]);
        $repo->create([
            'nama' => 'Supplier B',
            'telepon' => '08222222222',
            'alamat' => 'Jl. Melati 2',
        ]);

        $rows = $repo->paginate(1, 0);

        $this->assertCount(1, $rows);
        $this->assertSame('Supplier B', $rows[0]['nama']);
    }

    public function testCountReturnsTotal(): void
    {
        $repo = new PdoSupplierRepository($this->pdo);

        $repo->create([
            'nama' => 'Supplier A',
            'telepon' => '08111111111',
            'alamat' => 'Jl. Mawar 1',
        ]);
        $repo->create([
            'nama' => 'Supplier B',
            'telepon' => '08222222222',
            'alamat' => 'Jl. Melati 2',
        ]);

        $this->assertSame(2, $repo->count());
    }

    public function testFindByIdReturnsNullForMissing(): void
    {
        $repo = new PdoSupplierRepository($this->pdo);

        $this->assertNull($repo->findById(999));
    }

    public function testUpdateAndDelete(): void
    {
        $repo = new PdoSupplierRepository($this->pdo);

        $repo->create([
            'nama' => 'Supplier A',
            'telepon' => '08111111111',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $updated = $repo->update($id, [
            'nama' => 'Supplier A+',
            'telepon' => '08333333333',
            'alamat' => 'Jl. Mawar 99',
        ]);

        $this->assertTrue($updated);

        $supplier = $repo->findById($id);

        $this->assertNotNull($supplier);
        $this->assertSame('Supplier A+', $supplier['nama']);
        $this->assertSame('08333333333', $supplier['telepon']);
        $this->assertSame('Jl. Mawar 99', $supplier['alamat']);

        $deleted = $repo->delete($id);

        $this->assertTrue($deleted);
        $this->assertNull($repo->findById($id));
    }
}
