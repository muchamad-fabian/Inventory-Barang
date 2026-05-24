<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\DashboardService;
use PHPUnit\Framework\TestCase;
use Tests\Support\ModalRepositoryStub;
use Tests\Support\ProductRepositoryStub;
use Tests\Support\SaleRepositoryStub;

final class DashboardServiceTest extends TestCase
{
    public function testSummaryReturnsExpectedValues(): void
    {
        $productRepo = new ProductRepositoryStub();
        $modalRepo = new ModalRepositoryStub();
        $saleRepo = new SaleRepositoryStub();

        $productRepo->countResult = 0;
        $productRepo->sumQtyResult = 0;
        $modalRepo->sumReturn = 15000;
        $saleRepo->sumRevenueReturn = 25000;

        $service = new DashboardService($productRepo, $modalRepo, $saleRepo);

        $summary = $service->summary();

        $this->assertSame(15000, $summary['modal_total']);
        $this->assertSame(25000, $summary['revenue_total']);
        $this->assertSame(0, $summary['stock_count']);
        $this->assertSame(0, $summary['item_count']);
    }

    public function testSalesChartMapsRowsToLabelsAndValues(): void
    {
        $productRepo = new ProductRepositoryStub();
        $modalRepo = new ModalRepositoryStub();
        $saleRepo = new SaleRepositoryStub();

        $saleRepo->dailyRevenueRows = [
            ['tanggal' => '2026-05-01', 'total' => '10000'],
            ['tanggal' => '2026-05-02', 'total' => '15000'],
        ];

        $service = new DashboardService($productRepo, $modalRepo, $saleRepo);

        $chart = $service->salesChart('2026-05-01', '2026-05-03');

        $this->assertSame(['2026-05-01', '2026-05-02'], $chart['labels']);
        $this->assertSame([10000, 15000], $chart['values']);
    }
}
