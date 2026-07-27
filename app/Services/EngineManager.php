<?php

namespace App\Services;

use App\Services\Engines\EngineAdapter;
use App\Services\Engines\MockEngine;

class EngineManager
{
    /** @return array<string, EngineAdapter> */
    public function all(): array
    {
        $out = [];

        foreach (array_keys(config('geo.engines')) as $key) {
            $out[$key] = $this->make($key);
        }

        return $out;
    }

    public function make(string $key): EngineAdapter
    {
        $config = config("geo.engines.$key");

        if (! $config) {
            throw new \InvalidArgumentException("Unknown engine [$key].");
        }

        if (config('geo.driver') === 'mock') {
            return new MockEngine($key, $config['label']);
        }

        return app($config['adapter']);
    }

    public function label(string $key): string
    {
        return config("geo.engines.$key.label", $key);
    }

    public function color(string $key): string
    {
        return config("geo.engines.$key.color", '#64748b');
    }
}
