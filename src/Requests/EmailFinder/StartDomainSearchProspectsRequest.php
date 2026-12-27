<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartDomainSearchProspectsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $domain  The domain name you want to find prospect profiles for. For example, "snov.io".
     * @param  mixed  $positions  Use this parameter to filter prospects by job position, for example, "Software Developer". To filter by multiple positions, input an array of necessary positions, separated by a comma.You can filter by up to 10 positions per request.
     * @param  mixed  $page  Page number that contains prospect profiles. Each page shows up to 20 profiles.If the page is not indicated, the first page will be returned by default.
     */
    public function __construct(
        protected mixed $domain = null,
        protected mixed $positions = null,
        protected mixed $page = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/domain-search/prospects/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'domain' => $this->domain,
            'positions' => $this->positions,
            'page' => $this->page,
        ], fn (mixed $value): bool => $value !== null);
    }
}
