#### Simple library for sending alerts via Telegram / Bark

### Installing:

```
composer require podvoyskiy/notifier
```

### Configuration

| Env variable                  | Description                                                      | Default    |
|-------------------------------|------------------------------------------------------------------|------------|
| `NOTIFIER_SENDER`             | `telegram` or `bark`                                             | `telegram` |
| `NOTIFIER_TOKEN`              | telegram bot token                                               | `null`     |
| `NOTIFIER_DEFAULT_SUBSCRIBER` | default recipient, always included; `addSubscribers()` adds more | `null`     |
| `NOTIFIER_DEFAULT_TITLE`      | default message title; overridden by `title()`                   | `null`     |
| `NOTIFIER_DEFAULT_TTL`        | default deduplication TTL in seconds; overridden by `ttl()`      | `null`     |

### Usage:

```
Notifier::instance()
    ->msg('some msg')
    ->title('some title')
    ->info() // level: debug|info|warning|error|critical
    ->ttl(3600) // deduplicate identical messages/docs for 1 hour (requires Redis)
    ->addSubscribers(['chat id or device key', 'another one'])
    ->send(); // returns bool
 ```