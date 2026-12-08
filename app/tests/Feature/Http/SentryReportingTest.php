<?php

use Illuminate\Support\Facades\Route;
use Sentry\ClientBuilder;
use Sentry\Event;
use Sentry\SentrySdk;
use Sentry\State\Hub;
use Sentry\State\HubInterface;
use Sentry\Transport\Result;
use Sentry\Transport\ResultStatus;
use Sentry\Transport\TransportInterface;

/**
 * In-memory transport: proves an event was built and handed to the SDK without
 * any network call (and without a real DSN).
 */
function fakeSentryTransport(): TransportInterface
{
    return new class implements TransportInterface
    {
        /** @var Event[] */
        public array $events = [];

        public function send(Event $event): Result
        {
            $this->events[] = $event;

            return new Result(ResultStatus::success(), $event);
        }

        public function close(?int $timeout = null): Result
        {
            return new Result(ResultStatus::success());
        }
    };
}

function bindFakeSentry(TransportInterface $transport): void
{
    $client = ClientBuilder::create([
        'dsn' => 'https://public@example.com/1',
        'default_integrations' => false,
    ])->setTransport($transport)->getClient();

    SentrySdk::setCurrentHub(new Hub($client));
}

beforeEach(function () {
    $this->originalHub = app(HubInterface::class);

    Route::get('/__sentry/probe', function () {
        throw new RuntimeException('sentry test error');
    });
});

afterEach(function () {
    SentrySdk::setCurrentHub($this->originalHub);
});

test('an unhandled exception is captured by Sentry', function () {
    $transport = fakeSentryTransport();
    bindFakeSentry($transport);

    $this->get('/__sentry/probe')->assertStatus(500);

    expect($transport->events)->not->toBeEmpty();

    $event = $transport->events[0];
    $exceptions = $event->getExceptions();

    expect($exceptions)->not->toBeEmpty()
        ->and($exceptions[0]->getValue())->toBe('sentry test error');
});

test('the captured event carries no user PII by default', function () {
    $transport = fakeSentryTransport();
    bindFakeSentry($transport);

    $this->get('/__sentry/probe')->assertStatus(500);

    $event = $transport->events[0];

    expect($event->getUser())->toBeNull()
        // send_default_pii is false in config/sentry.php, so the SDK does not
        // attach cookies, auth headers, or the user's IP.
        ->and(config('sentry.send_default_pii'))->toBeFalse()
        ->and(app(HubInterface::class)->getClient()->getOptions()->shouldSendDefaultPii())->toBeFalse();
});

test('with no DSN the configured Sentry client has no destination', function () {
    expect(config('sentry.dsn'))->toBeNull()
        ->and(app(HubInterface::class)->getClient()->getOptions()->getDsn())->toBeNull();

    $this->get('/__sentry/probe')->assertStatus(500);
});

test('the error handler still renders a 500 page when Sentry is active', function () {
    bindFakeSentry(fakeSentryTransport());

    config(['app.debug' => false]);

    $this->get('/__sentry/probe')
        ->assertStatus(500)
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});
