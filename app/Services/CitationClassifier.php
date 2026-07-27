<?php

namespace App\Services;

/**
 * Maps a cited URL to a "surface bucket".
 *
 * This taxonomy is the heart of the product. Research across 226 Indian brands
 * found only ~4.1% of AI citations point at the brand's own domain — the other
 * ~96% sit on marketplaces, Reddit, YouTube and review sites. Knowing WHICH
 * bucket a citation belongs to is what turns a dashboard into a work order.
 */
class CitationClassifier
{
    /** India-weighted domain map. Extend per vertical as you learn. */
    protected const MAP = [
        'marketplace' => [
            'amazon.in', 'amazon.com', 'flipkart.com', 'nykaa.com', 'myntra.com',
            'ajio.com', 'meesho.com', 'tatacliq.com', 'jiomart.com', 'bigbasket.com',
            'blinkit.com', 'zepto.com', 'purplle.com', 'firstcry.com', 'pharmeasy.in',
            'netmeds.com', '1mg.com', 'apollopharmacy.in', 'snapdeal.com', 'shopclues.com',
        ],
        'community' => [
            'reddit.com', 'quora.com', 'stackoverflow.com', 'stackexchange.com',
            'news.ycombinator.com', 'discord.com', 'x.com', 'twitter.com',
            'threads.net', 'facebook.com', 'linkedin.com', 'medium.com', 'substack.com',
        ],
        'video' => [
            'youtube.com', 'youtu.be', 'vimeo.com', 'instagram.com', 'tiktok.com',
        ],
        'review' => [
            'g2.com', 'capterra.com', 'trustpilot.com', 'trustradius.com',
            'mouthshut.com', 'justdial.com', 'sitejabber.com', 'producthunt.com',
            'zomato.com', 'swiggy.com', 'tripadvisor.in', 'tripadvisor.com',
            'ambitionbox.com', 'glassdoor.co.in',
        ],
        'editorial' => [
            'healthline.com', 'wikipedia.org', 'forbes.com', 'nytimes.com',
            'indianexpress.com', 'timesofindia.indiatimes.com', 'hindustantimes.com',
            'economictimes.indiatimes.com', 'livemint.com', 'thehindu.com',
            'vogue.in', 'cosmopolitan.in', 'femina.in', 'ndtv.com', 'news18.com',
            'business-standard.com', 'moneycontrol.com', 'yourstory.com', 'inc42.com',
        ],
        'directory' => [
            'indiamart.com', 'sulekha.com', 'yellowpages.in', 'clutch.co',
            'crunchbase.com', 'zaubacorp.com', 'tofler.in', 'google.com',
        ],
    ];

    /** Buckets the brand can realistically act on within 30–60 days. */
    protected const INFLUENCEABLE = ['owned', 'marketplace', 'community', 'video', 'review'];

    public function domain(string $url): string
    {
        $host = parse_url(trim($url), PHP_URL_HOST) ?: '';
        $host = strtolower($host);

        return preg_replace('/^www\./', '', $host) ?: 'unknown';
    }

    /**
     * @param  string  $url        the cited URL
     * @param  string|null  $ownedDomain  the project's own domain
     */
    public function bucket(string $url, ?string $ownedDomain = null): string
    {
        $domain = $this->domain($url);

        if ($ownedDomain) {
            $owned = preg_replace('/^www\./', '', strtolower(trim($ownedDomain)));
            if ($owned && ($domain === $owned || str_ends_with($domain, '.'.$owned))) {
                return 'owned';
            }
        }

        foreach (self::MAP as $bucket => $domains) {
            foreach ($domains as $d) {
                if ($domain === $d || str_ends_with($domain, '.'.$d)) {
                    return $bucket;
                }
            }
        }

        return 'other';
    }

    public function isInfluenceable(string $bucket): bool
    {
        return in_array($bucket, self::INFLUENCEABLE, true);
    }

    public function classify(string $url, ?string $ownedDomain = null): array
    {
        $bucket = $this->bucket($url, $ownedDomain);

        return [
            'domain'           => $this->domain($url),
            'surface_bucket'   => $bucket,
            'is_influenceable' => $this->isInfluenceable($bucket),
        ];
    }
}
