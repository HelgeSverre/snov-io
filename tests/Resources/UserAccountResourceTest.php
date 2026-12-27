<?php

use HelgeSverre\Snov\Requests\UserAccount\CheckUserBalanceRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('checks user balance', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        CheckUserBalanceRequest::class => new SnovFixture('userAccount/checkUserBalance'),
    ]);

    $response = $this->snov->userAccount()->checkUserBalance();

    MockClient::global()->assertSent(CheckUserBalanceRequest::class);

    expect($response->status())->toBe(200)
        ->and($response->json('success'))->toBeTrue()
        ->and($response->json('data.balance'))->toBeString()
        ->and($response->json('data.teamwork'))->toBeBool();
});
