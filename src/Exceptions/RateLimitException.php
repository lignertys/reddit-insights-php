<?php

namespace RedditInsights\Exceptions;

/**
 * Exception thrown when rate limit is exceeded
 */
class RateLimitException extends RedditInsightsException
{
    public function __construct(string $message, ?array $response = null)
    {
        parent::__construct($message, 429, $response);
    }
}

