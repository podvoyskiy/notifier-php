<?php

namespace Podvoyskiy\Notifier\Senders\Http;

use Podvoyskiy\Notifier\Level;

trait Http
{
    private static int $timeoutRequest = 10;

    private readonly ?Proxy $proxy;

    protected function post(string $url, ?array $params = null): array|false
    {
        $curl = curl_init($url);
        $options = [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => self::$timeoutRequest,
        ];
        if ($params !== null) $options[CURLOPT_POSTFIELDS] = $params;

        if ($this->proxy) {
            $options[CURLOPT_PROXY] = "{$this->proxy->host}:{$this->proxy->port}";
            $options[CURLOPT_PROXYTYPE] = CURLPROXY_SOCKS5_HOSTNAME;
            $options[CURLOPT_HTTPPROXYTUNNEL] = true;

            if ($this->proxy->hasAuth()) {
                $options[CURLOPT_PROXYUSERPWD] = "{$this->proxy->user}:{$this->proxy->pass}";
            }
        }

        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $errno = curl_errno($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $errno !== 0) {
            Level::ERROR->toOutput("curl error [$errno]: $error");
            return false;
        }
        if ($response === '') {
            Level::ERROR->toOutput('empty response curl');
            return false;
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Level::ERROR->toOutput('invalid json: ' . json_last_error_msg());
            return false;
        }

        return $decoded;
    }
}