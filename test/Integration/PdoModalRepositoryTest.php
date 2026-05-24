<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoModalRepository;

final class PdoModalRepositoryTest extends DatabaseTestCase
{
    public function testCreateAndSum(): void
    {
        $repo = new PdoModalRepository($this->pdo);

        $repo->create(1000);
        $repo->create(2000);

        $sum = $repo->sum();

        $this->assertSame(3000, $sum);
    }
}
