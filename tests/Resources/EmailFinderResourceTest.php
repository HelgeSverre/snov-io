<?php

use HelgeSverre\Snov\Requests\EmailFinder\CheckNumberOfAvailableEmailsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\EnrichPersonProfileFromEmailRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetCompanyDomainByNameResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDatabaseSearchCompaniesResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchProspectsResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetEmailsByDomainByNameResultRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartCompanyDomainByNameRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDatabaseSearchCompaniesRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchProspectsRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartDomainSearchRequest;
use HelgeSverre\Snov\Requests\EmailFinder\StartEmailsByDomainByNameRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('runs synchronous and async v2 email finder endpoints', function () {
    $recording = ! file_exists(__DIR__.'/../Fixtures/Saloon/emailFinder/getDomainSearchResult.json');

    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        CheckNumberOfAvailableEmailsRequest::class => new SnovFixture('emailFinder/checkNumberOfAvailableEmails'),
        EnrichPersonProfileFromEmailRequest::class => new SnovFixture('emailFinder/enrichPersonProfileFromEmail'),
        StartDomainSearchRequest::class => new SnovFixture('emailFinder/startDomainSearch'),
        GetDomainSearchResultRequest::class => new SnovFixture('emailFinder/getDomainSearchResult'),
        StartDomainSearchProspectsRequest::class => new SnovFixture('emailFinder/startDomainSearchProspects'),
        GetDomainSearchProspectsResultRequest::class => new SnovFixture('emailFinder/getDomainSearchProspectsResult'),
        StartDatabaseSearchCompaniesRequest::class => new SnovFixture('emailFinder/startDatabaseSearchCompanies'),
        GetDatabaseSearchCompaniesResultRequest::class => new SnovFixture('emailFinder/getDatabaseSearchCompaniesResult'),
        StartCompanyDomainByNameRequest::class => new SnovFixture('emailFinder/startCompanyDomainByName'),
        GetCompanyDomainByNameResultRequest::class => new SnovFixture('emailFinder/getCompanyDomainByNameResult'),
        StartEmailsByDomainByNameRequest::class => new SnovFixture('emailFinder/startEmailsByDomainByName'),
        GetEmailsByDomainByNameResultRequest::class => new SnovFixture('emailFinder/getEmailsByDomainByNameResult'),
    ]);

    $count = $this->snov->emailFinder()->checkNumberOfAvailableEmails(domain: 'snov.io');
    expect($count->status())->toBe(200)
        ->and($count->json('success'))->toBeTrue()
        ->and($count->json('result'))->toBeInt();

    $profile = $this->snov->emailFinder()->enrichPersonProfileFromEmail(email: 'helge.sverre+fixturetest@gmail.com');
    expect($profile->status())->toBe(200);

    $dsStart = $this->snov->emailFinder()->startDomainSearch(domain: 'snov.io');
    expect($dsStart->status())->toBe(202);

    $dspStart = $this->snov->emailFinder()->startDomainSearchProspects(domain: 'snov.io', positions: ['CEO'], page: 1);
    expect($dspStart->status())->toBe(202);

    $dbcStart = $this->snov->emailFinder()->startDatabaseSearchCompanies(
        filters: ['company' => ['name' => ['include' => ['Snov.io']]]],
        page: 1,
    );
    expect($dbcStart->status())->toBe(202);

    $cdnStart = $this->snov->emailFinder()->startCompanyDomainByName(names: ['Snov.io']);
    expect($cdnStart->status())->toBe(202);

    $ebnStart = $this->snov->emailFinder()->startEmailsByDomainByName(
        rows: [['first_name' => 'Oleksii', 'last_name' => 'Kratko', 'domain' => 'snov.io']],
    );
    expect($ebnStart->status())->toBe(202);

    if ($recording) {
        sleep(2);
    }

    $dsResult = $this->snov->emailFinder()->getDomainSearchResult(taskHash: $dsStart->json('meta.task_hash'));
    expect($dsResult->status())->toBe(200)
        ->and($dsResult->json('data.website'))->toBe('snov.io');

    $dspResult = $this->snov->emailFinder()->getDomainSearchProspectsResult(taskHash: $dspStart->json('meta.task_hash'));
    expect($dspResult->status())->toBe(200);

    $dbcResult = $this->snov->emailFinder()->getDatabaseSearchCompaniesResult(taskHash: $dbcStart->json('meta.task_hash'));
    expect($dbcResult->status())->toBe(200)
        ->and($dbcResult->json('data.companies'))->toBeArray();

    $cdnResult = $this->snov->emailFinder()->getCompanyDomainByNameResult(taskHash: $cdnStart->json('data.task_hash'));
    expect($cdnResult->status())->toBe(200)
        ->and($cdnResult->json('data.0.result.domain'))->toBe('snov.io');

    $ebnResult = $this->snov->emailFinder()->getEmailsByDomainByNameResult(taskHash: $ebnStart->json('data.task_hash'));
    expect($ebnResult->status())->toBe(200);
});
