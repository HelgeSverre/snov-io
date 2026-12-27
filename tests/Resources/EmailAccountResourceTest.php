<?php

use HelgeSverre\Snov\Requests\EmailAccount\GetAListOfAllEmailAccountsRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('lists all email accounts', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        GetAListOfAllEmailAccountsRequest::class => new SnovFixture('emailAccount/getAListOfAllEmailAccounts'),
    ]);

    $response = $this->snov->emailAccount()->getAListOfAllEmailAccounts();

    expect($response->status())->toBe(200)
        ->and($response->json('data'))->toBeArray();
});
