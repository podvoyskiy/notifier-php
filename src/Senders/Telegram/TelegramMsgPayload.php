<?php

namespace Podvoyskiy\Notifier\Senders\Telegram;

use Podvoyskiy\Notifier\Senders\Payload;
use Podvoyskiy\Notifier\Level;

final class TelegramMsgPayload extends Payload
{
    public static function fromArray(string $defaultSubscriber, array $payload): ?self
    {
        $subscribers = self::getListSubscribers($defaultSubscriber, $payload['subscribers'] ?? []);
        if (!$subscribers) return null;
        return new self(chatIds: $subscribers, level: $payload['level'], text: $payload['body'], title: $payload['title']);
    }

    private function __construct(
        private readonly array $chatIds,
        private readonly Level $level,
        private readonly string $text,
        private readonly string|null $title,
    ){}

    public function toRequestData(): \Generator
    {
        foreach ($this->chatIds as $chatId) {
            yield [
                'chat_id' => $chatId,
                'text' => $this->addLevel() . $this->text,
                'parse_mode'=> 'html'
            ];
        }
    }

    protected function addLevel(): string
    {
        return match($this->level) {
            Level::DEBUG => sprintf("<s>[%s]</s>\n\n", $this->title ?? 'DEBUG'),
            Level::INFO => sprintf("[%s]\n\n", $this->title ?? 'INFO'),
            Level::WARNING => sprintf("<i>[%s]</i>\n\n", $this->title ?? 'WARNING'),
            Level::ERROR => sprintf("<b>[%s]</b>\n\n", $this->title ?? 'ERROR'),
            Level::CRITICAL => sprintf("<span class='tg-spoiler'>[%s]</span>\n\n", $this->title ?? 'CRITICAL'),
        };
    }
}
