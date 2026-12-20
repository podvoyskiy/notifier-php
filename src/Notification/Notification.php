<?php

namespace Podvoyskiy\Notifier\Notification;

use Podvoyskiy\Notifier\Notifier;

abstract class Notification
{
    protected array $subscribers = [];
    protected string|null $title = null;

    public function __construct(protected readonly Notifier $notifier){}

    abstract protected function toPayload(): array;
    abstract public function send(): bool;

    public function addSubscribers(string|array $subscribers): static
    {
        $this->subscribers = array_merge($this->subscribers, (array)$subscribers);
        return $this;
    }

    public function title(string $title): static
    {
        $this->title = $title;
        return $this;
    }
}