<?php

namespace HelgeSverre\Snov\Requests\EmailWarmup;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetGlobalInboxFilterTagRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct()
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/warm-up/inbox-filter-tag';
    }
}
