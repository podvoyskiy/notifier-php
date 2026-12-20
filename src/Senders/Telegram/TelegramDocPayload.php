<?php

namespace Podvoyskiy\Notifier\Senders\Telegram;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Senders\Payload;

final class TelegramDocPayload extends Payload
{
    public static function fromArray(string $defaultSubscriber, array $payload): ?self
    {
        $subscribers = self::getListSubscribers($defaultSubscriber, $payload['subscribers'] ?? []);
        if (!$subscribers) return null;
        if (!is_file($payload['file'])) {
            Level::WARNING->toOutput("file: {$payload['file']} does not exists");
            return null;
        }
        return new self(chatIds: $subscribers, file: $payload['file'], caption: $payload['title']);
    }

    private function __construct(
        private readonly array $chatIds,
        private readonly string $file,
        private readonly string|null $caption,
    ){}

    public function toRequestData(): \Generator
    {
        foreach ($this->chatIds as $chatId) {
            yield [
                'chat_id' => $chatId,
                'document' => curl_file_create($this->file, mime_content_type($this->file), basename($this->file)),
                'caption'=> $this->caption,
            ];
        }
    }
}
