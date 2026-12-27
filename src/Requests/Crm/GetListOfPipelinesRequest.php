<?php

namespace HelgeSverre\Snov\Requests\Crm;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetListOfPipelinesRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct()
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/pipelines';
    }
}
