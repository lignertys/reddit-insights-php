<?php

namespace RedditInsights;

use RedditInsights\Exceptions\RedditInsightsException;
use RedditInsights\Exceptions\AuthenticationException;
use RedditInsights\Exceptions\RateLimitException;
use RedditInsights\Exceptions\ValidationException;
use RedditInsights\Exceptions\ApiException;

/**
 * Reddit Insights API Client
 */
class RedditInsightsClient
{
    private const DEFAULT_BASE_URL = 'https://reddit-insights.com';
    private const DEFAULT_TIMEOUT = 30;

    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(
        string $apiKey,
        ?string $baseUrl = null,
        int $timeout = self::DEFAULT_TIMEOUT
    ) {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/');
        $this->timeout = $timeout;
    }

    private function request(string $method, string $endpoint, array $options = []): array
    {
        $url = $this->baseUrl . $endpoint;

        if (isset($options['params']) && !empty($options['params'])) {
            $url .= '?' . http_build_query($options['params']);
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
                'User-Agent: reddit-insights-php/1.0.0',
            ],
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if (isset($options['body'])) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($options['body']));
            }
        }

        $response = curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new RedditInsightsException('Request failed: ' . $error);
        }

        return $this->handleResponse($response, $statusCode);
    }

    private function handleResponse(string $response, int $statusCode): array
    {
        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Invalid JSON response', $statusCode);
        }

        if ($statusCode === 401) {
            throw new AuthenticationException($data['error'] ?? 'Authentication failed', $data);
        } elseif ($statusCode === 429) {
            throw new RateLimitException($data['error'] ?? 'Rate limit exceeded', $data);
        } elseif ($statusCode === 400) {
            throw new ValidationException($data['error'] ?? 'Validation error', $data);
        } elseif ($statusCode >= 400) {
            throw new ApiException($data['error'] ?? 'API error', $statusCode, $data);
        }

        return $data;
    }

    public function semanticSearch(string $query, int $limit = 20): array
    {
        return $this->request('POST', '/api/v1/search/semantic', [
            'body' => ['query' => $query, 'limit' => $limit],
        ]);
    }

    public function vectorSearch(
        string $query,
        int $limit = 30,
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        $body = ['query' => $query, 'limit' => $limit];
        if ($startDate) $body['start_date'] = $startDate;
        if ($endDate) $body['end_date'] = $endDate;
        return $this->request('POST', '/api/v1/search/vector', ['body' => $body]);
    }

    public function getTrends(
        ?string $startDate = null,
        ?string $endDate = null,
        int $limit = 20
    ): array {
        $body = ['limit' => $limit];
        if ($startDate) $body['start_date'] = $startDate;
        if ($endDate) $body['end_date'] = $endDate;
        return $this->request('POST', '/api/v1/trends', ['body' => $body]);
    }

    // Sonar Management (FREE endpoints)

    public function listSonars(): array
    {
        return $this->request('GET', '/api/v1/sonars');
    }

    public function createSonar(array $options): array
    {
        return $this->request('POST', '/api/v1/sonars', [
            'body' => [
                'name' => $options['name'],
                'query' => $options['query'],
                'description' => $options['description'] ?? null,
                'schedule' => $options['schedule'] ?? 'daily',
                'triggers' => $options['triggers'] ?? null,
                'notifyEmail' => $options['notifyEmail'] ?? true,
                'notifySlack' => $options['notifySlack'] ?? false,
                'slackWebhook' => $options['slackWebhook'] ?? null,
            ],
        ]);
    }

    public function getSonarExecutions(string $sonarId, int $limit = 50, int $offset = 0): array
    {
        return $this->request('GET', "/api/v1/sonars/{$sonarId}/executions", [
            'params' => ['limit' => $limit, 'offset' => $offset],
        ]);
    }

    public function getExecutionDetail(string $executionId): array
    {
        return $this->request('GET', "/api/v1/sonars/executions/{$executionId}");
    }
}

