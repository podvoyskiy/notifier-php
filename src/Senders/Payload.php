<?php

namespace Podvoyskiy\Notifier\Senders;

use Podvoyskiy\Notifier\Level;

abstract class Payload
{
    abstract public static function fromArray(array $payload): ?self;

    abstract public function toRequestData(): \Generator;

    protected static function getListSubscribers(array $subscribers): array|false
    {
        $subscribers = array_unique(array_filter($subscribers, fn($el) => !empty($el)));
        if (empty($subscribers)) {
            Level::WARNING->toOutput('list subscribers is empty');
            return false;
        }
        return $subscribers;
    }
}