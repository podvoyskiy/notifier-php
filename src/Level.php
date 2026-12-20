<?php

namespace Podvoyskiy\Notifier;

enum Level: string {
    case DEBUG = 'debug';
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
    case CRITICAL = 'critical';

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