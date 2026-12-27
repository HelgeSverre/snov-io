<?php

namespace HelgeSverre\Snov\Requests\EmailFinder;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StartDatabaseSearchProspectsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $filters  Nested configuration array (e.g. filters.prospect.job_titles.include).
     * @param  mixed  $page  Page number. Page 1 is returned by default.
     */
    public function __construct(
        protected mixed $filters = null,
        protected mixed $page = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v2/database-search/prospects/start';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'filters' => $this->filters,
            'page' => $this->page,
        ], fn (mixed $value): bool => $value !== null);
    }
}
