<?php

use HelgeSverre\Snov\Requests\EmailWarmup\GetGlobalInboxFilterTagRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\GetListOfWarmUpCampaignsRequest;
use HelgeSverre\Snov\Requests\EmailWarmup\UpdateGlobalInboxFilterTagRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('lists warm-up campaigns and manages global inbox filter tag', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        GetListOfWarmUpCampaignsRequest::class => new SnovFixture('emailWarmup/getListOfWarmUpCampaigns'),
        GetGlobalInboxFilterTagRequest::class => new SnovFixture('emailWarmup/getGlobalInboxFilterTag'),
        UpdateGlobalInboxFilterTagRequest::class => new SnovFixture('emailWarmup/updateGlobalInboxFilterTag'),
    ]);

    $listResponse = $this->snov->emailWarmup()->getListOfWarmUpCampaigns();
    expect($listResponse->status())->toBe(200)
        ->and($listResponse->json('success'))->toBeTrue()
        ->and($listResponse->json('data'))->toBeArray();

    $tagResponse = $this->snov->emailWarmup()->getGlobalInboxFilterTag();
    expect($tagResponse->status())->toBe(200)
        ->and($tagResponse->json('success'))->toBeTrue();

    $updateResponse = $this->snov->emailWarmup()->updateGlobalInboxFilterTag(
        enabled: false,
        tag: null,
        placement: 'body',
    );
    expect($updateResponse->status())->toBe(200)
        ->and($updateResponse->json('data.enabled'))->toBeFalse();
});
