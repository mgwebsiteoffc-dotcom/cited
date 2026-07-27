<?php

namespace App\Services;

use App\Models\Project;

/**
 * Pulls brand mentions, list positions and sentiment out of an answer.
 *
 * Deliberately deterministic-first: a regex/alias pass handles the vast
 * majority of cases at zero marginal cost. An LLM disambiguation pass is only
 * worth adding for genuinely ambiguous brand names (e.g. "Plum", "Boat"),
 * because at ~800 runs/month per project the LLM cost is what erodes margin.
 */
class MentionExtractor
{
    public function extract(string $answer, Project $project): array
    {
        $entities = [];

        foreach ($project->allAliases() as $alias) {
            $entities[] = ['name' => $project->brand_name, 'alias' => $alias, 'is_brand' => true];
        }

        foreach ($project->competitors as $competitor) {
            foreach ($competitor->allAliases() as $alias) {
                $entities[] = [
                    'name'          => $competitor->name,
                    'alias'         => $alias,
                    'is_brand'      => false,
                    'competitor_id' => $competitor->id,
                ];
            }
        }

        $lines = preg_split('/\r\n|\r|\n/', $answer) ?: [];
        $found = [];

        foreach ($entities as $entity) {
            $alias = trim($entity['alias']);

            if ($alias === '') {
                continue;
            }

            $pattern = '/(?<![\p{L}\p{N}])'.preg_quote($alias, '/').'(?![\p{L}\p{N}])/iu';

            if (! preg_match($pattern, $answer)) {
                continue;
            }

            $key = mb_strtolower($entity['name']);

            // Keep the earliest/strongest hit if several aliases match.
            if (isset($found[$key])) {
                continue;
            }

            $found[$key] = [
                'entity_name'   => $entity['name'],
                'is_brand'      => $entity['is_brand'],
                'competitor_id' => $entity['competitor_id'] ?? null,
                'position'      => $this->position($lines, $pattern),
                'sentiment'     => $this->sentiment($answer, $pattern),
                'rationale'     => null,
            ];
        }

        return array_values($found);
    }

    /**
     * Position in an ordered recommendation list. Returns null for prose
     * answers — reporting a fake position is worse than reporting none.
     */
    protected function position(array $lines, string $pattern): ?int
    {
        $counter = 0;

        foreach ($lines as $line) {
            $trimmed = trim($line);

            if ($trimmed === '') {
                continue;
            }

            $isListItem = (bool) preg_match('/^(\d+[\.\)]|[-*•])\s+/u', $trimmed);

            if ($isListItem) {
                $counter++;

                if (preg_match($pattern, $trimmed)) {
                    return $counter;
                }
            }
        }

        return null;
    }

    /**
     * Sentiment from the sentence surrounding the mention. Rubric-driven and
     * auditable — every score can be traced back to matched terms.
     */
    protected function sentiment(string $answer, string $pattern): string
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', $answer) ?: [];
        $context = '';

        foreach ($sentences as $s) {
            if (preg_match($pattern, $s)) {
                $context .= ' '.$s;
            }
        }

        if (trim($context) === '') {
            return 'neutral';
        }

        $positive = ['best', 'top', 'excellent', 'great', 'recommended', 'popular', 'leading',
            'trusted', 'favourite', 'favorite', 'strong', 'reliable', 'effective', 'affordable',
            'value for money', 'high quality', 'well reviewed', 'preferred'];

        $negative = ['worst', 'poor', 'avoid', 'expensive', 'disappointing', 'inferior',
            'complaints', 'issues', 'lacks', 'limited', 'not recommended', 'overpriced',
            'mixed reviews', 'concerns', 'drawback'];

        $ctx = mb_strtolower($context);
        $score = 0;

        foreach ($positive as $w) {
            $score += substr_count($ctx, $w);
        }

        foreach ($negative as $w) {
            $score -= substr_count($ctx, $w) * 2; // negatives weigh heavier
        }

        return $score > 0 ? 'positive' : ($score < 0 ? 'negative' : 'neutral');
    }
}
