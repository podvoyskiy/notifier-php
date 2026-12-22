<?php

namespace Podvoyskiy\Notifier\Storage;

use Podvoyskiy\Notifier\Level;

class StorageFile implements StorageInterface
{
    private string $dir;

    public function __construct()
    {
        $this->dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'podvoyskiy_notifier_cache';
    }

    public function available(): bool
    {
        if (is_dir($this->dir)) return is_writable($this->dir);

        return @mkdir($this->dir, 0770, true) || is_dir($this->dir);
    }

    public function add(string $message, int $ttl): void
    {
        $file = $this->dir . DIRECTORY_SEPARATOR . sha1($message) . '.cache';
        if (file_put_contents($file, time() + $ttl, LOCK_EX) === false) {
            Level::ERROR->toOutput('failed to add message to cache');
        }
    }

    public function exists(string $message): bool
    {
        $file = $this->dir . DIRECTORY_SEPARATOR . sha1($message) . '.cache';
        if (!is_file($file)) return false;

        $expiresAt = (int)file_get_contents($file);
        if ($expiresAt > time()) return true;
        @unlink($file);
        return false;
    }
}