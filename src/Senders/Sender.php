<?php

namespace Podvoyskiy\Notifier\Senders;

interface Sender
{
    public function sendMsg(array $payload): bool;

    public function sendDoc(array $payload): bool;
}