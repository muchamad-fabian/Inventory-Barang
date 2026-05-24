<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoProductRepository;

final class PdoProductRepositoryTest extends DatabaseTestCase
{
    public function testCreateAndFindByName(): void
    {
        $repo = new PdoProductRepository($this->pdo);

        $created = $repo->create([
            'nama' => 'Roti',
            'jenis' => 'Makanan',
            'suplier' => 'Vendor',
            'hargaU' => 1000,
            'hargaJ' => 2000,
            'JumlahB' => 10,
        ]);

        $product = $repo->findByName('Roti');

        $this->assertTrue($created);
        $this->assertNotNull($product);
        $this->assertSame('Roti', $product['nama']);
    }
}
