<?php

namespace GeTracker\LaravelRedisPaginator\Tests;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class DeprecationTest extends TestCase
{
    /** @test */
    public function source_files_compile_without_deprecations()
    {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(__DIR__ . '/../src', FilesystemIterator::SKIP_DOTS)
        );
        $output = [];

        foreach ($files as $file) {
            // Compile-time deprecations only show when the file is compiled fresh
            exec(sprintf(
                '%s -d error_reporting=-1 -d display_errors=1 -d log_errors=0 -l %s 2>&1',
                escapeshellarg(PHP_BINARY),
                escapeshellarg($file->getPathname())
            ), $output);
        }

        $this->assertNotEmpty(preg_grep('/^No syntax errors/', $output));
        $this->assertSame([], preg_grep('/Deprecated/', $output));
    }
}
