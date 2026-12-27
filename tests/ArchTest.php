<?php

use HelgeSverre\Snov\Requests\Campaigns\CheckRecipientStatusRequest;
use HelgeSverre\Snov\Requests\Campaigns\UpdateEmailStepContentRequest;
use HelgeSverre\Snov\Requests\EmailFinder\GetDomainSearchResultRequest;
use HelgeSverre\Snov\Requests\EmailVerifier\StartEmailVerificationRequest;
use HelgeSverre\Snov\Requests\Webhooks\ChangeWebhookStatusRequest;
use HelgeSverre\Snov\Requests\Webhooks\DeleteAWebhookRequest;
use HelgeSverre\Snov\Snov;
use Saloon\Contracts\Body\HasBody;
use Saloon\Http\BaseResource;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

it('can test', fn () => expect(true)->toBeTrue());

it('will not use debugging functions')->expect(['dd', 'dump', 'ray'])->each->not->toBeUsed();

it('All resource classes extend the base resource')
    ->expect('HelgeSverre\Snov\Resources')
    ->classes()
    ->toExtend(BaseResource::class);

it('All request classes extend the saloon request class')
    ->expect('HelgeSverre\Snov\Requests')
    ->classes()
    ->toExtend(Request::class);

it('All request classes using HasJsonBody implement HasBody', function () {
    $requestFiles = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(__DIR__.'/../src/Requests', FilesystemIterator::SKIP_DOTS)
    );

    $checked = 0;

    foreach ($requestFiles as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        $relative = str_replace(
            [__DIR__.'/../src/Requests/', '.php', '/'],
            ['', '', '\\'],
            $file->getPathname()
        );
        $class = "HelgeSverre\\Snov\\Requests\\{$relative}";

        $reflection = new ReflectionClass($class);
        $traits = $reflection->getTraitNames();

        if (in_array(HasJsonBody::class, $traits, true)) {
            expect($reflection->implementsInterface(HasBody::class))
                ->toBeTrue("{$class} uses HasJsonBody without implementing HasBody");
        }

        $checked++;
    }

    expect($checked)->toBeGreaterThan(80);
});

it('interpolates path parameters and sends v2 requests cleanly', function () {
    $mockClient = new MockClient([
        UpdateEmailStepContentRequest::class => MockResponse::make(['success' => true], 200),
        GetDomainSearchResultRequest::class => MockResponse::make(['status' => 'completed'], 200),
        StartEmailVerificationRequest::class => MockResponse::make(['data' => ['task_hash' => 'abc']], 200),
        CheckRecipientStatusRequest::class => MockResponse::make(['data' => []], 200),
        ChangeWebhookStatusRequest::class => MockResponse::make(['data' => ['status' => 'active']], 200),
        DeleteAWebhookRequest::class => MockResponse::make(['success' => true], 200),
    ]);

    $snov = (new Snov('client-id', 'client-secret'))->withMockClient($mockClient);

    // PATCH with path params, colliding `body` param, and falsy values preserved
    $updateRequest = new UpdateEmailStepContentRequest(
        campaignId: 42,
        stepId: 7,
        contentId: 3,
        subject: 'Hello',
        body: '<p>Hi!</p>',
        plainText: false,
        listId: 0,
    );
    $snov->send($updateRequest);
    expect($updateRequest->resolveEndpoint())->toBe('/v2/campaigns/42/steps/7/content/3')
        ->and($updateRequest->body()->all())->toBe([
            'subject' => 'Hello',
            'body' => '<p>Hi!</p>',
            'plain_text' => false,
            'list_id' => 0,
        ]);

    // GET with path param
    $domainResult = new GetDomainSearchResultRequest(taskHash: 'hash123');
    $snov->send($domainResult);
    expect($domainResult->resolveEndpoint())->toBe('/v2/domain-search/result/hash123');

    // POST JSON body
    $verifyRequest = new StartEmailVerificationRequest(emails: ['a@example.com']);
    $snov->send($verifyRequest);
    expect($verifyRequest->resolveEndpoint())->toBe('/v2/email-verification/start')
        ->and($verifyRequest->body()->all())->toBe(['emails' => ['a@example.com']]);

    // GET with path param + query param
    $recipientStatus = new CheckRecipientStatusRequest(campaignId: 99, emails: ['a@example.com']);
    $snov->send($recipientStatus);
    expect($recipientStatus->resolveEndpoint())->toBe('/v2/campaigns/99/recipient')
        ->and($recipientStatus->query()->all())->toBe(['emails' => ['a@example.com']]);

    // PUT & DELETE webhook with webhookId path param
    $changeWebhook = new ChangeWebhookStatusRequest(webhookId: 14, status: 'active');
    $snov->send($changeWebhook);
    expect($changeWebhook->resolveEndpoint())->toBe('/v2/webhooks/14')
        ->and($changeWebhook->body()->all())->toBe(['status' => 'active']);

    $deleteWebhook = new DeleteAWebhookRequest(webhookId: 14);
    $snov->send($deleteWebhook);
    expect($deleteWebhook->resolveEndpoint())->toBe('/v2/webhooks/14');
});
