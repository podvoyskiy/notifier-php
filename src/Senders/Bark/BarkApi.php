<?php

namespace Podvoyskiy\Notifier\Senders\Bark;

use Podvoyskiy\Notifier\Senders\Http;
use Podvoyskiy\Notifier\Senders\Sender;
use Podvoyskiy\Notifier\Level;

class BarkApi implements Sender
{
    use Http;

    private const BASE_URL = 'https://api.day.app/';

    public function __construct(private readonly string $defaultSubscriber){}

    public function sendMsg(array $payload): bool
    {
        if (!($payload = BarkPayload::fromArray($this->defaultSubscriber, $payload))) return false;
        foreach ($payload->toRequestData() as $deviceKey => $data) {
            $response = $this->post(url: self::BASE_URL . $deviceKey, params: $data);
            if (!$response || !$this->_parseResponse($response)) return false;
        }
        return true;
    }

    public function sendDoc(array $payload): bool
    {
        Level::WARNING->toOutput('sending docs via Bark is not supported');
        return false;
    }

    private function _parseResponse(array $response): bool
    {
        $code = $response['code'] ?? null;
        $message = $response['message'] ?? null;

        if ($code === 200) return true;

        Level::ERROR->toOutput(sprintf('http error | code: %d | message: %s', $code, $message));
        return false;
    }
}