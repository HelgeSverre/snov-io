<p align="center"><img src="./art/header.png"></p>

# Laravel Client for Snov.io

[![Latest Version on Packagist](https://flat.badgen.net/packagist/v/helgesverre/snov-io)](https://packagist.org/packages/helgesverre/snov-io)
[![Total Downloads](https://flat.badgen.net/packagist/dt/helgesverre/snov-io)](https://packagist.org/packages/helgesverre/snov-io)

The Snov.io Laravel Client enables Laravel applications to interact with the [Snov.io API (v2)](https://snov.io/api).

## Installation

You can install the package via composer:

```bash
composer require helgesverre/snov-io
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="snov-io"
```

This is the contents of the published config file:

```php
return [
    'client_id' => env('SNOV_CLIENT_ID'),
    'client_secret' => env('SNOV_CLIENT_SECRET'),
];
```

## Usage

### Creating an authenticated client

```php
use HelgeSverre\Snov\Requests\EmailFinder\CheckNumberOfAvailableEmailsRequest;
use HelgeSverre\Snov\Snov;

// Instantiate the client
$snov = new Snov(
    clientId: config('snov-io.client_id'),
    clientSecret: config('snov-io.client_secret'),
);

// Authenticate the client
$snov->authenticate($snov->getAccessToken());

// Call the API with a request
$snov->send(new CheckNumberOfAvailableEmailsRequest(
    domain: 'snov.io',
));
```

Creating an authenticated client is only necessary if you want to use the client to send individual requests manually.
If you use the resource methods on the `Snov` class, the client will be authenticated automatically.

```php
$snov = new Snov(
    clientId: config('snov-io.client_id'),
    clientSecret: config('snov-io.client_secret'),
);

// No need to authenticate the client, the resource method will do it automatically
$snov->emailFinder()->checkNumberOfAvailableEmails(
    domain: 'snov.io',
);
```

### Using the Facade

You can also use the Facade to access all Snov.io API resources:

```php
use HelgeSverre\Snov\Facades\Snov;

Snov::campaigns();
Snov::crm();
Snov::emailAccount();
Snov::emailFinder();
Snov::emailVerifier();
Snov::emailWarmup();
Snov::prospectManagement();
Snov::userAccount();
Snov::webhooks();
```

### Resource: Email Finder

Snov.io v2 finder & enrichment endpoints use an asynchronous `start` → `result` flow:

```php
// Domain Search
$start = Snov::emailFinder()->startDomainSearch(domain: 'snov.io');
$result = Snov::emailFinder()->getDomainSearchResult(taskHash: $start->json('meta.task_hash'));

Snov::emailFinder()->startDomainSearchProspects(domain: 'snov.io', positions: ['CEO'], page: 1);
Snov::emailFinder()->getDomainSearchProspectsResult(taskHash: $taskHash);
Snov::emailFinder()->startDomainSearchProspectsEmails(prospectHash: $prospectHash);
Snov::emailFinder()->getDomainSearchProspectsEmailsResult(taskHash: $taskHash);
Snov::emailFinder()->startDomainSearchEmails(domain: 'snov.io');
Snov::emailFinder()->getDomainSearchEmailsResult(taskHash: $taskHash);
Snov::emailFinder()->startDomainSearchGenericContacts(domain: 'snov.io');
Snov::emailFinder()->getDomainSearchGenericContactsResult(taskHash: $taskHash);

// Database Search
Snov::emailFinder()->startDatabaseSearchProspects(filters: [...], page: 1);
Snov::emailFinder()->getDatabaseSearchProspectsResult(taskHash: $taskHash);
Snov::emailFinder()->startDatabaseSearchProspectsEmails(taskHash: $taskHash);
Snov::emailFinder()->getDatabaseSearchProspectsEmailsResult(taskHash: $taskHash);
Snov::emailFinder()->startDatabaseSearchCompanies(filters: [...], page: 1);
Snov::emailFinder()->getDatabaseSearchCompaniesResult(taskHash: $taskHash);

// Direct & Enrichment Lookups
Snov::emailFinder()->checkNumberOfAvailableEmails(domain: 'snov.io');
Snov::emailFinder()->startEmailsByDomainByName(rows: [['first_name' => 'John', 'last_name' => 'Doe', 'domain' => 'snov.io']]);
Snov::emailFinder()->getEmailsByDomainByNameResult(taskHash: $taskHash);
Snov::emailFinder()->startCompanyDomainByName(names: ['Snov.io']);
Snov::emailFinder()->getCompanyDomainByNameResult(taskHash: $taskHash);
Snov::emailFinder()->startLinkedInProfilesByURLs(urls: ['https://www.linkedin.com/in/example']);
Snov::emailFinder()->getLinkedInProfilesByURLsResult(taskHash: $taskHash);
Snov::emailFinder()->enrichPersonProfileFromEmail(email: 'john@snov.io');
```

### Resource: Email Verifier

```php
$start = Snov::emailVerifier()->startEmailVerification(emails: ['john@snov.io']);
$result = Snov::emailVerifier()->getEmailVerificationResult(taskHash: $start->json('data.task_hash'));
```

### Resource: Email Account

```php
Snov::emailAccount()->getAListOfAllEmailAccounts();
Snov::emailAccount()->addNewEmailAccount(senderName: 'John', emailFrom: 'john@example.com', password: 'secret', smtp: [...]);
Snov::emailAccount()->updateEmailAccount(id: $accountId, senderName: 'John Doe');
Snov::emailAccount()->deleteEmailAccount(id: $accountId);
Snov::emailAccount()->checkSenderSMTPIMAPStatus(senderAccountId: $accountId);
```

### Resource: Email Warmup

```php
Snov::emailWarmup()->getListOfWarmUpCampaigns(page: 1, perPage: 20);
Snov::emailWarmup()->createWarmUpCampaign(emailAccountId: $accountId, strategy: 'progressive', perDay: 50);
Snov::emailWarmup()->getWarmUpCampaignInfo(id: $warmUpId);
Snov::emailWarmup()->updateWarmUpCampaign(id: $warmUpId, replyRate: 30);
Snov::emailWarmup()->deleteWarmUpCampaign(id: $warmUpId);
Snov::emailWarmup()->getWarmUpStatistics(id: $warmUpId, period: 'last_7_days');
Snov::emailWarmup()->getGlobalInboxFilterTag();
Snov::emailWarmup()->updateGlobalInboxFilterTag(enabled: true, tag: 'warmup', placement: 'subject');
```

### Resource: Campaigns

```php
// Campaign Management
Snov::campaigns()->viewAllCampaigns();
Snov::campaigns()->createCampaign(title: 'Q1 Outreach', priority: 'normal', emailAccounts: [$accountId]);
Snov::campaigns()->getCampaignInfo(campaignId: $campaignId);
Snov::campaigns()->updateCampaign(campaignId: $campaignId, title: 'Updated Outreach');
Snov::campaigns()->changeCampaignState(campaignId: $campaignId, action: 'start');
Snov::campaigns()->deleteCampaign(campaignId: $campaignId);
Snov::campaigns()->viewAllSchedules();

// Email Step Content
Snov::campaigns()->createEmailStepContent(campaignId: $campaignId, stepId: $stepId, subject: 'Hello', body: '<p>Hi!</p>');
Snov::campaigns()->getEmailStepContent(campaignId: $campaignId, stepId: $stepId, contentId: $contentId);
Snov::campaigns()->updateEmailStepContent(campaignId: $campaignId, stepId: $stepId, contentId: $contentId, plainText: false);
Snov::campaigns()->deleteEmailStepContent(campaignId: $campaignId, stepId: $stepId, contentId: $contentId);

// Recipients & Do-not-email Lists
Snov::campaigns()->checkRecipientStatus(campaignId: $campaignId, emails: ['john@example.com']);
Snov::campaigns()->changeRecipientsStatus(email: 'john@example.com', campaignId: $campaignId, status: 'Paused');
Snov::campaigns()->moveRecipientsToAStep(campaignId: $campaignId, stepRef: 'step_1', emails: ['john@example.com']);
Snov::campaigns()->seeListOfCompletedProspects(campaignId: $campaignId);
Snov::campaigns()->viewAllDoNotEmailLists();
Snov::campaigns()->createADoNotEmailList(name: 'Unsubscribed');
Snov::campaigns()->addItemsToADoNotEmailList(listId: $listId, items: ['spam@example.com']);
Snov::campaigns()->deleteItemsFromADoNotEmailList(listId: $listId, items: ['spam@example.com']);
Snov::campaigns()->viewItemsOfADoNotEmailList(listId: $listId, page: 1, perPage: 50);
Snov::campaigns()->deleteADoNotEmailList(listId: $listId);

// Analytics & Reporting
Snov::campaigns()->getCampaignAnalytics(dateFrom: '2026-12-01', dateTo: '2026-12-27', campaignId: $campaignId);
Snov::campaigns()->viewCampaignProgress(campaignId: $campaignId);
Snov::campaigns()->getCampaignRecipientsActivityReport(campaignId: $campaignId, offset: 0, limit: 100);
Snov::campaigns()->viewSentEmails(campaignId: $campaignId, offset: 0);
Snov::campaigns()->getInfoAboutCampaignOpens(campaignId: $campaignId, offset: 0);
Snov::campaigns()->checkLinkClicks(campaignId: $campaignId, offset: 0);
Snov::campaigns()->seeAllCampaignReplies(campaignId: $campaignId, offset: 0);
Snov::campaigns()->seeCampaignEmailReplies(campaignId: $campaignId, offset: 0);
```

### Resource: Prospect Management

```php
Snov::prospectManagement()->addProspectToList(
    email: 'john@example.com',
    fullName: 'John Doe',
    firstName: 'John',
    lastName: 'Doe',
    phones: ['+18882073333'],
    country: 'United States',
    locality: 'New York',
    position: 'CTO',
    companyName: 'Example Inc.',
    companySite: 'https://example.com',
    updateContact: true,
    createDuplicates: false,
    customFields: ['specialization' => 'Engineering'],
    socialLinks: ['linkedIn' => 'https://www.linkedin.com/in/johndoe'],
    listId: $listId,
);
Snov::prospectManagement()->findProspectByID(id: $prospectId);
Snov::prospectManagement()->findProspectByEmail(email: 'john@example.com');
Snov::prospectManagement()->addTagsToProspect(prospectId: $prospectId, tags: ['vip']);
Snov::prospectManagement()->removeTagsFromProspect(prospectId: $prospectId, tags: ['vip']);
Snov::prospectManagement()->findProspectsCustomFields();
Snov::prospectManagement()->seeUserLists();
Snov::prospectManagement()->viewProspectsInList(listId: $listId, page: 1, perPage: 100);
Snov::prospectManagement()->createNewProspectList(name: 'Leads');
```

### Resource: CRM

```php
Snov::crm()->getListOfPipelines();
Snov::crm()->getListOfPipelineStages(pipelineId: $pipelineId);
```

### Resource: User Account

```php
Snov::userAccount()->checkUserBalance();
```

### Resource: Webhooks

```php
Snov::webhooks()->listAllWebhooks();
Snov::webhooks()->addWebhook(eventObject: 'campaign_email', eventAction: 'sent', endpointUrl: 'https://example.com/webhook');
Snov::webhooks()->changeWebhookStatus(webhookId: $webhookId, status: 'active');
Snov::webhooks()->deleteAWebhook(webhookId: $webhookId);
```

## Development

Snov.io does not have an API specification publicly available, however their API docs are structured and can be
scraped to generate `api.json`, which is used to auto-generate the Request and Resource classes in this SDK.

### Code generation

Run code generation with the composer script `codegen` using this command:

```shell
composer codegen
```

Which runs these tasks:

```shell
# Generate the API spec from https://snov.io/api
php ./bin/generate.php

# Generate the Resource and Request classes from api.json
php ./bin/codegen.php

# Format the generated code
composer format
```

## Upgrading from v1 to v2

`v2.0.0` updates the SDK to cover Snov.io's v2 API (85 endpoints across 9 resources):

- `Snov::dripCampaigns()` has been renamed and expanded to `Snov::campaigns()`.
- Domain Search, Email Finder, LinkedIn Profile Enrichment, and Email Verifier now use Snov.io's async v2 `start*()` → `get*Result()` methods.
- `Snov::webhooks()->changeWebhookStatus()` and `deleteAWebhook()` now take `$webhookId` as the first argument.
- New resources added: `Snov::emailAccount()`, `Snov::emailWarmup()`, and `Snov::crm()`.

See [CHANGELOG.md](CHANGELOG.md) for the full list of changes.

## Changelog

Please see [CHANGELOG.md](CHANGELOG.md) for more information on what has changed recently.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
