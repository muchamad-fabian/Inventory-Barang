<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoSaleRepository;

final class PdoSaleRepositoryTest extends DatabaseTestCase
{
    public function testCreateAndSumRevenue(): void
    {
        $repo = new PdoSaleRepository($this->pdo);

        $repo->create([
            'tanggal' => '2026-05-01',
            'namabarang' => 'Roti',
            'hargaU' => 2000,
            'JumlahB' => 2,
        ]);

        $sum = $repo->sumRevenue();

        $this->assertSame(2000, $sum);
    }

    public function testDailyRevenueFiltersRange(): void
    {
        $repo = new PdoSaleRepository($this->pdo);

        $repo->create([
            'tanggal' => '2026-05-01',
            'namabarang' => 'Roti',
            'hargaU' => 2000,
            'JumlahB' => 1,
        ]);
        $repo->create([
            'tanggal' => '2026-05-02',
            'namabarang' => 'Roti',
            'hargaU' => 3000,
            'JumlahB' => 1,
        ]);

        $rows = $repo->dailyRevenue('2026-05-01', '2026-05-03');

        $this->assertCount(2, $rows);
    }

    public function testDailyRevenueIncludesEndDate(): void
    {
        $repo = new PdoSaleRepository($this->pdo);

        $repo->create([
            'tanggal' => '2026-05-31',
            'namabarang' => 'Pensil',
            'hargaU' => 1000,
            'JumlahB' => 1,
        ]);

        $rows = $repo->dailyRevenue('2026-05-01', '2026-05-31');

        $this->assertCount(1, $rows);
        $this->assertSame('2026-05-31', $rows[0]['tanggal']);
    }

    public function testDailyRevenueFiltersWhenOnlyStartDateProvided(): void
    {
        $repo = new PdoSaleRepository($this->pdo);

        $repo->create([
            'tanggal' => '2026-04-30',
            'namabarang' => 'Pensil',
            'hargaU' => 1000,
            'JumlahB' => 1,
        ]);
        $repo->create([
            'tanggal' => '2026-05-01',
            'namabarang' => 'Pensil',
            'hargaU' => 2000,
            'JumlahB' => 1,
        ]);

        $rows = $repo->dailyRevenue('2026-05-01', null);

        $this->assertCount(1, $rows);
        $this->assertSame('2026-05-01', $rows[0]['tanggal']);
    }

    public function testDailyRevenueOrdersAscending(): void
    {
        $repo = new PdoSaleRepository($this->pdo);

        $repo->create([
            'tanggal' => '2026-05-01',
            'namabarang' => 'Pensil',
            'hargaU' => 1000,
            'JumlahB' => 1,
        ]);
        $repo->create([
            'tanggal' => '2026-05-02',
            'namabarang' => 'Pensil',
            'hargaU' => 1500,
            'JumlahB' => 1,
        ]);

        $rows = $repo->dailyRevenue('2026-05-01', '2026-05-03');

        $this->assertCount(2, $rows);
        $this->assertSame('2026-05-01', $rows[0]['tanggal']);
        $this->assertSame('2026-05-02', $rows[1]['tanggal']);
    }
}
