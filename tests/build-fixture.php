<?php

declare(strict_types=1);

if ($argc !== 2 || !str_ends_with($argv[1], ".phar") || file_exists($argv[1])) {
	fwrite(STDERR, "Provide a new .phar output path.\n");
	exit(1);
}

$archive = new Phar($argv[1]);
$archive->startBuffering();
$archive->buildFromDirectory(__DIR__ . "/fixture");
$archive->setStub("<?php __HALT_COMPILER();");
$archive->stopBuffering();
