<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartDomainSearchGenericContactsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $domain  Company’s domain name for which you want to find generic emails. For example, "snov.io".
     */
    public function __construct(
        protected mixed $domain = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/domain-search/generic-contacts/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'domain' => $this->domain,
        ], fn (mixed $value): bool => $value !== null);
    }
}
