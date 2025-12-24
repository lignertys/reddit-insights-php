# Reddit Insights PHP SDK

Official PHP SDK for the Reddit Insights API. Analyze Reddit conversations with AI-powered semantic search.

## Requirements

- PHP 8.0 or higher
- cURL extension
- JSON extension

## Installation

```bash
composer require reddit-insights/reddit-insights-php
```

## Quick Start

```php
<?php

require_once 'vendor/autoload.php';

use RedditInsights\RedditInsightsClient;

// Initialize the client
$client = new RedditInsightsClient('YOUR_API_KEY');

// Semantic search
$results = $client->semanticSearch(
    'What do young people complain about banking apps?',
    20
);
print_r($results);

// Vector search with date filters
$results = $client->vectorSearch(
    'electric vehicle charging',
    30,
    '2025-01-01',
    '2025-01-31'
);

// Get trending topics
$trends = $client->getTrends('2025-01-01', '2025-01-31', 20);
```

## Sonar Management (FREE Endpoints)

Sonars allow you to monitor Reddit conversations and receive alerts.

```php
// List all sonars
$sonars = $client->listSonars();

// Create a new sonar
$sonar = $client->createSonar([
    'name' => 'Product Feedback Monitor',
    'query' => 'What do users think about our product?',
    'description' => 'Track product feedback',
    'schedule' => 'daily',
    'triggers' => [
        'keywords' => ['bug', 'issue', 'problem'],
        'sentiment' => 'negative',
        'minNewPosts' => 5,
    ],
    'notifyEmail' => true,
]);

// Get sonar execution history
$executions = $client->getSonarExecutions('sonar_123', 50, 0);

// Get detailed execution results
$detail = $client->getExecutionDetail('exec_789');
```

## API Reference

### Constructor

```php
new RedditInsightsClient(
    string $apiKey,
    ?string $baseUrl = 'https://reddit-insights.com',
    int $timeout = 30
)
```

### Methods

| Method | Description | Quota |
|--------|-------------|-------|
| `semanticSearch($query, $limit)` | AI-powered semantic search | Uses quota |
| `vectorSearch($query, $limit, $startDate, $endDate)` | Vector similarity search | Uses quota |
| `getTrends($startDate, $endDate, $limit)` | Get trending topics | Uses quota |
| `listSonars()` | List all sonars | FREE |
| `createSonar($options)` | Create a new sonar | FREE |
| `getSonarExecutions($sonarId, $limit, $offset)` | Get execution history | FREE |
| `getExecutionDetail($executionId)` | Get execution details | FREE |

## Error Handling

```php
use RedditInsights\RedditInsightsClient;
use RedditInsights\Exceptions\AuthenticationException;
use RedditInsights\Exceptions\RateLimitException;
use RedditInsights\Exceptions\ValidationException;
use RedditInsights\Exceptions\ApiException;

$client = new RedditInsightsClient('YOUR_API_KEY');

try {
    $results = $client->semanticSearch('test query');
} catch (AuthenticationException $e) {
    echo 'Invalid API key';
} catch (RateLimitException $e) {
    echo 'Rate limit exceeded';
} catch (ValidationException $e) {
    echo 'Invalid request: ' . $e->getMessage();
} catch (ApiException $e) {
    echo 'API error: ' . $e->getMessage();
}
```

## Rate Limits

| Tier | Limit |
|------|-------|
| Free | 100 requests/hour |
| Pro | 10,000 requests/month |
| Enterprise | Unlimited |

## License

MIT License

## Support

For support, please visit https://reddit-insights.com or contact support@reddit-insights.com.

