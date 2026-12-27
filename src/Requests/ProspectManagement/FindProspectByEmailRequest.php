<?php

namespace HelgeSverre\Snov\Requests\ProspectManagement;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class FindProspectByEmailRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $email  The prospect’s email address.
     */
    public function __construct(
        protected mixed $email = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/get-prospects-by-email';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'email' => $this->email,
        ], fn (mixed $value): bool => $value !== null);
    }
}
