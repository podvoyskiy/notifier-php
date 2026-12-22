<?php

namespace Podvoyskiy\Notifier;

use Podvoyskiy\Notifier\Notification\Document;
use Podvoyskiy\Notifier\Notification\Message;
use Podvoyskiy\Notifier\Senders\Bark\BarkApi;
use Podvoyskiy\Notifier\Senders\Http\Proxy;
use Podvoyskiy\Notifier\Senders\Sender;
use Podvoyskiy\Notifier\Senders\Telegram\TelegramApi;
use Podvoyskiy\Notifier\Storage\StorageFactory;
use Podvoyskiy\Notifier\Storage\StorageInterface;
use Podvoyskiy\Notifier\Storage\StorageType;

/**
 * @method bool sendMsg(array $payload)
 * @method bool sendDoc(array $payload)
 */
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
        $token = getenv('NOTIFIER_TOKEN');

        $defaultSubscriber = getenv('NOTIFIER_DEFAULT_SUBSCRIBER');
        $defaultTitle = getenv('NOTIFIER_DEFAULT_TITLE');
        $defaultTtl = getenv('NOTIFIER_DEFAULT_TTL');

        if ((int)$defaultTtl > 0) {
            $storage = match (getenv('NOTIFIER_STORAGE')) {
                'redis' => StorageFactory::create(StorageType::REDIS),
                default => StorageFactory::create(StorageType::FILE)
            };
        }

        $proxy = Proxy::createFromEnv();

        $sender = match ($sender) {
            'bark' => new BarkApi($proxy),
            default => new TelegramApi(token: (string)$token, proxy: $proxy)
        };

        return new self(
            sender: $sender,
            defaultSubscriber: !empty($defaultSubscriber) ? $defaultSubscriber : null,
            defaultTitle: !empty($defaultTitle) ? $defaultTitle : null,
            defaultTtl: !empty($defaultTtl) ? (int)$defaultTtl : null,
            storage: $storage ?? null,
        );
    }

    private function __construct(
        private readonly Sender  $sender,
        private readonly ?string $defaultSubscriber,
        private readonly ?string $defaultTitle,
        private readonly ?int    $defaultTtl,
        private readonly ?StorageInterface  $storage,
    ){}

    public function __call(string $name, array $arguments)
    {
        $payload = $arguments[0] ?? null;
        if (empty($payload)) throw new \InvalidArgumentException('no payload');
        if (!is_array($payload)) throw new \InvalidArgumentException('payload must be array');

        if (isset($this->defaultSubscriber)) $payload['subscribers'][] = $this->defaultSubscriber;
        if (isset($this->defaultTitle) && is_null($payload['title'])) $payload['title'] = $this->defaultTitle;
        if (isset($this->defaultTtl) && is_null($payload['ttl'])) $payload['ttl'] = $this->defaultTtl;

        $cacheKey = $name === 'sendMsg' ? $payload['body'] : $payload['file'];
        if ((int)$payload['ttl'] > 0 && isset($this->storage) && $this->storage->exists($cacheKey)) return true;

        $ok = match ($name) {
            'sendMsg' => $this->sender->sendMsg($payload),
            'sendDoc' => $this->sender->sendDoc($payload),
            default => throw new \BadMethodCallException($name)
        };

        if ($ok && (int)$payload['ttl'] > 0 && isset($this->storage)) {
            $this->storage->add($cacheKey, $payload['ttl']);
        }

        return $ok;
    }

    public function msg(string|array $text): Message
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