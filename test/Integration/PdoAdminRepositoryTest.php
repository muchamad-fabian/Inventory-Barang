<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Infrastructure\Persistence\PdoAdminRepository;

final class PdoAdminRepositoryTest extends DatabaseTestCase
{
    public function testFindByCredentials(): void
    {
        $this->pdo->exec("INSERT INTO admin (username, password) VALUES ('admin', 'secret')");

        $repo = new PdoAdminRepository($this->pdo);
        $user = $repo->findByCredentials('admin', 'secret');

        $this->assertNotNull($user);
        $this->assertSame('admin', $user['username']);
    }

    public function testUpdatePassword(): void
    {
        $this->pdo->exec("INSERT INTO admin (username, password) VALUES ('admin', 'old')");

        $repo = new PdoAdminRepository($this->pdo);
        $updated = $repo->updatePassword('admin', 'new');
        $user = $repo->findByCredentials('admin', 'new');

        $this->assertTrue($updated);
        $this->assertNotNull($user);
    }
}
