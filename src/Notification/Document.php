<?php

namespace Podvoyskiy\Notifier\Notification;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Notifier;

class Document extends Notification
{
    private bool $deleteAfterSend = false;

    public function __construct(Notifier $notifier, private readonly string $file){
        parent::__construct($notifier);
    }

    public function send(): bool
    {
        $ok = $this->notifier->sendDoc($this->toPayload());
        if ($ok && $this->deleteAfterSend && is_file($this->file)) {
            if (!unlink($this->file)) {
                Level::ERROR->toOutput("failed to delete file: $this->file");
            }
        }
        return $ok;
    }

    public function deleteAfterSend(): self
    {
        $this->deleteAfterSend = true;
        return $this;
    }

    protected function toPayload(): array
    {
        return [
            'subscribers' => $this->subscribers,
            'file' => $this->file,
            'title' => $this->title,
            'ttl' => $this->ttl,
        ];
    }
}