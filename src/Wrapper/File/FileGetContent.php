<?php

declare(strict_types=1);

namespace App\Wrapper\File;

use RuntimeException;

use function file_get_contents;

readonly class FileGetContent
{
    public function __construct(private string $filename)
    {
    }

    public function get(): string
    {
        $content = file_get_contents($this->filename);

        if (false === $content) {
            throw new RuntimeException('Unable to read file: ' . $this->filename);
        }

        return $content;
    }
}