<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class StartDomainSearchProspectsEmailsRequest extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string|int  $prospectHash  The prospect_hash path parameter.
     */
    public function __construct(
        protected string|int $prospectHash,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/domain-search/prospects/search-emails/start/{$this->prospectHash}";
    }
}
