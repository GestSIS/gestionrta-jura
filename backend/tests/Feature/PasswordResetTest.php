<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

it('encode l\'email dans le lien de réinitialisation', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'jean+rta@example.com']);

    $this->postJson('/forgot-password', ['email' => $user->email])->assertSuccessful();

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $url = $notification->toMail($user)->actionUrl;
        parse_str(Str::after($url, '?'), $query);

        expect($url)->toContain('/#/reset-mdp?')
            ->and($query['email'])->toBe('jean+rta@example.com')
            ->and($query['token'])->toBe($notification->token);

        return true;
    });
});

it('réinitialise le mot de passe avec un token valide', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->postJson('/forgot-password', ['email' => $user->email])->assertSuccessful();

    $token = null;
    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
        $token = $notification->token;

        return true;
    });

    $this->postJson('/reset-password', [
        'email' => $user->email,
        'token' => $token,
        'password' => 'NouveauMdp123!',
        'password_confirmation' => 'NouveauMdp123!',
    ])->assertSuccessful();

    expect(Hash::check('NouveauMdp123!', $user->fresh()->password))->toBeTrue();
});

it('renvoie une erreur sur email avec un token invalide', function () {
    $user = User::factory()->create();

    $this->postJson('/reset-password', [
        'email' => $user->email,
        'token' => 'invalide',
        'password' => 'NouveauMdp123!',
        'password_confirmation' => 'NouveauMdp123!',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('accepte un lien de réinitialisation pendant 4 heures', function (int $minutes, bool $isValid) {
    $user = User::factory()->create();
    $token = Password::createToken($user);

    $this->travel($minutes)->minutes();

    $response = $this->postJson('/reset-password', [
        'email' => $user->email,
        'token' => $token,
        'password' => 'NouveauMdp123!',
        'password_confirmation' => 'NouveauMdp123!',
    ]);

    $isValid ? $response->assertSuccessful() : $response->assertUnprocessable()->assertJsonValidationErrors('email');
})->with([
    'après 3h59' => [239, true],
    'après 4h01' => [241, false],
]);

it('refuse un mot de passe invalide lors de la réinitialisation', function (string $password, string $confirmation) {
    $user = User::factory()->create();
    $originalHash = $user->password;

    $this->postJson('/reset-password', [
        'email' => $user->email,
        'token' => Password::createToken($user),
        'password' => $password,
        'password_confirmation' => $confirmation,
    ])->assertUnprocessable()->assertJsonValidationErrors('password');

    expect($user->fresh()->password)->toBe($originalHash);
})->with([
    'trop court (11 caractères)' => ['Abcdefgh12!', 'Abcdefgh12!'],
    'vide' => ['', ''],
    'confirmation différente' => ['NouveauMdp123!', 'AutreMdp123!'],
    'confirmation absente' => ['NouveauMdp123!', ''],
]);

it('accepte un mot de passe de 12 caractères exactement', function () {
    $user = User::factory()->create();

    $this->postJson('/reset-password', [
        'email' => $user->email,
        'token' => Password::createToken($user),
        'password' => 'abcdefghijkl',
        'password_confirmation' => 'abcdefghijkl',
    ])->assertSuccessful();
});
