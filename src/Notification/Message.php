<?php

namespace Podvoyskiy\Notifier\Notification;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Notifier;

class Message extends Notification
{
    private Level $level = Level::DEFAULT;
    private int|null $ttl = null;

    public function __construct(Notifier $notifier, private readonly string $body){
        parent::__construct($notifier);
    }

    public function send(): bool
    {
        return $this->notifier->sendMsg($this->toPayload());
    }

    public function level(string $level): self
    {
        $this->level = Level::from($level);
        return $this;
    }

    public function debug(): self
    {
        $this->level = Level::DEBUG;
        return $this;
    }

    public function info(): self
    {
        $this->level = Level::INFO;
        return $this;
    }

    public function warning(): self
    {
        $this->level = Level::WARNING;
        return $this;
    }

    public function error(): self
    {
        $this->level = Level::ERROR;
        return $this;
    }

    public function critical(): self
    {
        $this->level = Level::CRITICAL;
        return $this;
    }

    /**
     * used only with Bark
     */
    public function ttl(int $ttl): self
    {
        $this->ttl = $ttl;
        return $this;
    }

    protected function toPayload(): array
    {
        return [
            'subscribers' => $this->subscribers,
            'level' => $this->level,
            'body' => $this->body,
            'title' => $this->title,
            'ttl' => $this->ttl,
        ];
    }
}