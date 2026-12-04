<?php

declare(strict_types=1);

namespace Charter3\Charter3\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class AssetController
{
    public function __invoke(): BinaryFileResponse
    {
        return response()->file(dirname(__DIR__, 3).'/public/charter3.js', [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
