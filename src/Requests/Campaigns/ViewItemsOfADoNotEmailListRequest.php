<?php

namespace HelgeSverre\Snov\Requests\Campaigns;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ViewItemsOfADoNotEmailListRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  string|int  $listId  Integer. ID of the Do-not-email list. See View all Do-not-email lists.
     * @param  mixed  $page  Integer. Page number. Default: 1. Minimum: 1.
     * @param  mixed  $perPage  Integer. Number of items per page. Default: 5000. Maximum: 5000.
     */
    public function __construct(
        protected string|int $listId,
        protected mixed $page = null,
        protected mixed $perPage = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/v2/blacklists/{$this->listId}/items";
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'page' => $this->page,
            'per_page' => $this->perPage,
        ], fn (mixed $value): bool => $value !== null);
    }
}
