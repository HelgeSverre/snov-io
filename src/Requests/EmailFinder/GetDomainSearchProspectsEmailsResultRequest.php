<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetDomainSearchProspectsEmailsResultRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $taskHash  The task_hash path parameter.
     */
    public function __construct(
        protected string|int $taskHash,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/domain-search/prospects/search-emails/result/{$this->taskHash}";
    }
}
