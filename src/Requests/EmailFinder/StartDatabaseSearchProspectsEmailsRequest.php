<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class StartDatabaseSearchProspectsEmailsRequest extends Request
{
    protected Method $method = Method::POST;

    /**
     * @param  string|int  $taskHash  The task_hash path parameter.
     */
    public function __construct(
        protected string|int $taskHash,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/database-search/prospects/search-emails/start/{$this->taskHash}";
    }
}
