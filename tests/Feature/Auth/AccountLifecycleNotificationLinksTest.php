<?php

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Shagalni\Shared\Models\User;
use Shagalni\Shared\Notifications\AccountDeletionRequested;
use Shagalni\Shared\Notifications\AccountReactivationRequested;

test('account lifecycle notifications send signed links to their named routes', function () {
    Notification::fake();
    $backofficeHost = parse_url(route('dashboard'), PHP_URL_HOST);

    $deletionUser = User::factory()->create(['deletion_requested_at' => now()]);
    $reactivationUser = User::factory()->deactivated()->create();
    $deletionUrl = URL::temporarySignedRoute(
        'account-deletion.cancel',
        $deletionUser->deletion_requested_at->copy()->addDays(30),
        ['user' => $deletionUser->getRouteKey(), 'requested' => $deletionUser->deletion_requested_at->getTimestamp()],
    );
    $reactivationUrl = URL::temporarySignedRoute(
        'account-reactivation.confirm',
        now()->addHours(24),
        ['user' => $reactivationUser->getRouteKey(), 'token' => 'single-use-token'],
    );

    expect(new AccountDeletionRequested($deletionUrl))
        ->toBeInstanceOf(ShouldQueue::class)
        ->and((new AccountDeletionRequested($deletionUrl))->tries)->toBe(3)
        ->and(new AccountReactivationRequested($reactivationUrl))
        ->toBeInstanceOf(ShouldQueue::class)
        ->and((new AccountReactivationRequested($reactivationUrl))->tries)->toBe(3);

    $deletionUser->notify(new AccountDeletionRequested($deletionUrl));
    $reactivationUser->notify(new AccountReactivationRequested($reactivationUrl));

    Notification::assertSentTo($deletionUser, AccountDeletionRequested::class, function ($notification) use ($deletionUser, &$deletionUrl) {
        expect($notification->toMail($deletionUser)->actionUrl)->toBe($deletionUrl);

        return true;
    });

    Notification::assertSentTo($reactivationUser, AccountReactivationRequested::class, function ($notification) use ($reactivationUser, &$reactivationUrl) {
        expect($notification->toMail($reactivationUser)->actionUrl)->toBe($reactivationUrl);

        return true;
    });

    $deletionUrl = (string) $deletionUrl;
    $reactivationUrl = (string) $reactivationUrl;

    expect(parse_url($deletionUrl, PHP_URL_HOST))->toBe($backofficeHost)
        ->and(parse_url($reactivationUrl, PHP_URL_HOST))->toBe($backofficeHost)
        ->and(parse_url($deletionUrl, PHP_URL_PATH))
        ->toBe(parse_url(route('account-deletion.cancel', [
            'user' => $deletionUser->getRouteKey(),
            'requested' => $deletionUser->deletion_requested_at->getTimestamp(),
        ]), PHP_URL_PATH))
        ->and(URL::hasValidSignature(Request::create($deletionUrl)))
        ->toBeTrue()
        ->and(parse_url($reactivationUrl, PHP_URL_PATH))
        ->toBe(parse_url(route('account-reactivation.confirm', [
            'user' => $reactivationUser->getRouteKey(),
            'token' => 'single-use-token',
        ]), PHP_URL_PATH))
        ->and(URL::hasValidSignature(Request::create($reactivationUrl)))
        ->toBeTrue();
});
