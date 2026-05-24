<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Repository\ModalRepositoryInterface;
use App\Domain\Repository\ProductRepositoryInterface;
use App\Domain\Repository\SaleRepositoryInterface;

final class DashboardService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private ModalRepositoryInterface $modalRepository,
        private SaleRepositoryInterface $saleRepository
    ) {
    }

    public function summary(): array
    {
        return [
            'modal_total' => $this->modalRepository->sum(),
            'revenue_total' => $this->saleRepository->sumRevenue(),
            'stock_count' => $this->productRepository->count(),
            'item_count' => $this->productRepository->sumQty(),
        ];
    }

    public function salesChart(?string $startDate = null, ?string $endDate = null): array
    {
        $rows = $this->saleRepository->dailyRevenue($startDate, $endDate);
        $labels = [];
        $values = [];

        foreach ($rows as $row) {
            $labels[] = (string) $row['tanggal'];
            $values[] = (int) $row['total'];
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
