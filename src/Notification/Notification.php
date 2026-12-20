<?php

namespace Podvoyskiy\Notifier\Notification;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Notifier;

abstract class Notification
{
    protected array $subscribers = [];
    protected string|null $title = null;
    protected int|null $ttl = null;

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

    /**
     * deduplicate identical messages/docs (in seconds)
     */
    public function ttl(int $ttl): self
    {
        if ($ttl < 0) {
            Level::WARNING->toOutput('ttl must be positive');
            return $this;
        }
        $this->ttl = $ttl;
        return $this;
    }
}