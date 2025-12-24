<?php

namespace RedditInsights\Exceptions;

/**
 * Exception thrown when authentication fails
 */
class AuthenticationException extends RedditInsightsException
{
    public function __construct(string $message, ?array $response = null)
    {
        parent::__construct($message, 401, $response);
    }
}

