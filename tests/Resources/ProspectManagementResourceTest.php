<?php

use HelgeSverre\Snov\Requests\ProspectManagement\AddProspectToListRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\AddTagsToProspectRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\CreateNewProspectListRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectByEmailRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectByIDRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\FindProspectsCustomFieldsRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\RemoveTagsFromProspectRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\SeeUserListsRequest;
use HelgeSverre\Snov\Requests\ProspectManagement\ViewProspectsInListRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('manages prospect lists, prospects, and tags', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        SeeUserListsRequest::class => new SnovFixture('prospectManagement/seeUserLists'),
        FindProspectsCustomFieldsRequest::class => new SnovFixture('prospectManagement/findProspectsCustomFields'),
        CreateNewProspectListRequest::class => new SnovFixture('prospectManagement/createNewProspectList'),
        AddProspectToListRequest::class => new SnovFixture('prospectManagement/addProspectToList'),
        ViewProspectsInListRequest::class => new SnovFixture('prospectManagement/viewProspectsInList'),
        FindProspectByEmailRequest::class => new SnovFixture('prospectManagement/findProspectByEmail'),
        FindProspectByIDRequest::class => new SnovFixture('prospectManagement/findProspectByID'),
        AddTagsToProspectRequest::class => new SnovFixture('prospectManagement/addTagsToProspect'),
        RemoveTagsFromProspectRequest::class => new SnovFixture('prospectManagement/removeTagsFromProspect'),
    ]);

    $lists = $this->snov->prospectManagement()->seeUserLists();
    expect($lists->status())->toBe(200)->and($lists->json())->toBeArray();

    $customFields = $this->snov->prospectManagement()->findProspectsCustomFields();
    expect($customFields->status())->toBe(200)->and($customFields->json())->toBeArray();

    $createdList = $this->snov->prospectManagement()->createNewProspectList(name: 'SDK Fixture Test List');
    expect($createdList->status())->toBe(200)->and($createdList->json('success'))->toBeTrue();

    $listId = $createdList->json('data.id');

    $addedProspect = $this->snov->prospectManagement()->addProspectToList(
        email: 'helge.sverre+fixturetest@gmail.com',
        fullName: 'Helge Sverre',
        firstName: 'Helge',
        lastName: 'Sverre',
        country: 'Norway',
        position: 'Developer',
        companyName: 'Test Co',
        updateContact: true,
        createDuplicates: false,
        listId: $listId,
    );
    expect($addedProspect->status())->toBe(200)->and($addedProspect->json('success'))->toBeTrue();

    $prospectId = $addedProspect->json('id');

    $inList = $this->snov->prospectManagement()->viewProspectsInList(listId: $listId, page: 1, perPage: 10);
    expect($inList->status())->toBe(200)->and($inList->json('success'))->toBeTrue();

    $byEmail = $this->snov->prospectManagement()->findProspectByEmail(email: 'helge.sverre+fixturetest@gmail.com');
    expect($byEmail->status())->toBe(200)->and($byEmail->json('success'))->toBeTrue();

    $byId = $this->snov->prospectManagement()->findProspectByID(id: $prospectId);
    expect($byId->status())->toBe(200)->and($byId->json('data.id'))->toBe($prospectId);

    $tagged = $this->snov->prospectManagement()->addTagsToProspect(prospectId: $prospectId, tags: ['sdk-fixture']);
    expect($tagged->status())->toBe(200)
        ->and($tagged->json('success'))->toBeTrue()
        ->and($tagged->json('data.tags'))->toContain('sdk-fixture');

    $untagged = $this->snov->prospectManagement()->removeTagsFromProspect(prospectId: $prospectId, tags: ['sdk-fixture']);
    expect($untagged->status())->toBe(200)
        ->and($untagged->json('success'))->toBeTrue()
        ->and($untagged->json('data.tags'))->not->toContain('sdk-fixture');
});
