<?php

use HelgeSverre\Snov\Requests\Webhooks\AddWebhookRequest;
use HelgeSverre\Snov\Requests\Webhooks\ChangeWebhookStatusRequest;
use HelgeSverre\Snov\Requests\Webhooks\DeleteAWebhookRequest;
use HelgeSverre\Snov\Requests\Webhooks\ListAllWebhooksRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('lists, adds, updates, and deletes webhooks', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        ListAllWebhooksRequest::class => new SnovFixture('webhooks/listAllWebhooks'),
        AddWebhookRequest::class => new SnovFixture('webhooks/addWebhook'),
        ChangeWebhookStatusRequest::class => new SnovFixture('webhooks/changeWebhookStatus'),
        DeleteAWebhookRequest::class => new SnovFixture('webhooks/deleteAWebhook'),
    ]);

    $list = $this->snov->webhooks()->listAllWebhooks();
    expect($list->status())->toBe(200)->and($list->json('data'))->toBeArray();

    $added = $this->snov->webhooks()->addWebhook(
        eventObject: 'campaign_email',
        eventAction: 'sent',
        endpointUrl: 'https://example.com/snov-fixture-test',
    );
    expect($added->status())->toBe(200)
        ->and($added->json('data.status'))->toBe('active');

    $webhookId = $added->json('data.id');

    $updated = $this->snov->webhooks()->changeWebhookStatus(
        webhookId: $webhookId,
        status: 'deactivated',
    );
    expect($updated->status())->toBe(200)
        ->and($updated->json('data.status'))->toBe('deactivated');

    $deleted = $this->snov->webhooks()->deleteAWebhook(webhookId: $webhookId);
    expect($deleted->status())->toBe(200)
        ->and($deleted->json('data.success'))->toBeTrue();
});
