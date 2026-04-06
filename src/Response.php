<?php

declare(strict_types=1);

namespace App;

final class Response
{
    public function __construct(
        private int $statusCode = 200,
        private string $body = '',
        private array $headers = [],
    )
    {
        $this->headers['Content-Type'] = 'text/html';
    }

    public function send(): void
    {
        header(sprintf('HTTP/1.1 %d', $this->statusCode), true, $this->statusCode);

        foreach ($this->headers as $name => $value) {
            header(sprintf('%s: %s', $name, $value), false);
        }

        echo $this->body;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function setStatusCode(int $statusCode): self
    {
        $this->statusCode = $statusCode;

        return $this;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function setBody(string $body): self
    {
        $this->body = $body;

        return $this;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function setHeaders(array $headers): self
    {
        $this->headers = $headers;

        return $this;
    }
}