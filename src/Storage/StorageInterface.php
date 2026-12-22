<?php

namespace Podvoyskiy\Notifier\Storage;

interface StorageInterface
{
    public function available() : bool;

    public function add(string $message, int $ttl) : void;

    public function exists(string $message): bool;
}