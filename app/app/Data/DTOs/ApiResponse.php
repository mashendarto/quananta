<?php

namespace App\Data\DTOs;

/**
 * Standardized API response DTO.
 *
 * @template T
 */
readonly class ApiResponse
{
    /**
     * @param  T|null  $data
     */
    public function __construct(
        public bool $success,
        public ?string $message = null,
        public mixed $data = null,
        public ?array $errors = null,
        public ?array $meta = null,
    ) {}

    /**
     * Create a successful response.
     *
     * @template T
     * @param  T|null  $data
     * @return ApiResponse<T>
     */
    public static function success(mixed $data = null, ?string $message = null, ?array $meta = null): self
    {
        return new self(
            success: true,
            message: $message,
            data: $data,
            meta: $meta,
        );
    }

    /**
     * Create an error response.
     */
    public static function error(string $message, ?array $errors = null, int $statusCode = 400): self
    {
        return new self(
            success: false,
            message: $message,
            errors: $errors,
            meta: ['status_code' => $statusCode],
        );
    }

    /**
     * Create a validation error response.
     */
    public static function validationError(array $errors, string $message = 'Validation failed'): self
    {
        return new self(
            success: false,
            message: $message,
            errors: $errors,
            meta: ['status_code' => 422],
        );
    }

    /**
     * Create a not found response.
     */
    public static function notFound(string $message = 'Resource not found'): self
    {
        return new self(
            success: false,
            message: $message,
            meta: ['status_code' => 404],
        );
    }

    /**
     * Create an unauthorized response.
     */
    public static function unauthorized(string $message = 'Unauthorized'): self
    {
        return new self(
            success: false,
            message: $message,
            meta: ['status_code' => 401],
        );
    }

    /**
     * Create a forbidden response.
     */
    public static function forbidden(string $message = 'Forbidden'): self
    {
        return new self(
            success: false,
            message: $message,
            meta: ['status_code' => 403],
        );
    }

    /**
     * Convert to array for JSON response.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $response = [
            'success' => $this->success,
        ];

        if ($this->message !== null) {
            $response['message'] = $this->message;
        }

        if ($this->data !== null) {
            $response['data'] = $this->data;
        }

        if ($this->errors !== null) {
            $response['errors'] = $this->errors;
        }

        if ($this->meta !== null) {
            $response['meta'] = $this->meta;
        }

        return $response;
    }

    /**
     * Get HTTP status code from meta.
     */
    public function getStatusCode(): int
    {
        return $this->meta['status_code'] ?? ($this->success ? 200 : 400);
    }
}