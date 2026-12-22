<?php

namespace Podvoyskiy\Notifier\Storage;

use Podvoyskiy\Notifier\Level;

final class StorageFactory
{
    public static function create(StorageType $type): ?StorageInterface
    {
        $storage = match ($type) {
            StorageType::FILE => new StorageFile(),
            StorageType::REDIS  => new StorageRedis(),
        };

        if (!$storage->available()) {
            Level::WARNING->toOutput('storage ' . strtolower($type->name) . ' not supported');
            return null;
        }

        return $storage;
    }
}