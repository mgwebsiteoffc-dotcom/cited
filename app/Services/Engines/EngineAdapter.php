<?php

namespace App\Services\Engines;

/**
 * Every AI engine is wrapped behind this interface.
 *
 * Providers change pricing and break constantly. Swapping one out must never
 * require touching business logic — only a new class implementing this contract.
 */
interface EngineAdapter
{
    /** Machine key: chatgpt | perplexity | gemini | google_aio */
    public function key(): string;

    public function label(): string;

    /**
     * Execute one prompt and return a normalized payload:
     *
     *   [
     *     'answer'    => string,   // the full answer text
     *     'citations' => [ ['url' => string, 'context' => string|null], ... ],
     *     'cost_usd'  => float,
     *   ]
     */
    public function run(string $prompt, array $options = []): array;
}
