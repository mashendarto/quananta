<?php

use App\Data\DTOs\ApiResponse;

test('success response carries data, message and defaults to HTTP 200', function () {
    $response = ApiResponse::success(['id' => 1], 'Berhasil', ['total' => 1]);

    expect($response->success)->toBeTrue()
        ->and($response->data)->toBe(['id' => 1])
        ->and($response->message)->toBe('Berhasil')
        ->and($response->meta)->toBe(['total' => 1])
        ->and($response->getStatusCode())->toBe(200);
});

test('error response defaults to HTTP 400 and carries errors', function () {
    $response = ApiResponse::error('Gagal', ['field' => ['wajib diisi']]);

    expect($response->success)->toBeFalse()
        ->and($response->message)->toBe('Gagal')
        ->and($response->errors)->toBe(['field' => ['wajib diisi']])
        ->and($response->getStatusCode())->toBe(400);
});

test('factory helpers carry their conventional status codes', function () {
    expect(ApiResponse::validationError(['email' => ['tidak valid']])->getStatusCode())->toBe(422)
        ->and(ApiResponse::notFound()->getStatusCode())->toBe(404)
        ->and(ApiResponse::unauthorized()->getStatusCode())->toBe(401)
        ->and(ApiResponse::forbidden()->getStatusCode())->toBe(403);
});

test('toArray omits null fields', function () {
    $array = ApiResponse::success('payload')->toArray();

    expect($array)->toHaveKeys(['success', 'data'])
        ->not->toHaveKey('message')
        ->not->toHaveKey('errors')
        ->and($array['success'])->toBeTrue()
        ->and($array['data'])->toBe('payload');
});

test('toArray includes errors and meta for error responses', function () {
    $array = ApiResponse::error('Gagal', ['a' => ['b']], 422)->toArray();

    expect($array)->toHaveKeys(['success', 'message', 'errors', 'meta'])
        ->and($array['meta']['status_code'])->toBe(422);
});
