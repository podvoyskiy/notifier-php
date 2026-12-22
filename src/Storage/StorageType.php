<?php

namespace Podvoyskiy\Notifier\Storage;

enum StorageType
{
    case FILE;
    case REDIS;
}