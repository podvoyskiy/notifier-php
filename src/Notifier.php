<?php

namespace Podvoyskiy\Notifier;

use Podvoyskiy\Notifier\Notification\Document;
use Podvoyskiy\Notifier\Notification\Message;
use Podvoyskiy\Notifier\Senders\Bark\BarkApi;
use Podvoyskiy\Notifier\Senders\Sender;
use Podvoyskiy\Notifier\Senders\Telegram\TelegramApi;

class Notifier
{
    private static self $instance;

    public static function instance(): self
    {
        return self::$instance ??= self::_createFromEnv();
    }

    private static function _createFromEnv(): self
    {
        $sender = getenv('NOTIFIER_SENDER');
        $defaultSubscriber = getenv('NOTIFIER_SUBSCRIBER');
        $token = getenv('NOTIFIER_TOKEN');

        $sender = match ($sender) {
            'bark' => new BarkApi(defaultSubscriber: (string)$defaultSubscriber),
            default => new TelegramApi(token: (string)$token, defaultSubscriber: (string)$defaultSubscriber)
        };

        return new self($sender);
    }

    private function __construct(private readonly Sender $sender){}

    public function __call(string $name, array $arguments)
    {
        $payload = $arguments[0] ?? null;
        if (empty($payload)) throw new \InvalidArgumentException('no payload');
        if (!is_array($payload)) throw new \InvalidArgumentException('payload must be array');

        return match ($name) {
            'sendMsg' => $this->sender->sendMsg($payload),
            'sendDoc' => $this->sender->sendDoc($payload),
            default => throw new \BadMethodCallException($name)
        };
    }

    public function msg(string $text): Message
    {
        return new Message($this, $text);
    }

    /**
     * @param string $file path to file
     */
    public function doc(string $file): Document
    {
        return new Document($this, $file);
    }
}