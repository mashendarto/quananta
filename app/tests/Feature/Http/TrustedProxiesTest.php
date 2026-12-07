<?php

use App\Support\TrustedProxies;

test('an unset or empty value trusts no proxy', function () {
    expect(TrustedProxies::parse(null))->toBeNull()
        ->and(TrustedProxies::parse(''))->toBeNull()
        ->and(TrustedProxies::parse('   '))->toBeNull()
        ->and(TrustedProxies::parse(',, ,'))->toBeNull();
});

test('a star trusts any proxy', function () {
    expect(TrustedProxies::parse('*'))->toBe('*')
        ->and(TrustedProxies::parse(' * '))->toBe('*');
});

test('a single address is returned as-is', function () {
    expect(TrustedProxies::parse('10.0.0.1'))->toBe(['10.0.0.1'])
        ->and(TrustedProxies::parse('10.0.0.0/8'))->toBe(['10.0.0.0/8']);
});

test('a comma-separated list is trimmed and empty entries dropped', function () {
    expect(TrustedProxies::parse(' 10.0.0.1 , 192.168.0.0/16 ,, '))
        ->toBe(['10.0.0.1', '192.168.0.0/16']);
});

test('a trusted proxy forwarding https makes the request secure', function () {
    // phpunit.xml sets TRUSTED_PROXIES=127.0.0.1, which is where the test client
    // connects from, so this header is believed and HSTS is sent.
    $response = $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
        ->withHeaders(['X-Forwarded-Proto' => 'https'])
        ->get('/');

    expect($response->headers->get('Strict-Transport-Security'))->toContain('max-age=31536000');
});

test('a forwarded header from an untrusted address is ignored', function () {
    // Anyone can send X-Forwarded-Proto. If an arbitrary client could turn it
    // into a "secure" request, HSTS and secure cookies would be attacker
    // controlled; only the configured proxies may do so.
    $response = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
        ->withHeaders(['X-Forwarded-Proto' => 'https'])
        ->get('/');

    expect($response->headers->get('Strict-Transport-Security'))->toBeNull();
});
