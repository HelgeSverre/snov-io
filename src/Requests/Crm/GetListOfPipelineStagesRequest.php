<?php

namespace HelgeSverre\Snov\Requests\Crm;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetListOfPipelineStagesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $pipelineId  Unique identifier of the pipeline whose stages you want to retrieve.
     */
    public function __construct(
        protected string|int $pipelineId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/pipelines/{$this->pipelineId}/stages";
    }
}
