<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Application\Service\PasswordService;
use PHPUnit\Framework\TestCase;
use Tests\Support\AdminRepositoryStub;

final class PasswordServiceTest extends TestCase
{
    public function testChangeReturnsGagalWhenUserMissing(): void
    {
        $adminRepo = new AdminRepositoryStub();
        $adminRepo->user = null;

        $service = new PasswordService($adminRepo);

        $result = $service->change('admin', 'old', 'new', 'new');

        $this->assertSame('gagal', $result);
    }

    public function testChangeReturnsTdksamaWhenNewMismatch(): void
    {
        $adminRepo = new AdminRepositoryStub();
        $adminRepo->user = ['id' => 1, 'username' => 'admin'];

        $service = new PasswordService($adminRepo);

        $result = $service->change('admin', 'old', 'new1', 'new2');

        $this->assertSame('tdksama', $result);
    }

    public function testChangeReturnsOkeWhenUpdateSucceeds(): void
    {
        $adminRepo = new AdminRepositoryStub();
        $adminRepo->user = ['id' => 1, 'username' => 'admin'];
        $adminRepo->updatePasswordResult = true;

        $service = new PasswordService($adminRepo);

        $result = $service->change('admin', 'old', 'new', 'new');

        $this->assertSame('oke', $result);
    }
}
