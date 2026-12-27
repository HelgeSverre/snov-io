<?php

use HelgeSverre\Snov\Requests\Campaigns\AddItemsToADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\CreateADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\DeleteItemsFromADoNotEmailListRequest;
use HelgeSverre\Snov\Requests\Campaigns\GetCampaignAnalyticsRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllCampaignsRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllDoNotEmailListsRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewAllSchedulesRequest;
use HelgeSverre\Snov\Requests\Campaigns\ViewItemsOfADoNotEmailListRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('lists campaigns, schedules, analytics, and manages do-not-email lists', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        ViewAllCampaignsRequest::class => new SnovFixture('campaigns/viewAllCampaigns'),
        ViewAllSchedulesRequest::class => new SnovFixture('campaigns/viewAllSchedules'),
        ViewAllDoNotEmailListsRequest::class => new SnovFixture('campaigns/viewAllDoNotEmailLists'),
        GetCampaignAnalyticsRequest::class => new SnovFixture('campaigns/getCampaignAnalytics'),
        CreateADoNotEmailListRequest::class => new SnovFixture('campaigns/createADoNotEmailList'),
        AddItemsToADoNotEmailListRequest::class => new SnovFixture('campaigns/addItemsToADoNotEmailList'),
        ViewItemsOfADoNotEmailListRequest::class => new SnovFixture('campaigns/viewItemsOfADoNotEmailList'),
        DeleteItemsFromADoNotEmailListRequest::class => new SnovFixture('campaigns/deleteItemsFromADoNotEmailList'),
        DeleteADoNotEmailListRequest::class => new SnovFixture('campaigns/deleteADoNotEmailList'),
    ]);

    expect($this->snov->campaigns()->viewAllCampaigns()->status())->toBe(200);
    expect($this->snov->campaigns()->viewAllSchedules()->status())->toBe(200);
    expect($this->snov->campaigns()->viewAllDoNotEmailLists()->status())->toBe(200);

    $analytics = $this->snov->campaigns()->getCampaignAnalytics(
        dateFrom: '2026-12-01',
        dateTo: '2026-12-27',
    );
    expect($analytics->status())->toBe(200);

    $created = $this->snov->campaigns()->createADoNotEmailList(name: 'SDK Fixture DNE');
    expect($created->status())->toBe(201);
    $listId = $created->json('data.list_id');

    $added = $this->snov->campaigns()->addItemsToADoNotEmailList(
        listId: $listId,
        items: ['helge.sverre+dnefixture@gmail.com'],
    );
    expect($added->status())->toBe(200)
        ->and($added->json('data.added'))->toContain('helge.sverre+dnefixture@gmail.com');

    $items = $this->snov->campaigns()->viewItemsOfADoNotEmailList(listId: $listId, page: 1, perPage: 10);
    expect($items->status())->toBe(200)
        ->and($items->json('meta.total'))->toBe(1);

    $removed = $this->snov->campaigns()->deleteItemsFromADoNotEmailList(
        listId: $listId,
        items: ['helge.sverre+dnefixture@gmail.com'],
    );
    expect($removed->status())->toBe(200)
        ->and($removed->json('data.deleted'))->toContain('helge.sverre+dnefixture@gmail.com');

    $deleted = $this->snov->campaigns()->deleteADoNotEmailList(listId: $listId);
    expect($deleted->status())->toBe(204);
});
