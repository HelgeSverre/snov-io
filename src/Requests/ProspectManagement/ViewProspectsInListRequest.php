<?php

namespace HelgeSverre\Snov\Requests\ProspectManagement;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class ViewProspectsInListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  mixed  $listId  The list’s unique identifier.
     * @param  mixed  $page  You can choose on which page of the list you would like to begin your search. This field is optional.
     * @param  mixed  $perPage  Set the maximum number of prospects to be included in the response. The maximum value is 5,000.
     */
    public function __construct(
        protected mixed $listId = null,
        protected mixed $page = null,
        protected mixed $perPage = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/prospect-list';
    }

    protected function defaultBody(): array
    {
        return array_filter([
            'listId' => $this->listId,
            'page' => $this->page,
            'perPage' => $this->perPage,
        ], fn (mixed $value): bool => $value !== null);
    }
}
