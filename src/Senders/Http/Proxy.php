<?php

namespace Podvoyskiy\Notifier\Senders\Http;

use Podvoyskiy\Notifier\Level;

class Proxy
{
    public static function createFromEnv(): ?self
    {
        list($host, $port) = self::_parseAddr();
        if (!isset($host) || !isset($port)) return null;

        list($user, $pass) = self::_parseAuth();

        return new self(host: $host, port: $port, user: $user, pass: $pass);
    }

    private function __construct(
        public readonly string $host,
        public readonly int $port,
        public readonly ?string $user = null,
        public readonly ?string $pass = null,
    ) {}

    public function hasAuth(): bool
    {
        return $this->user !== null && $this->pass !== null;
    }

    private static function _parseAddr(): array
    {
        $env = getenv('NOTIFIER_PROXY_ADDR');
        if (empty($env)) return [null, null];
        try {
            if (count(explode(':', $env)) !== 2) throw new \InvalidArgumentException();
            list($host, $port) = explode(':', $env);
            if (filter_var($host, FILTER_VALIDATE_IP) === false) throw new \InvalidArgumentException();
            if ((int)$port <= 0 || (int)$port > 65535) throw new \InvalidArgumentException();

            return [$host, (int)$port];
        } catch (\Throwable) {
            Level::WARNING->toOutput("invalid proxy addr: $env");
            return [null, null];
        }
    }

    private static function _parseAuth(): array
    {
        $env = getenv('NOTIFIER_PROXY_AUTH');
        if (count(explode(':', $env)) !== 2) return [null, null];
        return explode(':', $env);
    }
}