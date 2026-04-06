<?php

declare(strict_types=1);

namespace App;

use App\Wrapper\File\FileGetContent;

class RequestFactory
{
    public function createRequest(): Request
    {
        return new Request(
            method: $_SERVER['REQUEST_METHOD'],
            path: parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
            query: $_GET,
            headers: $this->getHeaders(),
            body: $this->getBody(),
            cookies: $_COOKIE,
            attributes: []
        );
    }

    private function getHeaders(): array
    {
        return array_filter($_SERVER, static function ($key) {
            return str_starts_with($key, 'HTTP_');
        }, ARRAY_FILTER_USE_KEY);
    }

    private function getBody(): string
    {
        return (new FileGetContent('php://input'))->get();
    }
}