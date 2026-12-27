<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetEmailsByDomainByNameResultRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  mixed  $taskHash  Unique request ID you received from the previous request.
     */
    public function __construct(
        protected mixed $taskHash = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/emails-by-domain-by-name/result';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'task_hash' => $this->taskHash,
        ], fn (mixed $value): bool => $value !== null);
    }
}
