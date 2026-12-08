<?php

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Event;

test('the health endpoint reports the application as up', function () {
    $this->get('/up')
        ->assertOk()
        ->assertSee('Application up');
});

test('the health endpoint answers JSON for monitors that ask for it', function () {
    $this->getJson('/up')
        ->assertOk()
        ->assertExactJson(['status' => 'up']);
});

test('the health check actually queries the database', function () {
    // The listener in AppServiceProvider opens a PDO connection; if it were
    // missing, /up would stay green while every page 500s.
    $checked = false;

    Event::listen(DiagnosingHealth::class, function () use (&$checked) {
        $checked = true;
    });

    $this->getJson('/up')->assertOk();

    expect($checked)->toBeTrue();
});

test('the health endpoint turns red when the probe throws', function () {
    config(['app.debug' => false]);

    Event::listen(DiagnosingHealth::class, function () {
        throw new RuntimeException('database unavailable');
    });

    $this->getJson('/up')
        ->assertStatus(500)
        ->assertExactJson(['status' => 'down']);
});

test('the health endpoint is reachable during maintenance mode', function () {
    $this->artisan('down');

    try {
        $this->getJson('/up')->assertOk();
    } finally {
        $this->artisan('up');
    }
});

test('the health endpoint is not throttled by the public limiter', function () {
    // Uptime monitors poll every minute from a small set of addresses; the
    // public limiter (300/min per IP) must not be charged for that.
    foreach (range(1, 5) as $attempt) {
        $this->getJson('/up')->assertOk();
    }
});
