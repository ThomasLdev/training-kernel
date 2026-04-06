<?php

declare(strict_types=1);

namespace App;

final readonly class Kernel
{
    public function handle(Request $request): Response
    {
        return new Response(body: '<h1> Coucou </h1>');
    }
}