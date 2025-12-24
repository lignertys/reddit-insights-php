<?php

namespace RedditInsights\Exceptions;

/**
 * Exception thrown when API returns an error
 */
class ApiException extends RedditInsightsException
{
    public function __construct(string $message, ?int $statusCode = null, ?array $response = null)
    {
        parent::__construct($message, $statusCode, $response);
    }
}

