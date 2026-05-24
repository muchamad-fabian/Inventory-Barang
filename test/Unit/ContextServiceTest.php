<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\ContextService;
use PHPUnit\Framework\TestCase;
use Tests\Support\AdminRepositoryStub;
use Tests\Support\ProfileRepositoryStub;

final class ContextServiceTest extends TestCase
{
    public function testTopbarUsesDefaultsWhenNoProfileOrAdmin(): void
    {
        $profileRepo = new ProfileRepositoryStub();
        $adminRepo = new AdminRepositoryStub();

        $service = new ContextService($profileRepo, $adminRepo);

        $result = $service->topbar();

        $this->assertSame('Admin', $result['profile']['nama']);
        $this->assertSame('admin.png', $result['profile']['foto']);
        $this->assertSame(0, $result['admin']['id']);
    }
}
