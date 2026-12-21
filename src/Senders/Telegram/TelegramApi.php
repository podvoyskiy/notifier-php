<?php

namespace Podvoyskiy\Notifier\Senders\Telegram;

use Podvoyskiy\Notifier\Level;
use Podvoyskiy\Notifier\Senders\Http\Http;
use Podvoyskiy\Notifier\Senders\Http\Proxy;
use Podvoyskiy\Notifier\Senders\Sender;

class TelegramApi implements Sender
{
    use Http;

    private const BASE_URL_MASK = 'https://api.telegram.org/bot%s/';

    private const METHOD_SEND_MESSAGE = 'sendMessage';
    private const METHOD_SEND_DOCUMENT = 'sendDocument';

    public function __construct(private readonly string $token, ?Proxy $proxy)
    {
        $this->proxy = $proxy;
    }

    public function sendMsg(array $payload): bool
    {
        if (!$this->_tokenIsValid()) return false;

        if (!($payload = TelegramMsgPayload::fromArray($payload))) return false;
        foreach ($payload->toRequestData() as $data) {
            $url = sprintf(self::BASE_URL_MASK, $this->token) . self::METHOD_SEND_MESSAGE;
            $response = $this->post(url: $url, params: $data);
            if (!$response || !$this->_parseResponse($response)) return false;
        }

        return true;
    }

    public function sendDoc(array $payload): bool
    {
        if (!$this->_tokenIsValid()) return false;

        if (!($payload = TelegramDocPayload::fromArray($payload))) return false;
        foreach ($payload->toRequestData() as $data) {
            $url = sprintf(self::BASE_URL_MASK, $this->token) . self::METHOD_SEND_DOCUMENT;
            $response = $this->post(url: $url, params: $data);
            if (!$response || !$this->_parseResponse($response)) return false;
        }

        return true;
    }

    private function _parseResponse(array $response): bool
    {
        $ok = $response['ok'] ?? null;
        $code = $response['error_code'] ?? null;
        $message = $response['description'] ?? null;

        if ($ok === true) return true;

        Level::ERROR->toOutput(sprintf('http error | code: %d | message: %s', $code, $message));
        return false;
    }

    private function _tokenIsValid(): bool
    {
        if (empty($this->token) || !preg_match('/^\d+:\w+$/', $this->token)) {
            Level::ERROR->toOutput('invalid telegram token');
            return false;
        }
        return true;
    }
}