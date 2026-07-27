<?php

namespace App\Services\Analytics;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

/**
 * Thin GA4 Data API v1beta client.
 *
 * Uses the REST endpoint with a service-account bearer token rather than the
 * official gRPC SDK — same data, a fraction of the dependency weight, and it
 * runs on shared hosting where the grpc extension is usually unavailable.
 */
class Ga4Client
{
    protected const SCOPE = 'https://www.googleapis.com/auth/analytics.readonly';

    public function __construct(protected array $credentials) {}

    public static function fromJson(string|array $json): self
    {
        $creds = is_array($json) ? $json : json_decode($json, true);

        if (! is_array($creds) || empty($creds['client_email'])) {
            throw new \InvalidArgumentException('Invalid GA4 service-account JSON.');
        }

        return new self($creds);
    }

    protected function token(): string
    {
        $sa = new ServiceAccountCredentials(self::SCOPE, $this->credentials);
        $token = $sa->fetchAuthToken();

        if (empty($token['access_token'])) {
            throw new \RuntimeException('Could not obtain a GA4 access token.');
        }

        return $token['access_token'];
    }

    /**
     * Run a report against the GA4 Data API.
     *
     * @return array<int, array{dimensions: array<string,string>, metrics: array<string,float>}>
     */
    public function runReport(string $propertyId, array $body): array
    {
        $response = Http::withToken($this->token())
            ->timeout(60)
            ->retry(2, 1500, throw: false)
            ->post("https://analyticsdata.googleapis.com/v1beta/properties/{$propertyId}:runReport", $body);

        if ($response->failed()) {
            throw new \RuntimeException('GA4 API error: '.$response->status().' '.$response->body());
        }

        return $this->normalize($response->json());
    }

    protected function normalize(array $json): array
    {
        $dimHeaders = array_column($json['dimensionHeaders'] ?? [], 'name');
        $metHeaders = array_column($json['metricHeaders'] ?? [], 'name');

        $rows = [];

        foreach ($json['rows'] ?? [] as $row) {
            $dims = [];
            foreach ($row['dimensionValues'] ?? [] as $i => $v) {
                $dims[$dimHeaders[$i] ?? $i] = $v['value'] ?? '';
            }

            $mets = [];
            foreach ($row['metricValues'] ?? [] as $i => $v) {
                $mets[$metHeaders[$i] ?? $i] = (float) ($v['value'] ?? 0);
            }

            $rows[] = ['dimensions' => $dims, 'metrics' => $mets];
        }

        return $rows;
    }

    /** Cheap credential/permission check used by the "Test connection" button. */
    public function verify(string $propertyId): bool
    {
        $this->runReport($propertyId, [
            'dateRanges' => [['startDate' => '7daysAgo', 'endDate' => 'today']],
            'metrics'    => [['name' => 'sessions']],
            'limit'      => 1,
        ]);

        return true;
    }
}
