<?php

namespace Podvoyskiy\Notifier\Senders\Bark;

use Podvoyskiy\Notifier\Senders\Payload;
use Podvoyskiy\Notifier\Level;

final class BarkPayload extends Payload
{
    private const DEFAULT_VOLUME = 10;

    public static function fromArray(string $defaultSubscriber, array $payload): ?self
    {
        $subscribers = self::getListSubscribers($defaultSubscriber, $payload['subscribers'] ?? []);
        if (!$subscribers) return null;
        return new self(deviceKeys: $subscribers, level: $payload['level'], body: $payload['body'], title: $payload['title'], ttl: $payload['ttl']);
    }

    private function __construct(
        private readonly array $deviceKeys,
        private readonly Level $level,
        private readonly string $body,
        private readonly string|null $title,
        private readonly int|null $ttl,
    ){}

    public function toRequestData(): \Generator
    {
        foreach ($this->deviceKeys as $deviceKey) {
            yield $deviceKey => [
                'level' => $this->addLevel(),
                'volume' => self::DEFAULT_VOLUME, // works only for critical alerts
                'title' => $this->title,
                'body' => $this->body,
                'ttl' => $this->ttl,
            ];
        }
    }

    protected function addLevel(): string
    {
        return match ($this->level) {
            Level::DEBUG => 'passive',
            Level::ERROR => 'timeSensitive',
            Level::CRITICAL => $this->level->value,
            default => 'active',
        };
    }
}
