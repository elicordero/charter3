<?php

declare(strict_types=1);

namespace Charter3\Charter3;

class Charter3
{
    /**
     * The versioned URL of the package's JavaScript bootstrap.
     */
    public function scriptUrl(): string
    {
        return route('charter3.assets.script', ['v' => $this->assetVersion()]);
    }

    /**
     * A cache-busting version for the package's JavaScript bootstrap.
     */
    public function assetVersion(): string
    {
        $path = dirname(__DIR__).'/public/charter3.js';
        $hash = md5_file($path);

        return $hash === false ? '1' : substr($hash, 0, 12);
    }
}
