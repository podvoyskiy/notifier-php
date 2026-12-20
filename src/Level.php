<?php

namespace Podvoyskiy\Notifier;

enum Level {
    case DEBUG;
    case INFO;
    case WARNING;
    case ERROR;
    case CRITICAL;

    public const DEFAULT = self::INFO;

    public function toOutput(string $text) : void
    {
        $color = match($this) {
            self::DEBUG => 35,
            self::INFO => 36,
            self::WARNING => 33,
            self::ERROR, self::CRITICAL => 31,
        };

        echo date('Y-m-d H:i:s') . " \033[{$color}m$text \033[0m\n";
    }
}