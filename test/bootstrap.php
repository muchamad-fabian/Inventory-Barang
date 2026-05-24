<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

require __DIR__ . '/Support/StubRepositories.php';
require __DIR__ . '/Support/SqliteSchema.php';

spl_autoload_register(static function (string $class): void {
	$prefix = 'Tests\\';
	$baseDir = __DIR__ . '/';

	if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
		return;
	}

	$relativeClass = substr($class, strlen($prefix));
	$file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

	if (file_exists($file)) {
		require $file;
	}
});
