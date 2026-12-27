<?php

namespace HelgeSverre\Snov\Requests\EmailVerifier;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetEmailVerificationResultRequest extends Request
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
        return '/v2/email-verification/result';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'task_hash' => $this->taskHash,
        ], fn (mixed $value): bool => $value !== null);
    }
}
