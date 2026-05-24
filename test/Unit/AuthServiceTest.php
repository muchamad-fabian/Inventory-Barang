<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\AuthService;
use PHPUnit\Framework\TestCase;
use Tests\Support\AdminRepositoryStub;

final class AuthServiceTest extends TestCase
{
    public function testLoginReturnsUserWhenCredentialsValid(): void
    {
        $adminRepo = new AdminRepositoryStub();
        $adminRepo->user = ['id' => 1, 'username' => 'admin'];

        $service = new AuthService($adminRepo);

        $result = $service->login('admin', 'password');

        $this->assertSame(['id' => 1, 'username' => 'admin'], $result);
    }

    public function testLoginTrimsUsername(): void
    {
        $adminRepo = new AdminRepositoryStub();
        $adminRepo->user = ['id' => 1, 'username' => 'admin'];

        $service = new AuthService($adminRepo);

        $service->login(' admin ', 'password');

        $this->assertSame('admin', $adminRepo->lastCredentials['username']);
    }
}
