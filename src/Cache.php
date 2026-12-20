<?php

namespace Podvoyskiy\Notifier;

class Cache
{
    private \Redis $redis;

    public static function create(): ?self
    {
        $cache = new Cache();
        if (!$cache->enable()) {
            Level::WARNING->toOutput('redis not supported');
            return null;
        }
        return $cache;
    }

    private function __construct(){}

    public function add(string $key, int $ttl): void
    {
        try {
            $this->redis->setex('notifier_' . sha1($key), $ttl, 1);
        } catch (\Throwable $e) {
            Level::ERROR->toOutput("failed to add key to redis: {$e->getMessage()}");
        }
    }

    public function exists(string $key): bool
    {
        try {
            return $this->redis->exists('notifier_' . sha1($key));
        } catch (\Throwable $e) {
            Level::ERROR->toOutput("failed to check exists key in redis: {$e->getMessage()}");
            return false;
        }
    }

    public function enable(): bool
    {
        if (!extension_loaded('redis') || !class_exists('Redis')) return false;
        try {
            $this->redis = new \Redis();
            return $this->redis->connect('127.0.0.1', 6379, 2) && $this->redis->ping() === true;
        } catch (\Exception $e) {
            Level::ERROR->toOutput($e->getMessage());
            return false;
        }
    }
}