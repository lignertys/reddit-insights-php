<?php

namespace RedditInsights\Exceptions;

use Exception;

/**
 * Base exception for Reddit Insights SDK
 */
class RedditInsightsException extends Exception
{
    protected ?int $statusCode;
    protected ?array $response;

    public function __construct(
        string $message,
        ?int $statusCode = null,
        ?array $response = null
    ) {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->response = $response;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getResponse(): ?array
    {
        return $this->response;
    }
}

