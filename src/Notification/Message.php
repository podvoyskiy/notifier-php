<?php

namespace Podvoyskiy\Notifier\Notification;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Notifier;

class Message extends Notification
{
    private Level $level = Level::DEFAULT;

    public function __construct(Notifier $notifier, private readonly string|array $body){
        parent::__construct($notifier);
    }

    public function send(): bool
    {
        return $this->notifier->sendMsg($this->toPayload());
    }

    public function level(Level $level): self
    {
        $this->level = $level;
        return $this;
    }

    public function debug(): self
    {
        return $this->level(Level::DEBUG);
    }

    public function info(): self
    {
        return $this->level(Level::INFO);
    }

    public function warning(): self
    {
        return $this->level(Level::WARNING);
    }

    public function error(): self
    {
        return $this->level(Level::ERROR);
    }

    public function critical(): self
    {
        return $this->level(Level::CRITICAL);
    }

    protected function toPayload(): array
    {
        return [
            'subscribers' => $this->subscribers,
            'level' => $this->level,
            'body' => is_array($this->body) ? json_encode($this->body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $this->body,
            'title' => $this->title,
            'ttl' => $this->ttl,
        ];
    }
}