#### Simple library for sending alerts via Telegram / Bark

### Installing:

```
composer require podvoyskiy/notifier
```

### Configuration

| Env variable                  | Description                                                      | Default    |
|-------------------------------|------------------------------------------------------------------|------------|
| `NOTIFIER_SENDER`             | `telegram` or `bark`                                             | `telegram` |
| `NOTIFIER_TOKEN`              | telegram bot token (required if `NOTIFIER_SENDER=telegram`)      | `null`     |
| `NOTIFIER_DEFAULT_SUBSCRIBER` | default recipient, always included; `addSubscribers()` adds more | `null`     |
| `NOTIFIER_DEFAULT_TITLE`      | default message title; overridden by `title()`                   | `null`     |
| `NOTIFIER_DEFAULT_TTL`        | default deduplication TTL in seconds; overridden by `ttl()`      | `null`     |
| `NOTIFIER_STORAGE`            | `file` or `redis`; deduplication only (when `ttl > 0`)           | `file`     |
| `NOTIFIER_PROXY_ADDR`         | SOCKS5 proxy address in `host:port` format                       | `null`     |
| `NOTIFIER_PROXY_AUTH`         | SOCKS5 proxy credentials in `user:pass` format                   | `null`     |

### Usage:

```
Notifier::instance()
    ->msg('some msg')
    ->title('some title')
    ->info() // level: debug|info|warning|error|critical
    ->ttl(3600) // deduplicate identical messages/docs for 1 hour (requires Redis)
    ->addSubscribers(['telegram chat id or bark device key', 'another one'])
    ->send(); // returns bool
 ```