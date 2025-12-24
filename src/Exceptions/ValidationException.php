<?php

namespace RedditInsights\Exceptions;

/**
 * Exception thrown when request validation fails
 */
class ValidationException extends RedditInsightsException
{
    public function __construct(string $message, ?array $response = null)
    {
        parent::__construct($message, 400, $response);
    }
}

