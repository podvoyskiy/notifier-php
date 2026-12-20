#### Simple library for sending alerts via Telegram / Bark

### Installing:

```
composer require podvoyskiy/notifier
```

### Configuration

| Env variable          | Description                                                      | Default    |
|-----------------------|------------------------------------------------------------------|------------|
| `NOTIFIER_SENDER`     | `telegram` or `bark`                                             | `telegram` |
| `NOTIFIER_SUBSCRIBER` | default recipient, always included; `addSubscribers()` adds more | `null`     |
| `NOTIFIER_TOKEN`      | telegram bot token                                                  | `null`     |

### Usage:

```
Notifier::instance()
    ->msg('some msg')
    ->title('some title')
    ->info() // level: debug|info|warning|error|critical
    ->ttl(600) // Bark only
    ->addSubscribers(['chat id or device key', 'another one'])
    ->send(); // returns bool
 ```