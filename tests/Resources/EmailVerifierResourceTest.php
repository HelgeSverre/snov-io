<?php

use HelgeSverre\Snov\Requests\EmailVerifier\GetEmailVerificationResultRequest;
use HelgeSverre\Snov\Requests\EmailVerifier\StartEmailVerificationRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('starts and retrieves v2 email verification results', function () {
    $recording = ! file_exists(__DIR__.'/../Fixtures/Saloon/emailVerifier/getEmailVerificationResult.json');

    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        StartEmailVerificationRequest::class => new SnovFixture('emailVerifier/startEmailVerification'),
        GetEmailVerificationResultRequest::class => new SnovFixture('emailVerifier/getEmailVerificationResult'),
    ]);

    $start = $this->snov->emailVerifier()->startEmailVerification(
        emails: ['helge.sverre+verifyfixture@gmail.com'],
    );

    expect($start->status())->toBe(202)
        ->and($start->json('data.task_hash'))->toBeString();

    if ($recording) {
        sleep(2);
    }

    $result = $this->snov->emailVerifier()->getEmailVerificationResult(
        taskHash: $start->json('data.task_hash'),
    );

    expect($result->status())->toBe(200)
        ->and($result->json('data.0.email'))->toBe('helge.sverre+verifyfixture@gmail.com');
});
