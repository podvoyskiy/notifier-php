<?php

namespace Podvoyskiy\Notifier\Senders;

use Podvoyskiy\Notifier\Level;

abstract class Payload
{
    abstract public static function fromArray(string $defaultSubscriber, array $payload): ?self;

    abstract public function toRequestData(): \Generator;

    protected static function getListSubscribers(string $defaultSubscriber, array $subscribers): array|false
    {
        $subscribers[] = $defaultSubscriber;
        $subscribers = array_unique(array_filter($subscribers, fn($el) => !empty($el)));
        if (empty($subscribers)) {
            Level::WARNING->toOutput('list subscribers is empty');
            return false;
        }
        return $subscribers;
    }
}