<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Log;
use Monolog\Handler\TestHandler;

beforeEach(function () {
    config([
        'logging.channels.http' => ['driver' => 'monolog', 'handler' => TestHandler::class],
        'http-logger.log_channel' => 'http',
    ]);
});

/**
 * @return array<int, string>
 */
function httpLogMessages(): array
{
    /** @var TestHandler $handler */
    $handler = Log::channel('http')->getLogger()->getHandlers()[0];

    return array_map(fn ($record) => $record->message, $handler->getRecords());
}

it('journalise les requêtes non-GET', function () {
    $this->postJson('/forgot-password', ['email' => 'inconnu@example.com']);

    expect(httpLogMessages())->toHaveCount(1)
        ->and(httpLogMessages()[0])->toStartWith('POST /forgot-password')
        ->toContain('inconnu@example.com');
});

it('ne journalise pas les requêtes GET', function () {
    $this->getJson('/up');

    expect(httpLogMessages())->toBeEmpty();
});

it('masque les mots de passe et le token de réinitialisation', function () {
    $this->postJson('/reset-password', [
        'email' => 'jean@example.com',
        'token' => 'token-secret',
        'password' => 'MotDePasseSecret1!',
        'password_confirmation' => 'MotDePasseSecret1!',
        'current_password' => 'AncienSecret1!',
    ]);

    expect(httpLogMessages()[0])
        ->toContain('jean@example.com')
        ->not->toContain('token-secret')
        ->not->toContain('MotDePasseSecret1!')
        ->not->toContain('AncienSecret1!');
});

it('masque les en-têtes sensibles', function () {
    $this->withHeaders([
        'Authorization' => 'Bearer secret-bearer',
        'Cookie' => 'gestionrta_session=secret-session',
        'X-XSRF-TOKEN' => 'secret-xsrf',
    ])->withBasicAuth('xml-user', 'secret-basic')
        ->postJson('/forgot-password', ['email' => 'inconnu@example.com']);

    expect(httpLogMessages()[0])
        ->not->toContain('secret-bearer')
        ->not->toContain('secret-session')
        ->not->toContain('secret-xsrf')
        ->not->toContain('secret-basic');
});
