<?php

use HelgeSverre\Snov\Requests\Crm\GetListOfPipelinesRequest;
use HelgeSverre\Snov\Requests\Crm\GetListOfPipelineStagesRequest;
use HelgeSverre\Snov\Snov;
use HelgeSverre\Snov\Tests\Fixtures\SnovFixture;
use Saloon\Http\Faking\MockClient;

beforeEach(function () {
    $this->snov = new Snov(
        clientId: config('snov-io.client_id') ?? 'test-client-id',
        clientSecret: config('snov-io.client_secret') ?? 'test-client-secret',
    );
});

it('lists pipelines and pipeline stages', function () {
    MockClient::global([
        '*oauth/access_token' => new SnovFixture('auth/accessToken'),
        GetListOfPipelinesRequest::class => new SnovFixture('crm/getListOfPipelines'),
        GetListOfPipelineStagesRequest::class => new SnovFixture('crm/getListOfPipelineStages'),
    ]);

    $pipelinesResponse = $this->snov->crm()->getListOfPipelines();

    expect($pipelinesResponse->status())->toBe(200)
        ->and($pipelinesResponse->json('data'))->toBeArray()->not->toBeEmpty();

    $pipelineId = $pipelinesResponse->json('data.0.id');

    $stagesResponse = $this->snov->crm()->getListOfPipelineStages(pipelineId: $pipelineId);

    expect($stagesResponse->status())->toBe(200)
        ->and($stagesResponse->json('data'))->toBeArray()->not->toBeEmpty();
});
